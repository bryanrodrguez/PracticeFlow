<?php

declare(strict_types=1);

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Supervisor\RespondLogbookRequest;
use App\Models\Logbook;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LogbookController extends Controller
{
    public function index(Request $request, Student $student): View
    {
        $supervisor = $request->user()->supervisor;
        abort_if($supervisor === null || $student->supervisor_id !== $supervisor->id, 403);

        $student->load(['user', 'career']);

        $logbooks = $student->logbooks()
            ->orderByDesc('logbook_date')
            ->orderByDesc('id')
            ->get();

        $logbooksByWeek = $logbooks->groupBy(function (Logbook $logbook): string {
            $start = $logbook->logbook_date->copy()->startOfWeek();
            $end = $logbook->logbook_date->copy()->endOfWeek();

            return $start->format('d-m-Y').' al '.$end->format('d-m-Y');
        });

        return view('supervisor.logbooks.index', [
            'student' => $student,
            'logbooksByWeek' => $logbooksByWeek,
            'totalLogbooks' => $logbooks->count(),
        ]);
    }

    public function show(Logbook $logbook): View
    {
        Gate::authorize('view', $logbook);

        $logbook->load('student.user');

        return view('supervisor.logbooks.show', [
            'logbook' => $logbook,
        ]);
    }

    public function respond(RespondLogbookRequest $request, Logbook $logbook): RedirectResponse
    {
        $logbook->update([
            'response' => $request->validated('response'),
        ]);

        return redirect()
            ->route('supervisor.students.logbooks.index', $logbook->student_id)
            ->with('status', 'Respuesta de bitácora guardada correctamente.');
    }

    public function download(Logbook $logbook): StreamedResponse
    {
        Gate::authorize('download', $logbook);

        $disk = Storage::disk('local');
        abort_if($logbook->file_path === null || ! $disk->exists($logbook->file_path), 404, 'El archivo adjunto no está disponible.');

        $extension = pathinfo($logbook->file_path, PATHINFO_EXTENSION);
        $downloadName = 'bitacora-'.$logbook->id.($extension !== '' ? '.'.$extension : '');

        return $disk->download($logbook->file_path, $downloadName);
    }
}
