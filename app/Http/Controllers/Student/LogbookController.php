<?php

declare(strict_types=1);

namespace App\Http\Controllers\Student;

use App\Actions\Student\UpsertLogbook;
use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreLogbookRequest;
use App\Models\Logbook;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LogbookController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student;
        abort_if($student === null, 403, 'Perfil de alumno no configurado.');

        $student->load('supervisor.user');

        $logbooks = $student->logbooks()
            ->latest('logbook_date')
            ->latest('id')
            ->get();

        return view('student.logbooks.index', [
            'student' => $student,
            'logbooks' => $logbooks,
        ]);
    }

    public function store(StoreLogbookRequest $request, UpsertLogbook $upsertLogbook): RedirectResponse
    {
        $student = $request->user()->student;
        abort_if($student === null, 403, 'Perfil de alumno no configurado.');

        $upsertLogbook(
            student: $student,
            logbookDate: $request->validated('logbook_date'),
            description: $request->validated('description'),
            attachment: $request->file('attachment'),
        );

        return redirect()
            ->route('student.dashboard')
            ->with('status', 'Bitácora guardada correctamente.');
    }

    public function download(Logbook $logbook): StreamedResponse
    {
        Gate::authorize('download', $logbook);

        $disk = Storage::disk('local');
        abort_if(
            $logbook->file_path === null || ! $disk->exists($logbook->file_path),
            404,
            'El archivo adjunto de la bitácora no está disponible.',
        );

        $extension = pathinfo($logbook->file_path, PATHINFO_EXTENSION);
        $filename = 'bitacora-'.$logbook->logbook_date->format('Y-m-d').($extension !== '' ? ".{$extension}" : '');

        return $disk->download($logbook->file_path, $filename);
    }
}
