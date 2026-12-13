<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\Role;
use App\Models\Company;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(Role::Admin) ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        /** @var Company $company */
        $company = $this->route('company');

        return [
            'rut' => ['required', 'string', 'max:12', Rule::unique('companies', 'rut')->ignore($company->id)],
            'description' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'boss_name' => ['required', 'string', 'max:255'],
            'boss_phone' => ['required', 'string', 'max:30'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'rut' => 'RUT',
            'description' => 'nombre o descripción',
            'email' => 'correo electrónico',
            'boss_name' => 'nombre del jefe',
            'boss_phone' => 'teléfono del jefe',
        ];
    }
}
