<?php

namespace Tests\Unit\Services;

use App\Services\Auth\AuthenticationService;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthenticationServiceTest extends TestCase
{
    use RefreshDatabase;

    private AuthenticationService $authService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->authService = app(AuthenticationService::class);
    }

    public function test_can_create_user(): void
    {
        $userData = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'role' => 'guru'
        ];

        $user = $this->authService->createUser($userData);

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'name' => 'Test User'
        ]);
        $this->assertEquals('guru', $user->role);
    }
}
