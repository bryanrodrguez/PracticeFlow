<?php

declare(strict_types=1);

namespace App\Actions\Admin;

use App\Enums\Role;
use App\Models\Career;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class UpdateUserAction
{
    /** @param array<string, mixed> $data */
    public function __invoke(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data): User {
            $attributes = [
                'name' => $data['name'],
                'last_name' => $data['last_name'],
                'mother_last_name' => $data['mother_last_name'],
                'rut' => $data['rut'],
                'email' => $data['email'],
            ];

            if (! empty($data['password'])) {
                $attributes['password'] = $data['password'];
            }

            $user->update($attributes);

            match ($user->role) {
                Role::Student => $user->student()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'career_id' => (int) $data['career_id'],
                        'company_id' => $data['company_id'] ?? null,
                    ],
                ),
                Role::CareerHead => $this->updateCareerHeadProfile($user, $data),
                Role::Supervisor, Role::Admin => null,
            };

            return $user;
        });
    }

    /** @param array<string, mixed> $data */
    private function updateCareerHeadProfile(User $user, array $data): void
    {
        $careerHead = $user->careerHead()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'campus' => $data['campus'],
                'faculty' => $data['faculty'],
            ],
        );

        Career::query()
            ->where('career_head_id', $careerHead->id)
            ->update(['career_head_id' => null]);

        Career::query()
            ->whereKey((int) $data['career_id'])
            ->update(['career_head_id' => $careerHead->id]);
    }
}
