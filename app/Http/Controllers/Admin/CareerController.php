<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\PracticeType;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Configuración académica: carreras, tipos de práctica y plazos. */
class CareerController extends Controller
{
    public function index(): View
    {
        return view('admin.settings', [
            'careers' => Career::query()->with(['practiceTypes', 'careerHead.user'])->orderBy('name')->get(),
            'definitions' => Setting::DEFINITIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Career::create($request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('careers', 'code')],
            'name' => ['required', 'string', 'max:255'],
        ]));

        return back()->with('status', 'Carrera creada.');
    }

    public function storeType(Request $request, Career $career): RedirectResponse
    {
        $career->practiceTypes()->create($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'required_hours' => ['required', 'integer', 'between:1,2000'],
        ]));

        return back()->with('status', 'Tipo de práctica creado.');
    }

    public function updateType(Request $request, PracticeType $type): RedirectResponse
    {
        $type->update($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'required_hours' => ['required', 'integer', 'between:1,2000'],
            'active' => ['required', 'boolean'],
        ]));

        return back()->with('status', 'Tipo de práctica actualizado.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate(collect(Setting::DEFINITIONS)->map(fn () => ['required', 'integer', 'between:1,90'])->all());

        foreach ($data as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }

        return back()->with('status', 'Plazos actualizados.');
    }
}
