<?php

namespace Tests\Unit\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\UserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class UserServiceTest extends TestCase
{
    use RefreshDatabase;

    private UserService $userService;
    private UserRepositoryInterface $userRepository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->userRepository = Mockery::mock(UserRepositoryInterface::class);
        $this->userService = new UserService($this->userRepository);
    }

    public function test_can_create_user_with_hashed_password(): void
    {
        $userData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'role' => 'admin'
        ];

        $user = User::factory()->make($userData);
        $user->password = 'hashed_password'; // Simulate hashed password

        $this->userRepository
            ->shouldReceive('create')
            ->with(Mockery::on(function ($data) {
                return $data['password'] !== 'password123'; // Password should be hashed
            }))
            ->once()
            ->andReturn($user);

        $result = $this->userService->createUser($userData);

        $this->assertTrue($result['success']);
        $this->assertEquals('User created successfully', $result['message']);
        $this->assertInstanceOf(User::class, $result['data']);
    }

    public function test_returns_error_when_user_not_found_for_update(): void
    {
        $this->userRepository
            ->shouldReceive('findById')
            ->with(999)
            ->once()
            ->andReturn(null);

        $result = $this->userService->updateUser(999, ['name' => 'Updated Name']);

        $this->assertFalse($result['success']);
        $this->assertEquals('User not found', $result['message']);
    }

    public function test_removes_password_when_empty_during_update(): void
    {
        $user = User::factory()->create();

        $updateData = [
            'name' => 'Updated Name',
            'password' => ''
        ];

        $this->userRepository
            ->shouldReceive('findById')
            ->with(1)
            ->once()
            ->andReturn($user);

        $this->userRepository
            ->shouldReceive('update')
            ->with($user, ['name' => 'Updated Name'])
            ->once()
            ->andReturn(true);

        $result = $this->userService->updateUser(1, $updateData);

        $this->assertTrue($result['success']);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
