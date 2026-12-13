<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['practice_id', 'version', 'file_path', 'delivered_on', 'due_on', 'result', 'notes', 'evaluated_by', 'evaluated_at'])]
class PracticeReport extends Model
{
    public const APPROVED = 'A';

    public const PENDING = 'P';

    public const REJECTED = 'R';

    protected function casts(): array
    {
        return ['delivered_on' => 'date', 'due_on' => 'date', 'evaluated_at' => 'datetime'];
    }

    public function practice(): BelongsTo
    {
        return $this->belongsTo(Practice::class);
    }

    public function isLate(): bool
    {
        return $this->due_on !== null && $this->delivered_on->gt($this->due_on);
    }

    public function resultLabel(): string
    {
        return match ($this->result) {
            self::APPROVED => 'Aprobado',
            self::PENDING => 'Pendiente',
            self::REJECTED => 'Reprobado',
            default => 'Sin evaluar',
        };
    }
}
