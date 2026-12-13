<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'value'])]
class Setting extends Model
{
    /** @var array<string, array{label: string, default: int}> */
    public const DEFINITIONS = [
        'request_response_days' => ['label' => 'Días hábiles para responder una solicitud', 'default' => 2],
        'report_days' => ['label' => 'Días para entregar el informe tras terminar la práctica', 'default' => 7],
        'correction_days' => ['label' => 'Días para corregir un informe pendiente', 'default' => 7],
        'evaluation_days' => ['label' => 'Días para evaluar un informe entregado', 'default' => 15],
    ];

    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public static function number(string $key): int
    {
        return (int) (static::query()->find($key)?->value ?? self::DEFINITIONS[$key]['default']);
    }
}
