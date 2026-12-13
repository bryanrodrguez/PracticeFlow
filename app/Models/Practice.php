<?php

namespace App\Models;

use App\Enums\PracticeStatus;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['student_id', 'practice_type_id', 'company_id', 'status', 'start_date', 'end_date', 'required_hours', 'supervisor_name', 'supervisor_email', 'functions', 'decision_notes', 'decided_at', 'evaluation_token', 'tutor_recommendation'])]
class Practice extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => PracticeStatus::class,
            'start_date' => 'date',
            'end_date' => 'date',
            'decided_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(PracticeType::class, 'practice_type_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(PracticeReport::class)->orderBy('version');
    }

    public function latestReport(): HasOne
    {
        return $this->hasOne(PracticeReport::class)->ofMany('version', 'max');
    }

    public function companyEvaluation(): HasOne
    {
        return $this->hasOne(CompanyEvaluation::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(PracticeEvent::class)->latest('id');
    }

    public function logbooks(): HasMany
    {
        return $this->hasMany(Logbook::class)->orderBy('logbook_date');
    }

    /** Fecha límite de lo que está pendiente según el estado actual. */
    public function dueDate(): ?CarbonInterface
    {
        return match ($this->status) {
            PracticeStatus::Requested => $this->created_at?->copy()->addWeekdays(Setting::number('request_response_days'))->startOfDay(),
            PracticeStatus::Approved => $this->end_date?->copy()->addDays(Setting::number('report_days')),
            PracticeStatus::Correction => $this->latestReport?->evaluated_at?->copy()->addDays(Setting::number('correction_days'))->startOfDay(),
            PracticeStatus::UnderReview => $this->latestReport?->delivered_on->copy()->addDays(Setting::number('evaluation_days')),
            default => null,
        };
    }

    public function isOverdue(): bool
    {
        $due = $this->dueDate();

        return $due !== null && $due->lt(today());
    }
}
