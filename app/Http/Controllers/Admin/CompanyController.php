<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCompanyRequest;
use App\Http\Requests\Admin\UpdateCompanyRequest;
use App\Models\Company;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $companies = Company::query()
            ->withCount('students')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $pattern = "%{$search}%";
                $query->where(function (Builder $sub) use ($pattern): void {
                    $sub->where('description', 'like', $pattern)
                        ->orWhere('rut', 'like', $pattern)
                        ->orWhere('email', 'like', $pattern)
                        ->orWhere('boss_name', 'like', $pattern);
                });
            })
            ->orderBy('description')
            ->paginate(15)
            ->withQueryString();

        return view('admin.companies.index', [
            'companies' => $companies,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.companies.create');
    }

    public function store(StoreCompanyRequest $request): RedirectResponse
    {
        $company = Company::create($request->validated());

        return redirect()
            ->route('admin.companies.index')
            ->with('status', "Centro de práctica {$company->description} creado correctamente.");
    }

    public function edit(Company $company): View
    {
        return view('admin.companies.edit', [
            'company' => $company,
        ]);
    }

    public function update(UpdateCompanyRequest $request, Company $company): RedirectResponse
    {
        $company->update($request->validated());

        return redirect()
            ->route('admin.companies.index')
            ->with('status', "Centro de práctica {$company->description} actualizado correctamente.");
    }

    public function destroy(Company $company): RedirectResponse
    {
        $description = $company->description;
        $company->delete();

        return redirect()
            ->route('admin.companies.index')
            ->with('status', "Centro de práctica {$description} eliminado correctamente.");
    }
}
