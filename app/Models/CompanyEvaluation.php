<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['practice_id', 'ratings', 'functions', 'observations'])]
class CompanyEvaluation extends Model
{
    /** Criterios de evaluación del desempeño en la empresa. */
    public const ITEMS = [
        'presentation' => 'Presentación personal',
        'attendance' => 'Asistencia',
        'punctuality' => 'Puntualidad',
        'disposition' => 'Disposición al trabajo',
        'respect' => 'Respeto a su superior',
        'instructions' => 'Aceptación de instrucción',
        'adaptation' => 'Capacidad de adaptación',
        'peers' => 'Relación con sus compañeros',
        'collaboration' => 'Espíritu de colaboración',
        'interest' => 'Interés en su trabajo',
        'proactivity' => 'Pro-actividad',
        'knowledge' => 'Nivel de conocimientos',
        'study' => 'Espíritu de estudio',
        'novelty' => 'Actitud ante situaciones nuevas',
    ];

    public const RATINGS = ['B' => 'Bueno', 'R' => 'Regular', 'D' => 'Deficiente'];

    protected function casts(): array
    {
        return ['ratings' => 'array'];
    }

    public function practice(): BelongsTo
    {
        return $this->belongsTo(Practice::class);
    }

    /** Causal de reprobación: más del 50% de los ítems deficientes. */
    public function isDeficient(): bool
    {
        $deficient = count(array_filter($this->ratings, fn (string $rating): bool => $rating === 'D'));

        return $deficient > count($this->ratings) / 2;
    }
}
