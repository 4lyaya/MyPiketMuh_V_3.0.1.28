<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class UserRepository implements UserRepositoryInterface
{
    public function getAll(): Collection
    {
        return User::all();
    }

    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return User::latest()->paginate($perPage);
    }

    public function findById(int $id): ?User
    {
        return User::find($id);
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function update(User $user, array $data): bool
    {
        return $user->update($data);
    }

    public function delete(User $user): bool
    {
        return $user->delete();
    }

    public function getUsersByRole(string $role): Collection
    {
        return User::where('role', $role)->get();
    }

    /**
     * Get users with specific roles only
     */
    public function getUsersByRoles(array $roles): Collection
    {
        return User::whereIn('role', $roles)->get();
    }

    /**
     * Get paginated users with specific roles
     */
    public function getUsersByRolesPaginated(array $roles, int $perPage = 10): LengthAwarePaginator
    {
        return User::whereIn('role', $roles)
            ->latest()
            ->paginate($perPage);
    }
}
