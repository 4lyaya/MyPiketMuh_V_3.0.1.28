<?php

namespace Tests\Unit\Http\Controllers\Admin;

use App\Http\Controllers\Admin\ClassroomController;
use App\Services\ClassroomService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Mockery;
use Tests\TestCase;

class ClassroomControllerTest extends TestCase
{
    private ClassroomController $controller;
    private ClassroomService $classroomService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->classroomService = Mockery::mock(ClassroomService::class);
        $this->controller = new ClassroomController($this->classroomService);
    }

    public function test_index_returns_view_with_classrooms(): void
    {
        $data = ['classrooms' => 'mocked_data'];

        $this->classroomService
            ->shouldReceive('getAllClassrooms')
            ->once()
            ->andReturn($data);

        $response = $this->controller->index();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('admin.classrooms.index', $response->getName());
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
