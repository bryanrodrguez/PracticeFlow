<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(Role::Admin) ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'rut' => ['required', 'string', 'max:12', Rule::unique('companies', 'rut')],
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
