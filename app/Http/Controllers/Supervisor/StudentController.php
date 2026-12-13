<?php

declare(strict_types=1);

namespace App\Http\Controllers\Supervisor;

use App\Actions\Supervisor\AttachStudent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Supervisor\AttachStudentRequest;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $supervisor = $request->user()->supervisor;
        abort_if($supervisor === null, 403);

        $students = Student::query()
            ->where('supervisor_id', $supervisor->id)
            ->with(['user', 'career', 'company', 'latestPractice'])
            ->withCount('logbooks')
            ->orderBy('id')
            ->get();

        return view('supervisor.students.index', [
            'students' => $students,
        ]);
    }

    public function available(Request $request): View
    {
        $supervisor = $request->user()->supervisor;
        abort_if($supervisor === null, 403);

        $search = trim((string) $request->query('q', ''));

        $availableStudents = Student::query()
            ->whereNull('supervisor_id')
            ->with(['user', 'career'])
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $query->whereHas('user', function ($userQuery) use ($like): void {
                    $userQuery->where('rut', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('name', 'like', $like)
                        ->orWhere('last_name', 'like', $like);
                });
            })
            ->orderBy('id')
            ->get();

        return view('supervisor.students.available', [
            'availableStudents' => $availableStudents,
            'search' => $search,
        ]);
    }

    public function attach(AttachStudentRequest $request, AttachStudent $attachStudent): RedirectResponse
    {
        $supervisor = $request->user()->supervisor;
        abort_if($supervisor === null, 403);

        $studentId = $request->validated('student_id');
        $identifier = $request->validated('identifier');

        $student = $attachStudent(
            $supervisor,
            $studentId !== null ? (int) $studentId : null,
            $identifier !== null ? (string) $identifier : null,
        );

        return redirect()
            ->route('supervisor.students.index')
            ->with('status', "El alumno {$student->user->fullName()} fue vinculado correctamente a tu lista.");
    }

    public function detach(Request $request, Student $student): RedirectResponse
    {
        $supervisor = $request->user()->supervisor;
        abort_if($supervisor === null || $student->supervisor_id !== $supervisor->id, 403);

        $student->load('user');
        $studentName = $student->user->fullName();
        $student->update(['supervisor_id' => null]);

        return redirect()
            ->route('supervisor.students.index')
            ->with('status', "El alumno {$studentName} fue desvinculado de tu lista.");
    }
}
