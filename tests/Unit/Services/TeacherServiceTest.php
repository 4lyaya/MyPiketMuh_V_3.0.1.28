<?php

namespace Tests\Unit\Services;

use App\Models\Teacher;
use App\Repositories\Contracts\TeacherRepositoryInterface;
use App\Services\TeacherService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Mockery;
use Tests\TestCase;

class TeacherServiceTest extends TestCase
{
    use RefreshDatabase;

    private TeacherService $teacherService;
    private TeacherRepositoryInterface $teacherRepository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->teacherRepository = Mockery::mock(TeacherRepositoryInterface::class);
        $this->teacherService = new TeacherService($this->teacherRepository);
    }

    public function test_can_create_teacher(): void
    {
        $teacherData = [
            'name' => 'John Doe',
            'phone' => '081234567890',
            'status' => 'guru',
            'alamat' => 'Jl. Contoh No. 123'
        ];

        $teacher = Teacher::factory()->make($teacherData);

        $this->teacherRepository
            ->shouldReceive('create')
            ->with($teacherData)
            ->once()
            ->andReturn($teacher);

        $result = $this->teacherService->createTeacher($teacherData);

        $this->assertInstanceOf(Teacher::class, $result);
        $this->assertEquals('John Doe', $result->name);
    }

    public function test_can_soft_delete_teacher(): void
    {
        $teacher = Teacher::factory()->create();

        $this->teacherRepository
            ->shouldReceive('findById')
            ->with(1)
            ->once()
            ->andReturn($teacher);

        $this->teacherRepository
            ->shouldReceive('delete')
            ->with($teacher)
            ->once()
            ->andReturn(true);

        $result = $this->teacherService->softDeleteTeacher(1);

        $this->assertTrue($result);
    }

    public function test_returns_false_when_teacher_not_found_for_soft_delete(): void
    {
        $this->teacherRepository
            ->shouldReceive('findById')
            ->with(999)
            ->once()
            ->andReturn(null);

        $result = $this->teacherService->softDeleteTeacher(999);

        $this->assertFalse($result);
    }

    public function test_can_get_teacher_status_options(): void
    {
        $expectedOptions = [
            'kepala sekolah' => 'Kepala Sekolah',
            'guru' => 'Guru',
            'karyawan' => 'Karyawan'
        ];

        $result = $this->teacherService->getTeacherStatusOptions();

        $this->assertEquals($expectedOptions, $result);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
