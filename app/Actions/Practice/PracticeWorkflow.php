<?php

declare(strict_types=1);

namespace App\Actions\Practice;

use App\Enums\PracticeStatus;
use App\Mail\PracticeNotice;
use App\Models\Practice;
use App\Models\PracticeReport;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Único lugar donde cambia el estado de una práctica. */
final class PracticeWorkflow
{
    /** @param array<string, mixed> $data */
    public function request(Student $student, array $data): Practice
    {
        $practice = DB::transaction(function () use ($student, $data): Practice {
            Student::query()->whereKey($student->id)->lockForUpdate()->first();

            $this->ensure(! $student->practices()->get()->contains(fn (Practice $p): bool => $p->status->isOpen()), 'practice_type_id', 'Ya tienes una práctica en proceso.');
            $this->ensure(! $student->practices()->where('practice_type_id', $data['practice_type_id'])->where('status', PracticeStatus::Passed)->exists(), 'practice_type_id', 'Ya aprobaste este tipo de práctica.');

            $type = $student->career->practiceTypes()->where('active', true)->findOrFail($data['practice_type_id']);

            return $student->practices()->create([...$data, 'required_hours' => $type->required_hours, 'status' => PracticeStatus::Requested]);
        });

        $this->record($practice, $student->user, 'Solicitud enviada');
        $this->notify($student->career->careerHead?->user, $practice, 'Nueva solicitud de práctica por revisar.');

        return $practice;
    }

    public function decide(Practice $practice, User $actor, bool $approve, ?string $notes, ?int $supervisorId): void
    {
        $this->ensure($practice->status === PracticeStatus::Requested, 'decision', 'Esta solicitud ya fue resuelta.');

        DB::transaction(function () use ($practice, $approve, $notes, $supervisorId): void {
            $practice->update([
                'status' => $approve ? PracticeStatus::Approved : PracticeStatus::Rejected,
                'decision_notes' => $notes,
                'decided_at' => now(),
                'evaluation_token' => $approve ? Str::random(48) : null,
            ]);

            if ($approve) {
                $practice->student->update(['company_id' => $practice->company_id, 'supervisor_id' => $supervisorId]);
            }
        });

        $this->record($practice, $actor, $approve ? 'Solicitud aprobada' : 'Solicitud rechazada');
        $this->notify($practice->student->user, $practice, $approve ? 'Tu práctica fue aprobada.' : "Tu solicitud fue rechazada: {$notes}");

        if ($approve && $practice->supervisor_email) {
            Mail::to($practice->supervisor_email)->send(new PracticeNotice(
                'Al terminar la práctica, por favor evalúe al alumno en este enlace.',
                route('company-evaluation.show', $practice->evaluation_token),
            ));
        }
    }

    public function submitReport(Practice $practice, UploadedFile $file): PracticeReport
    {
        $this->ensure(in_array($practice->status, [PracticeStatus::Approved, PracticeStatus::Correction], true), 'report', 'La práctica no admite la entrega de un informe en este momento.');

        $dueOn = $practice->dueDate();
        $path = $file->store("reports/{$practice->id}", 'local');

        $report = DB::transaction(function () use ($practice, $path, $dueOn): PracticeReport {
            $report = $practice->reports()->create([
                'version' => $practice->reports()->count() + 1,
                'file_path' => $path,
                'delivered_on' => today(),
                'due_on' => $dueOn,
            ]);
            $practice->update(['status' => PracticeStatus::UnderReview]);

            return $report;
        });

        $this->record($practice, $practice->student->user, "Informe entregado (versión {$report->version})");
        $this->notify($practice->student->career?->careerHead?->user, $practice, 'Hay un informe de práctica por evaluar.');

        return $report;
    }

    /** Primera entrega: Aprobado o Pendiente. Reentrega: Aprobado o Reprobado. */
    public function evaluate(Practice $practice, User $actor, string $result, ?string $notes): void
    {
        $this->ensure($practice->status === PracticeStatus::UnderReview, 'result', 'No hay un informe esperando evaluación.');

        $report = $practice->latestReport()->firstOrFail();
        $this->ensure(in_array($result, $this->allowedResults($report), true), 'result', 'Ese resultado no corresponde a esta entrega.');
        $this->ensure($result !== PracticeReport::APPROVED || $practice->companyEvaluation()->exists(), 'result', 'Falta la evaluación de la empresa para aprobar.');

        DB::transaction(function () use ($practice, $report, $actor, $result, $notes): void {
            $report->update(['result' => $result, 'notes' => $notes, 'evaluated_by' => $actor->id, 'evaluated_at' => now()]);
            $practice->update(['status' => match ($result) {
                PracticeReport::APPROVED => PracticeStatus::Passed,
                PracticeReport::PENDING => PracticeStatus::Correction,
                default => PracticeStatus::Failed,
            }]);
        });

        $this->record($practice, $actor, "Informe evaluado: {$report->resultLabel()}");
        $this->notify($practice->student->user, $practice, "Tu informe fue evaluado: {$report->resultLabel()}.");
    }

    /** @return list<string> */
    public function allowedResults(PracticeReport $report): array
    {
        return $report->version === 1
            ? [PracticeReport::APPROVED, PracticeReport::PENDING]
            : [PracticeReport::APPROVED, PracticeReport::REJECTED];
    }

    public function record(Practice $practice, ?User $actor, string $description): void
    {
        $practice->events()->create(['user_id' => $actor?->id, 'description' => $description]);
    }

    private function notify(?User $recipient, Practice $practice, string $message): void
    {
        if ($recipient !== null) {
            Mail::to($recipient->email)->send(new PracticeNotice($message, route('practices.show', $practice)));
        }
    }

    private function ensure(bool $condition, string $field, string $message): void
    {
        if (! $condition) {
            throw ValidationException::withMessages([$field => $message]);
        }
    }
}
