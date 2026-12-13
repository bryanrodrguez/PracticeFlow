<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Practice\PracticeWorkflow;
use App\Enums\PracticeStatus;
use App\Models\CompanyEvaluation;
use App\Models\Practice;
use App\Models\PracticeReport;
use App\Models\Supervisor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Ficha de la práctica, compartida por todos los roles. */
class PracticeController extends Controller
{
    public function show(Request $request, Practice $practice, PracticeWorkflow $workflow): View
    {
        Gate::authorize('view', $practice);

        $practice->load(['student.user', 'student.career', 'student.supervisor.user', 'type', 'company', 'reports', 'latestReport', 'companyEvaluation', 'events.user'])->loadCount('logbooks');

        return view('practices.show', [
            'practice' => $practice,
            'canManage' => $request->user()->can('manage', $practice),
            'canRecommend' => $request->user()->can('recommend', $practice),
            'allowedResults' => $practice->latestReport ? $workflow->allowedResults($practice->latestReport) : [],
            'supervisors' => Supervisor::query()->with('user')->get(),
            'items' => CompanyEvaluation::ITEMS,
        ]);
    }

    public function letter(Practice $practice): View
    {
        Gate::authorize('view', $practice);
        abort_if(in_array($practice->status, [PracticeStatus::Requested, PracticeStatus::Rejected], true), 404);

        return view('practices.letter', ['practice' => $practice->load(['student.user', 'student.career.careerHead.user', 'type', 'company'])]);
    }

    public function logbooks(Practice $practice): View
    {
        Gate::authorize('view', $practice);

        return view('practices.logbooks', ['practice' => $practice->load(['student.user', 'company', 'logbooks'])]);
    }

    public function download(PracticeReport $report): StreamedResponse
    {
        Gate::authorize('view', $report->practice);
        $disk = Storage::disk('local');
        abort_unless($report->file_path !== null && $disk->exists($report->file_path), 404, 'El archivo del informe no está disponible.');

        return $disk->download($report->file_path, "informe-practica-{$report->practice_id}-v{$report->version}.pdf");
    }

    public function recommend(Request $request, Practice $practice, PracticeWorkflow $workflow): RedirectResponse
    {
        Gate::authorize('recommend', $practice);
        $data = $request->validate(['tutor_recommendation' => ['required', 'string', 'max:2000']]);

        $practice->update($data);
        $workflow->record($practice, $request->user(), 'Recomendación del tutor registrada');

        return back()->with('status', 'Recomendación guardada.');
    }
}
