<?php

declare(strict_types=1);

namespace App\Http\Controllers\CareerHead;

use App\Actions\Practice\PracticeWorkflow;
use App\Http\Controllers\Controller;
use App\Models\Practice;
use App\Models\PracticeReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PracticeController extends Controller
{
    public function index(Request $request): View
    {
        $headId = $request->user()->careerHead?->id;
        abort_if($headId === null, 403);

        $practices = Practice::query()
            ->whereHas('student.career', fn ($query) => $query->where('career_head_id', $headId))
            ->with(['student.user', 'type', 'company', 'latestReport'])
            ->latest('id')
            ->get();

        return view('career-head.dashboard', ['practices' => $practices]);
    }

    public function decide(Request $request, Practice $practice, PracticeWorkflow $workflow): RedirectResponse
    {
        Gate::authorize('manage', $practice);

        $data = $request->validate([
            'decision' => ['required', Rule::in(['approve', 'reject'])],
            'decision_notes' => ['nullable', 'string', 'max:2000', 'required_if:decision,reject'],
            'supervisor_id' => ['nullable', 'integer', 'exists:supervisors,id', 'required_if:decision,approve'],
        ]);

        $workflow->decide($practice, $request->user(), $data['decision'] === 'approve', $data['decision_notes'] ?? null, isset($data['supervisor_id']) ? (int) $data['supervisor_id'] : null);

        return back()->with('status', 'Solicitud resuelta.');
    }

    public function evaluate(Request $request, Practice $practice, PracticeWorkflow $workflow): RedirectResponse
    {
        Gate::authorize('manage', $practice);

        $data = $request->validate([
            'result' => ['required', Rule::in([PracticeReport::APPROVED, PracticeReport::PENDING, PracticeReport::REJECTED])],
            'notes' => ['nullable', 'string', 'max:2000', 'required_unless:result,A'],
        ]);

        $workflow->evaluate($practice, $request->user(), $data['result'], $data['notes'] ?? null);

        return back()->with('status', 'Evaluación registrada.');
    }
}
