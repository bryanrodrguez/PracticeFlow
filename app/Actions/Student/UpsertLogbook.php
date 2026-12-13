<?php

declare(strict_types=1);

namespace App\Actions\Student;

use App\Models\Logbook;
use App\Models\Student;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

final class UpsertLogbook
{
    public function __invoke(
        Student $student,
        string $logbookDate,
        string $description,
        ?UploadedFile $attachment = null,
    ): Logbook {
        $disk = Storage::disk('local');
        $newPath = null;
        $newSize = null;

        if ($attachment !== null) {
            $newPath = $attachment->store("logbooks/{$student->id}", 'local');
            $newSize = $attachment->getSize();
        }

        $oldPath = null;

        $logbook = DB::transaction(function () use ($student, $logbookDate, $description, $newPath, $newSize, &$oldPath): Logbook {
            $existing = $student->logbooks()
                ->whereDate('logbook_date', $logbookDate)
                ->first();

            if ($existing !== null) {
                $oldPath = $existing->file_path;

                $existing->update([
                    'description' => $description,
                    'file_path' => $newPath,
                    'file_size' => $newSize,
                    'response' => null,
                ]);

                return $existing->refresh();
            }

            return $student->logbooks()->create([
                'practice_id' => $student->latestPractice?->id,
                'logbook_date' => $logbookDate,
                'description' => $description,
                'file_path' => $newPath,
                'file_size' => $newSize,
                'response' => null,
            ]);
        });

        if ($oldPath !== null && $oldPath !== $newPath && $disk->exists($oldPath)) {
            $disk->delete($oldPath);
        }

        return $logbook;
    }
}
