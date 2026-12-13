<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\CreateUserAction;
use App\Actions\Admin\DeleteUserAction;
use App\Actions\Admin\UpdateUserAction;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\Career;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedRole = Role::tryFrom((string) $request->query('role', ''));

        $users = User::query()
            ->with(['student.career', 'student.company', 'careerHead.careers', 'supervisor'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $pattern = "%{$search}%";
                $query->where(function (Builder $sub) use ($pattern): void {
                    $sub->where('name', 'like', $pattern)
                        ->orWhere('last_name', 'like', $pattern)
                        ->orWhere('mother_last_name', 'like', $pattern)
                        ->orWhere('email', 'like', $pattern)
                        ->orWhere('rut', 'like', $pattern);
                });
            })
            ->when($selectedRole !== null, fn (Builder $query) => $query->where('role', $selectedRole))
            ->orderBy('last_name')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => Role::cases(),
            'search' => $search,
            'selectedRole' => $selectedRole?->value ?? '',
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'roles' => Role::cases(),
            'careers' => Career::query()->orderBy('name')->get(),
            'companies' => Company::query()->orderBy('description')->get(),
        ]);
    }

    public function store(StoreUserRequest $request, CreateUserAction $createUser): RedirectResponse
    {
        $user = $createUser($request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Usuario {$user->fullName()} creado correctamente.");
    }

    public function edit(User $user): View
    {
        $user->load(['student', 'supervisor', 'careerHead.careers']);

        return view('admin.users.edit', [
            'user' => $user,
            'careers' => Career::query()->orderBy('name')->get(),
            'companies' => Company::query()->orderBy('description')->get(),
            'assignedCareerId' => $user->role === Role::CareerHead
                ? $user->careerHead?->careers->first()?->id
                : $user->student?->career_id,
        ]);
    }

    public function update(UpdateUserRequest $request, User $user, UpdateUserAction $updateUser): RedirectResponse
    {
        $updateUser($user, $request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Usuario {$user->fullName()} actualizado correctamente.");
    }

    public function destroy(Request $request, User $user, DeleteUserAction $deleteUser): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return redirect()
                ->route('admin.users.index')
                ->withErrors(['delete' => 'No puedes eliminar tu propia cuenta de administrador.']);
        }

        $name = $user->fullName();
        $deleteUser($user);

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Usuario {$name} eliminado correctamente.");
    }
}
