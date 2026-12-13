<?php

declare(strict_types=1);

namespace App\Http\Controllers\Student;

use App\Actions\Practice\PracticeWorkflow;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Practice;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PracticeController extends Controller
{
    public function index(Request $request): View
    {
        $student = $this->student($request);
        $practices = $student->practices()->with(['type', 'company', 'latestReport'])->latest('id')->get();

        return view('student.practice', [
            'practices' => $practices,
            'canRequest' => ! $practices->contains(fn (Practice $practice): bool => $practice->status->isOpen()),
            'types' => $student->career?->practiceTypes()->where('active', true)->orderBy('name')->get() ?? collect(),
            'companies' => Company::query()->orderBy('description')->get(),
        ]);
    }

    public function store(Request $request, PracticeWorkflow $workflow): RedirectResponse
    {
        $student = $this->student($request);
        abort_if($student->career === null, 403, 'No tienes una carrera asignada.');

        $data = $request->validate([
            'practice_type_id' => ['required', 'integer', 'exists:practice_types,id'],
            'company_id' => ['nullable', 'integer', 'exists:companies,id', 'required_without:new_company.rut'],
            'new_company.rut' => ['nullable', 'string', 'max:12', 'required_without:company_id'],
            'new_company.description' => ['nullable', 'string', 'max:255', 'required_with:new_company.rut'],
            'new_company.email' => ['nullable', 'email', 'max:255', 'required_with:new_company.rut'],
            'new_company.boss_name' => ['nullable', 'string', 'max:255', 'required_with:new_company.rut'],
            'new_company.boss_phone' => ['nullable', 'string', 'max:30', 'required_with:new_company.rut'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'supervisor_name' => ['required', 'string', 'max:255'],
            'supervisor_email' => ['required', 'email', 'max:255'],
            'functions' => ['required', 'string', 'max:2000'],
        ]);

        $data['company_id'] ??= Company::query()->firstOrCreate(['rut' => $data['new_company']['rut']], $data['new_company'])->id;
        unset($data['new_company']);

        $practice = $workflow->request($student, $data);

        return redirect()->route('practices.show', $practice)->with('status', 'Solicitud enviada.');
    }

    public function report(Request $request, Practice $practice, PracticeWorkflow $workflow): RedirectResponse
    {
        Gate::authorize('view', $practice);
        $request->validate(['report' => ['required', 'file', 'mimes:pdf', 'extensions:pdf', 'max:20480']]);

        $workflow->submitReport($practice, $request->file('report'));

        return back()->with('status', 'Informe entregado.');
    }

    private function student(Request $request): Student
    {
        $student = $request->user()->student;
        abort_if($student === null, 403, 'Perfil de alumno no configurado.');

        return $student;
    }
}
