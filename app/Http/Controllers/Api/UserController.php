<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserStoreRequest;
use App\Http\Requests\User\UserUpdateRequest;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {}

    /**
     * Get all users (only guru and admin roles)
     */
    public function index(): JsonResponse
    {
        $result = $this->userService->getAllUsersForApi();
        return response()->json($result);
    }

    /**
     * Create new user
     */
    public function store(UserStoreRequest $request): JsonResponse
    {
        $result = $this->userService->createUserForApi($request->validated());
        $statusCode = $result['success'] ? 201 : 400;
        return response()->json($result, $statusCode);
    }

    /**
     * Get specific user
     */
    public function show(int $id): JsonResponse
    {
        $result = $this->userService->getUserForApi($id);
        $statusCode = $result['success'] ? 200 : 404;
        return response()->json($result, $statusCode);
    }

    /**
     * Update user
     */
    public function update(UserUpdateRequest $request, int $id): JsonResponse
    {
        $result = $this->userService->updateUserForApi($id, $request->validated());

        // Determine appropriate status code
        $statusCode = match (true) {
            $result['success'] => 200,
            $result['message'] === 'User not found' => 404,
            default => 400
        };

        return response()->json($result, $statusCode);
    }

    /**
     * Delete user
     */
    public function destroy(int $id): JsonResponse
    {
        $result = $this->userService->deleteUserForApi($id);

        // Determine appropriate status code
        $statusCode = match (true) {
            $result['success'] => 200,
            $result['message'] === 'User not found' => 404,
            $result['message'] === 'Cannot delete your own account' => 403,
            default => 400
        };

        return response()->json($result, $statusCode);
    }
}
