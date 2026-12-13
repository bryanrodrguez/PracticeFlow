<?php

declare(strict_types=1);

namespace App\Http\Requests\Supervisor;

use Illuminate\Foundation\Http\FormRequest;

class AttachStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->supervisor !== null;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'student_id' => ['nullable', 'integer', 'required_without:identifier'],
            'identifier' => ['nullable', 'string', 'max:255', 'required_without:student_id'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'identifier.required_without' => 'Ingresa el RUT o correo del alumno, o selecciona uno de la lista.',
            'student_id.required_without' => 'Selecciona un alumno o ingresa su RUT o correo.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'student_id' => 'alumno',
            'identifier' => 'RUT o correo',
        ];
    }
}
