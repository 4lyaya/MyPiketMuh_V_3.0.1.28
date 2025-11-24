<?php

namespace App\Services;

use App\Repositories\Contracts\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    /**
     * Get all users with proper filtering and ordering
     */
    public function getAllUsersForWeb(): array
    {
        $currentUserId = Auth::id();

        // Simulate the web controller logic
        $users = User::whereIn('role', ['guru', 'admin'])
            ->orderByRaw("CASE WHEN id = {$currentUserId} THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->paginate(10);

        return [
            'users' => $users
        ];
    }

    /**
     * Get all users for API response
     */
    public function getAllUsersForApi(): array
    {
        $users = $this->userRepository->getAll()->filter(function ($user) {
            return in_array($user->role, ['guru', 'admin']);
        })->values();

        return [
            'success' => true,
            'data' => $users,
            'count' => $users->count()
        ];
    }

    /**
     * Get user by ID for API response with role validation
     */
    public function getUserForApi(int $id): array
    {
        $user = $this->userRepository->findById($id);

        if (!$user || !in_array($user->role, ['guru', 'admin'])) {
            return [
                'success' => false,
                'message' => 'User not found'
            ];
        }

        return [
            'success' => true,
            'data' => $user
        ];
    }

    /**
     * Create user for API response with validation
     */
    public function createUserForApi(array $data): array
    {
        // Validate role
        if (!in_array($data['role'], ['guru', 'admin'])) {
            return [
                'success' => false,
                'message' => 'Invalid role. Only guru or admin allowed.'
            ];
        }

        // Hash password before creation
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        try {
            $user = $this->userRepository->create($data);

            return [
                'success' => true,
                'message' => 'User created successfully',
                'data' => $user
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to create user: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Update user for API response with validation
     */
    public function updateUserForApi(int $id, array $data): array
    {
        $user = $this->userRepository->findById($id);

        if (!$user || !in_array($user->role, ['guru', 'admin'])) {
            return [
                'success' => false,
                'message' => 'User not found'
            ];
        }

        // Validate role if provided
        if (isset($data['role']) && !in_array($data['role'], ['guru', 'admin'])) {
            return [
                'success' => false,
                'message' => 'Invalid role. Only guru or admin allowed.'
            ];
        }

        // Hash password if provided
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            // Remove password from data if empty or not provided
            unset($data['password']);
        }

        try {
            $updated = $this->userRepository->update($user, $data);

            if (!$updated) {
                return [
                    'success' => false,
                    'message' => 'Failed to update user'
                ];
            }

            // Refresh user data
            $user->refresh();

            return [
                'success' => true,
                'message' => 'User updated successfully',
                'data' => $user
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to update user: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete user for API response with validation
     */
    public function deleteUserForApi(int $id): array
    {
        $user = $this->userRepository->findById($id);

        if (!$user || !in_array($user->role, ['guru', 'admin'])) {
            return [
                'success' => false,
                'message' => 'User not found'
            ];
        }

        // Prevent self-deletion
        if ($user->id === Auth::id()) {
            return [
                'success' => false,
                'message' => 'Cannot delete your own account'
            ];
        }

        try {
            $deleted = $this->userRepository->delete($user);

            if (!$deleted) {
                return [
                    'success' => false,
                    'message' => 'Failed to delete user'
                ];
            }

            return [
                'success' => true,
                'message' => 'User deleted successfully'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to delete user: ' . $e->getMessage()
            ];
        }
    }

    public function isEmailUnique(string $email, ?int $excludeId = null): bool
    {
        $user = $this->userRepository->findByEmail($email);

        if (!$user) {
            return true;
        }

        if ($excludeId && $user->id === $excludeId) {
            return true;
        }

        return false;
    }

    public function getUserRoleOptions(): array
    {
        return [
            'admin' => 'Administrator',
            'guru' => 'Guru'
        ];
    }
}
