<?php

namespace Tests\Feature\Manager;

use App\Models\Course;
use App\Models\Department;
use App\Models\Institution;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Manager\Concerns\CreatesManagerAccounts;
use Tests\TestCase;

class ManagerAcademicControllerTest extends TestCase
{
    use CreatesManagerAccounts;
    use RefreshDatabase;

    public function test_academic_catalogue_excludes_institution_owned_courses(): void
    {
        $manager = $this->createContentManager();
        $institution = Institution::query()->create([
            'created_by' => $manager->id,
            'name' => 'Partner Institute',
            'slug' => 'partner-institute',
            'contact_email' => 'contact@example.test',
            'status' => 'active',
        ]);
        Course::query()->create([
            'code' => 'PLAT-101',
            'slug' => 'platform-course',
            'name' => 'Platform Course',
            'status' => 'draft',
        ]);
        Course::query()->create([
            'owner_institution_id' => $institution->id,
            'code' => 'INST-101',
            'slug' => 'institution-course',
            'name' => 'Institution Only Course',
            'status' => 'draft',
        ]);

        $this->actingAs($manager)
            ->get(route('manager.academics.index'))
            ->assertOk()
            ->assertSee('Platform Course')
            ->assertDontSee('Institution Only Course');
    }

    public function test_creating_course_saves_a_platform_draft(): void
    {
        $manager = $this->createContentManager();
        $department = Department::query()->create([
            'code' => 'UNITTEST',
            'name' => 'Unit Test Department',
            'is_active' => true,
        ]);

        $this->actingAs($manager)
            ->post(route('manager.courses.store'), [
                'department_id' => $department->id,
                'code' => 'HND-ACC-101',
                'name' => 'Financial Accounting',
                'description' => 'Core HND accounting course.',
                'learning_objectives' => 'Prepare and interpret financial statements.',
                'credit_value' => 6,
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('courses', [
            'department_id' => $department->id,
            'owner_institution_id' => null,
            'code' => 'HND-ACC-101',
            'slug' => 'financial-accounting-hnd-acc-101',
            'status' => 'draft',
            'credit_value' => 6,
            'created_by' => $manager->id,
        ]);
    }
}
