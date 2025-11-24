<?php

namespace Tests\Unit\Services;

use App\Models\Absence;
use App\Services\AbsenceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AbsenceServiceTest extends TestCase
{
    use RefreshDatabase;

    private AbsenceService $absenceService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->absenceService = app(AbsenceService::class);
    }

    public function test_can_create_absence(): void
    {
        $absenceData = [
            'absent_teacher_id' => 1,
            'classroom_id' => 1,
            'replaced_at' => now(),
            'periods_mask' => 3,
            'reason' => 'sakit'
        ];

        $absence = $this->absenceService->createAbsence($absenceData);

        $this->assertInstanceOf(Absence::class, $absence);
        $this->assertDatabaseHas('absences', [
            'absent_teacher_id' => 1,
            'reason' => 'sakit'
        ]);
    }
}
