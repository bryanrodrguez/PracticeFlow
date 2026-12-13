<?php

declare(strict_types=1);

namespace App\Http\Controllers\Supervisor;

use App\Enums\PracticeStatus;
use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Logbook;
use App\Models\Practice;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $supervisor = $request->user()->supervisor;
        abort_if($supervisor === null, 403);

        $studentsCount = Student::query()
            ->where('supervisor_id', $supervisor->id)
            ->count();

        $pendingInquiriesCount = Inquiry::query()
            ->whereHas('student', fn ($query) => $query->where('supervisor_id', $supervisor->id))
            ->whereDoesntHave('reply')
            ->count();

        $pendingReportsCount = Practice::query()
            ->whereHas('student', fn ($query) => $query->where('supervisor_id', $supervisor->id))
            ->where('status', PracticeStatus::UnderReview)
            ->whereNull('tutor_recommendation')
            ->count();

        $pendingLogbooksCount = Logbook::query()
            ->whereHas('student', fn ($query) => $query->where('supervisor_id', $supervisor->id))
            ->whereNull('response')
            ->count();

        return view('supervisor.dashboard', [
            'studentsCount' => $studentsCount,
            'pendingInquiriesCount' => $pendingInquiriesCount,
            'pendingReportsCount' => $pendingReportsCount,
            'pendingLogbooksCount' => $pendingLogbooksCount,
        ]);
    }
}
