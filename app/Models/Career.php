<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name', 'career_head_id'])]
class Career extends Model
{
    use HasFactory;

    public function careerHead(): BelongsTo
    {
        return $this->belongsTo(CareerHead::class);
    }

    public function practiceTypes(): HasMany
    {
        return $this->hasMany(PracticeType::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
}
