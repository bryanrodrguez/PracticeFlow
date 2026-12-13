<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Student = 'student';
    case Supervisor = 'supervisor';
    case CareerHead = 'career_head';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Student => 'Alumno',
            self::Supervisor => 'Tutor',
            self::CareerHead => 'Jefe de carrera',
        };
    }

    public function homeRoute(): string
    {
        return match ($this) {
            self::Admin => 'admin.dashboard',
            self::Student => 'student.dashboard',
            self::Supervisor => 'supervisor.dashboard',
            self::CareerHead => 'career-head.dashboard',
        };
    }
}
