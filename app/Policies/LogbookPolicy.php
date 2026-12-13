<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Role;
use App\Models\Logbook;
use App\Models\User;

class LogbookPolicy
{
    public function view(User $user, Logbook $logbook): bool
    {
        return $this->isOwnerStudent($user, $logbook)
            || $this->isAssignedSupervisor($user, $logbook);
    }

    public function download(User $user, Logbook $logbook): bool
    {
        return $this->view($user, $logbook);
    }

    public function respond(User $user, Logbook $logbook): bool
    {
        return $this->isAssignedSupervisor($user, $logbook);
    }

    private function isOwnerStudent(User $user, Logbook $logbook): bool
    {
        return $user->hasRole(Role::Student)
            && $user->student?->id === $logbook->student_id;
    }

    private function isAssignedSupervisor(User $user, Logbook $logbook): bool
    {
        $supervisorId = $user->supervisor?->id;

        return $user->hasRole(Role::Supervisor)
            && $supervisorId !== null
            && $logbook->student?->supervisor_id === $supervisorId;
    }
}
