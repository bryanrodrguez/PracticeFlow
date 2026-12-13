<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Role;
use App\Models\Inquiry;
use App\Models\User;

class InquiryPolicy
{
    public function view(User $user, Inquiry $inquiry): bool
    {
        return $this->isOwnerStudent($user, $inquiry)
            || $this->isAssignedSupervisor($user, $inquiry);
    }

    public function reply(User $user, Inquiry $inquiry): bool
    {
        return $this->isAssignedSupervisor($user, $inquiry);
    }

    private function isOwnerStudent(User $user, Inquiry $inquiry): bool
    {
        return $user->hasRole(Role::Student)
            && $user->student?->id === $inquiry->student_id;
    }

    private function isAssignedSupervisor(User $user, Inquiry $inquiry): bool
    {
        $supervisorId = $user->supervisor?->id;

        return $user->hasRole(Role::Supervisor)
            && $supervisorId !== null
            && $inquiry->student?->supervisor_id === $supervisorId;
    }
}
