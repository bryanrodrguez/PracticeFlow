<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Mail\UnansweredLogbookAlert;
use App\Models\Logbook;
use App\Models\Supervisor;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

#[Signature('practice:notify-unanswered-logbooks')]
#[Description('Envía recordatorios a tutores (>=7 días) y alertas a jefes de carrera (>=14 días) por bitácoras sin responder.')]
class NotifyUnansweredLogbooks extends Command
{
    public function handle(): int
    {
        $cutoff7Days = now()->subDays(7)->toDateString();
        $cutoff14Days = now()->subDays(14)->toDateString();

        $pending = Logbook::query()
            ->whereNull('response')
            ->whereDate('logbook_date', '<=', $cutoff7Days)
            ->whereHas('student', fn ($q) => $q->whereNotNull('supervisor_id'))
            ->with(['student.supervisor.user', 'student.career.careerHead.user'])
            ->get();

        $supervisorBuckets = [];
        $careerHeadBuckets = [];

        foreach ($pending as $logbook) {
            $supervisor = $logbook->student?->supervisor;
            if (! $supervisor?->user?->email) {
                continue;
            }

            if ($logbook->logbook_date->toDateString() <= $cutoff14Days) {
                $headEmail = $logbook->student?->career?->careerHead?->user?->email;
                if ($headEmail) {
                    $key = $headEmail.'|'.$supervisor->id;
                    $careerHeadBuckets[$key] ??= ['email' => $headEmail, 'supervisor' => $supervisor, 'count' => 0];
                    $careerHeadBuckets[$key]['count']++;
                }
            } else {
                $key = $supervisor->id;
                $supervisorBuckets[$key] ??= ['email' => $supervisor->user->email, 'supervisor' => $supervisor, 'count' => 0];
                $supervisorBuckets[$key]['count']++;
            }
        }

        foreach ($supervisorBuckets as $bucket) {
            /** @var Supervisor $sup */
            $sup = $bucket['supervisor'];
            Mail::to($bucket['email'])->send(new UnansweredLogbookAlert($sup, $bucket['count'], false));
        }

        foreach ($careerHeadBuckets as $bucket) {
            /** @var Supervisor $sup */
            $sup = $bucket['supervisor'];
            Mail::to($bucket['email'])->send(new UnansweredLogbookAlert($sup, $bucket['count'], true));
        }

        $this->info(sprintf(
            'Alertas enviadas: %d a tutores, %d a jefes de carrera.',
            count($supervisorBuckets),
            count($careerHeadBuckets),
        ));

        return self::SUCCESS;
    }
}
