<?php

declare(strict_types=1);

namespace App\Http\Requests\Supervisor;

use Illuminate\Foundation\Http\FormRequest;

class RespondLogbookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('respond', $this->route('logbook')) ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'response' => ['required', 'string', 'max:2000'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'response' => 'respuesta',
        ];
    }
}
