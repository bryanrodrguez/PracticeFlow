<?php

namespace App\Enums;

enum PracticeStatus: string
{
    case Requested = 'requested';
    case Rejected = 'rejected';
    case Approved = 'approved';
    case UnderReview = 'under_review';
    case Correction = 'correction';
    case Passed = 'passed';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Requested => 'Solicitada',
            self::Rejected => 'Solicitud rechazada',
            self::Approved => 'En curso',
            self::UnderReview => 'Informe en revisión',
            self::Correction => 'Pendiente de correcciones',
            self::Passed => 'Aprobada',
            self::Failed => 'Reprobada',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Requested => 'info',
            self::Approved => 'primary',
            self::UnderReview, self::Correction => 'warning',
            self::Passed => 'success',
            self::Rejected, self::Failed => 'danger',
        };
    }

    public function isOpen(): bool
    {
        return ! in_array($this, [self::Rejected, self::Passed, self::Failed], true);
    }
}
