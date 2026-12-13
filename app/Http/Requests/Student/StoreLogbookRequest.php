<?php

declare(strict_types=1);

namespace App\Http\Requests\Student;

use App\Enums\PracticeStatus;
use Illuminate\Foundation\Http\FormRequest;

class StoreLogbookRequest extends FormRequest
{
    public function authorize(): bool
    {
        $student = $this->user()?->student;

        return $student?->latestPractice?->status === PracticeStatus::Approved;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $today = now()->toDateString();
        $start = $this->user()->student->latestPractice->start_date?->toDateString() ?? '1900-01-01';

        return [
            'logbook_date' => ['required', 'date', "before_or_equal:{$today}", "after_or_equal:{$start}"],
            'description' => ['required', 'string', 'max:5000'],
            'attachment' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,txt,jpg,jpeg,png,zip',
                'extensions:pdf,doc,docx,txt,jpg,jpeg,png,zip',
                'max:10240',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'logbook_date.required' => 'Debes indicar la fecha de la bitácora.',
            'logbook_date.date' => 'La fecha de la bitácora no es válida.',
            'logbook_date.after_or_equal' => 'La fecha no puede ser anterior al inicio de tu práctica.',
            'logbook_date.before_or_equal' => 'La fecha de la bitácora no puede ser posterior al día de hoy.',
            'description.required' => 'Debes ingresar el detalle de tu bitácora.',
            'description.max' => 'La descripción no puede superar los 5000 caracteres.',
            'attachment.file' => 'El archivo adjunto no es válido.',
            'attachment.mimes' => 'El archivo debe ser PDF, Word, TXT, imagen (JPG/PNG) o ZIP.',
            'attachment.extensions' => 'La extensión del archivo debe ser PDF, DOC, DOCX, TXT, JPG, JPEG, PNG o ZIP.',
            'attachment.max' => 'El archivo adjunto no puede superar los 10 MB.',
        ];
    }
}
