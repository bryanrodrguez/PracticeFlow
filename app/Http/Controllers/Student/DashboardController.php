<?php

declare(strict_types=1);

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student;
        abort_if($student === null, 403, 'Perfil de alumno no configurado.');

        $student->load(['career.careerHead.user', 'supervisor.user', 'company'])
            ->loadCount(['logbooks', 'inquiries']);
        $student->load(['latestPractice.type', 'latestPractice.latestReport']);

        return view('student.dashboard', [
            'student' => $student,
            'today' => now()->toDateString(),
        ]);
    }
}
