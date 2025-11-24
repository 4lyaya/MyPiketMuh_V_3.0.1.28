<?php

namespace Tests\Unit\Services;

use App\Models\Classroom;
use App\Repositories\Contracts\ClassroomRepositoryInterface;
use App\Services\ClassroomService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Mockery;
use Tests\TestCase;

class ClassroomServiceTest extends TestCase
{
    use RefreshDatabase;

    private ClassroomService $classroomService;
    private ClassroomRepositoryInterface $classroomRepository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->classroomRepository = Mockery::mock(ClassroomRepositoryInterface::class);
        $this->classroomService = new ClassroomService($this->classroomRepository);
    }

    public function test_can_create_classroom(): void
    {
        $classroomData = ['name' => 'X IPA 1'];
        $classroom = Classroom::factory()->make($classroomData);

        $this->classroomRepository
            ->shouldReceive('create')
            ->with($classroomData)
            ->once()
            ->andReturn($classroom);

        $result = $this->classroomService->createClassroom($classroomData);

        $this->assertInstanceOf(Classroom::class, $result);
        $this->assertEquals('X IPA 1', $result->name);
    }

    public function test_can_get_all_classrooms_paginated(): void
    {
        $paginator = new LengthAwarePaginator([], 0, 10);

        $this->classroomRepository
            ->shouldReceive('getAllPaginated')
            ->with(10)
            ->once()
            ->andReturn($paginator);

        $result = $this->classroomService->getAllClassrooms();

        $this->assertArrayHasKey('classrooms', $result);
        $this->assertInstanceOf(LengthAwarePaginator::class, $result['classrooms']);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
