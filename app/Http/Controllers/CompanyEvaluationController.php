<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Practice\PracticeWorkflow;
use App\Models\CompanyEvaluation;
use App\Models\Practice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Formulario público para la empresa: el token del enlace es la credencial. */
class CompanyEvaluationController extends Controller
{
    public function show(string $token): View
    {
        return view('company-evaluation', [
            'practice' => $this->practice($token),
            'items' => CompanyEvaluation::ITEMS,
            'ratings' => CompanyEvaluation::RATINGS,
        ]);
    }

    public function store(Request $request, string $token, PracticeWorkflow $workflow): RedirectResponse
    {
        $practice = $this->practice($token);
        abort_if($practice->companyEvaluation !== null, 409, 'Esta práctica ya fue evaluada.');

        $data = $request->validate([
            'ratings' => ['required', 'array:'.implode(',', array_keys(CompanyEvaluation::ITEMS)), 'size:'.count(CompanyEvaluation::ITEMS)],
            'ratings.*' => ['required', Rule::in(array_keys(CompanyEvaluation::RATINGS))],
            'functions' => ['required', 'string', 'max:3000'],
            'observations' => ['nullable', 'string', 'max:3000'],
        ]);

        $practice->companyEvaluation()->create($data);
        $workflow->record($practice, null, 'La empresa envió su evaluación');

        return back()->with('status', 'Evaluación enviada. ¡Gracias!');
    }

    private function practice(string $token): Practice
    {
        return Practice::query()->where('evaluation_token', $token)->with(['student.user', 'company', 'companyEvaluation'])->firstOrFail();
    }
}
