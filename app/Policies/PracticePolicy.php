<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Role;
use App\Models\Practice;
use App\Models\User;

class PracticePolicy
{
    public function view(User $user, Practice $practice): bool
    {
        return $user->hasRole(Role::Admin)
            || ($user->hasRole(Role::Student) && $user->student?->id === $practice->student_id)
            || $this->recommend($user, $practice)
            || $this->manage($user, $practice);
    }

    /** El jefe actual de la carrera del alumno. */
    public function manage(User $user, Practice $practice): bool
    {
        return $user->hasRole(Role::CareerHead)
            && $user->careerHead !== null
            && $practice->student->career?->career_head_id === $user->careerHead->id;
    }

    public function recommend(User $user, Practice $practice): bool
    {
        return $user->hasRole(Role::Supervisor)
            && $user->supervisor !== null
            && $practice->student->supervisor_id === $user->supervisor->id;
    }
}
