<?php

declare(strict_types=1);

namespace App\Actions\Admin;

use App\Models\Career;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class DeleteUserAction
{
    public function __invoke(User $user): void
    {
        DB::transaction(function () use ($user): void {
            if ($user->careerHead !== null) {
                Career::query()
                    ->where('career_head_id', $user->careerHead->id)
                    ->update(['career_head_id' => null]);
            }

            $user->delete();
        });
    }
}
