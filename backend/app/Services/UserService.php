<?php

namespace App\Services;

use App\DTOs\UserData;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function __construct(private readonly ActivityLogService $activityLog) {}

    public function paginate(int $perPage): LengthAwarePaginator
    {
        return User::query()->latest()->paginate($perPage);
    }

    public function create(UserData $data): User
    {
        $role = $this->normalizeRole($data->role);
        $attributes = [
            'name' => $data->name,
            'email' => $data->email,
            'password' => $data->password,
        ];

        return DB::transaction(function () use ($attributes, $role): User {
            $user = new User($attributes);
            $user->role = $role;
            $user->save();

            $this->activityLog->record('user.created', User::class, $user->id, [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]);

            return $user;
        });
    }

    public function update(User $user, UserData $data): User
    {
        $role = $this->normalizeRole($data->role);
        $attributes = [
            'name' => $data->name,
            'email' => $data->email,
        ];

        if ($data->password !== null) {
            $attributes['password'] = $data->password;
        }

        return DB::transaction(function () use ($user, $attributes, $role): User {
            $original = $user->getOriginal();
            $user->fill($attributes);
            $user->role = $role;
            $user->save();

            $this->activityLog->record('user.updated', User::class, $user->id, [
                'before' => $original,
                'after' => array_merge($attributes, ['role' => $role]),
            ]);

            return $user;
        });
    }

    public function delete(User $user): void
    {
        DB::transaction(function () use ($user): void {
            $user->delete();
            $this->activityLog->record('user.deleted', User::class, $user->id, [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]);
        });
    }

    private function normalizeRole(string $role): string
    {
        return $role === 'staff' ? 'employee' : $role;
    }
}
