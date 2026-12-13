<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(Role::Admin) ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $role = $this->input('role');

        return [
            'role' => ['required', Rule::enum(Role::class)],
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'mother_last_name' => ['required', 'string', 'max:255'],
            'rut' => ['required', 'string', 'max:12', Rule::unique('users', 'rut')],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8'],
            'career_id' => [
                Rule::requiredIf(in_array($role, [Role::Student->value, Role::CareerHead->value], true)),
                'nullable',
                'integer',
                'exists:careers,id',
            ],
            'company_id' => ['nullable', 'integer', 'exists:companies,id'],
            'campus' => [
                Rule::requiredIf($role === Role::CareerHead->value),
                'nullable',
                'string',
                'max:255',
            ],
            'faculty' => [
                Rule::requiredIf($role === Role::CareerHead->value),
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'role' => 'rol',
            'name' => 'nombre',
            'last_name' => 'apellido paterno',
            'mother_last_name' => 'apellido materno',
            'rut' => 'RUT',
            'email' => 'correo electrónico',
            'password' => 'contraseña',
            'career_id' => 'carrera',
            'company_id' => 'centro de práctica',
            'campus' => 'sede',
            'faculty' => 'facultad',
        ];
    }
}
