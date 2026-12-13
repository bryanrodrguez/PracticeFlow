<?php

declare(strict_types=1);

namespace App\Actions\Supervisor;

use App\Models\Student;
use App\Models\Supervisor;
use Illuminate\Validation\ValidationException;

class AttachStudent
{
    /**
     * Vincula un alumno sin tutor al supervisor dado, buscándolo por ID o por RUT/correo.
     *
     * @throws ValidationException
     */
    public function __invoke(Supervisor $supervisor, ?int $studentId, ?string $identifier): Student
    {
        $student = $this->resolveStudent($studentId, $identifier);

        if ($student === null) {
            throw ValidationException::withMessages([
                'identifier' => 'No se encontró ningún alumno con los datos ingresados.',
            ]);
        }

        if ($student->supervisor_id !== null) {
            $message = $student->supervisor_id === $supervisor->id
                ? 'Este alumno ya está vinculado a tu lista.'
                : 'Este alumno ya tiene un tutor asignado.';

            throw ValidationException::withMessages([
                'identifier' => $message,
            ]);
        }

        $updated = Student::query()
            ->whereKey($student->id)
            ->whereNull('supervisor_id')
            ->update(['supervisor_id' => $supervisor->id]);

        if ($updated === 0) {
            throw ValidationException::withMessages([
                'identifier' => 'Este alumno ya tiene un tutor asignado.',
            ]);
        }

        return $student->refresh();
    }

    private function resolveStudent(?int $studentId, ?string $identifier): ?Student
    {
        if ($studentId !== null) {
            return Student::query()->with('user')->find($studentId);
        }

        $normalized = trim((string) $identifier);
        if ($normalized === '') {
            return null;
        }

        return Student::query()
            ->with('user')
            ->whereHas('user', function ($query) use ($normalized): void {
                $query->where('rut', $normalized)
                    ->orWhere('email', $normalized);
            })
            ->first();
    }
}
