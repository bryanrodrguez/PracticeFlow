<?php

declare(strict_types=1);

namespace App\Actions\Admin;

use App\Enums\Role;
use App\Models\Career;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class CreateUserAction
{
    /** @param array<string, mixed> $data */
    public function __invoke(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $role = Role::from((string) $data['role']);

            $user = User::create([
                'name' => $data['name'],
                'last_name' => $data['last_name'],
                'mother_last_name' => $data['mother_last_name'],
                'rut' => $data['rut'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $role,
            ]);

            match ($role) {
                Role::Student => $user->student()->create([
                    'career_id' => (int) $data['career_id'],
                    'company_id' => $data['company_id'] ?? null,
                    'supervisor_id' => null,
                ]),
                Role::Supervisor => $user->supervisor()->create(),
                Role::CareerHead => $this->createCareerHeadProfile($user, $data),
                Role::Admin => null,
            };

            return $user;
        });
    }

    /** @param array<string, mixed> $data */
    private function createCareerHeadProfile(User $user, array $data): void
    {
        $careerHead = $user->careerHead()->create([
            'campus' => $data['campus'],
            'faculty' => $data['faculty'],
        ]);

        Career::query()
            ->whereKey((int) $data['career_id'])
            ->update(['career_head_id' => $careerHead->id]);
    }
}
