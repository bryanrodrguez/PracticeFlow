<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\PracticeStatus;
use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\Practice;
use App\Models\Student;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $practices = Practice::query()->with(['student.user', 'student.career', 'company', 'latestReport'])->latest('id')->get();

        return view('admin.dashboard', [
            'practices' => $practices,
            'counts' => collect(PracticeStatus::cases())->mapWithKeys(fn (PracticeStatus $status) => [$status->value => $practices->where('status', $status)->count()]),
            'overdue' => $practices->filter->isOverdue()->count(),
            'studentsWithoutPractice' => Student::query()->doesntHave('practices')->count(),
            'careersWithoutHead' => Career::query()->whereNull('career_head_id')->pluck('name'),
            'careersWithoutType' => Career::query()->doesntHave('practiceTypes')->pluck('name'),
        ]);
    }
}
