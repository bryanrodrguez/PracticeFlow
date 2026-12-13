<?php

declare(strict_types=1);

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreInquiryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student;
        abort_if($student === null, 403, 'Perfil de alumno no configurado.');

        $student->load('supervisor.user');

        $inquiries = $student->inquiries()
            ->with('reply')
            ->latest('id')
            ->get();

        return view('student.inquiries.index', [
            'student' => $student,
            'inquiries' => $inquiries,
        ]);
    }

    public function store(StoreInquiryRequest $request): RedirectResponse
    {
        $student = $request->user()->student;
        abort_if($student === null, 403, 'Perfil de alumno no configurado.');

        $student->inquiries()->create([
            'description' => $request->validated('description'),
        ]);

        return redirect()
            ->route('student.inquiries.index')
            ->with('status', 'Consulta enviada correctamente.');
    }
}
