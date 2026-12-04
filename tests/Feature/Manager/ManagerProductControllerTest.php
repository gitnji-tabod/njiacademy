<?php

namespace Tests\Feature\Manager;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Department;
use App\Models\Level;
use App\Models\ProductPackage;
use App\Models\Programme;
use App\Models\ProgrammeCourse;
use App\Models\Semester;
use App\Models\Specialty;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Manager\Concerns\CreatesManagerAccounts;
use Tests\TestCase;

class ManagerProductControllerTest extends TestCase
{
    use CreatesManagerAccounts;
    use RefreshDatabase;

    public function test_exam_prep_package_requires_xaf_price_and_published_hnd_course_to_activate(): void
    {
        $manager = $this->createContentManager();
        $course = $this->createMappedHndCourse();

        $this->actingAs($manager)
            ->post(route('manager.packages.store'), [
                'key' => 'hnd-accounting-prep',
                'name' => 'Accounting Exam Preparation',
                'package_type' => 'exam_prep',
                'course_ids' => [$course->id],
            ])
            ->assertRedirect();

        $package = ProductPackage::query()->where('key', 'hnd-accounting-prep')->firstOrFail();

        $this->from(route('manager.products.index'))
            ->patch(route('manager.packages.status', $package), ['status' => 'active'])
            ->assertRedirect(route('manager.products.index'))
            ->assertSessionHasErrors('status');
        $this->assertDatabaseHas('product_packages', ['id' => $package->id, 'status' => 'draft']);

        $this->put(route('manager.packages.price', $package), [
            'amount' => 25000,
            'billing_interval' => 'one_time',
        ])->assertRedirect();

        $course->update(['status' => 'published']);
        $this->patch(route('manager.packages.status', $package), ['status' => 'active'])
            ->assertRedirect();

        $this->assertDatabaseHas('product_packages', ['id' => $package->id, 'status' => 'active']);
        $this->assertDatabaseHas('product_prices', [
            'product_package_id' => $package->id,
            'currency' => 'XAF',
            'amount' => 25000,
            'billing_interval' => 'one_time',
            'is_active' => true,
        ]);
    }

    public function test_products_screen_shows_only_hnd_exam_prep_packages(): void
    {
        $manager = $this->createContentManager();
        ProductPackage::query()->where('key', 'institutional_lms_standard')->update(['name' => 'Restricted LMS Package']);

        $this->actingAs($manager)
            ->get(route('manager.products.index'))
            ->assertOk()
            ->assertSee('Exam Preparation Access')
            ->assertDontSee('Restricted LMS Package')
            ->assertDontSee('Order reference');

        $restrictedPackage = ProductPackage::query()->where('key', 'institutional_lms_standard')->firstOrFail();
        $this->put(route('manager.packages.update', $restrictedPackage), [])
            ->assertNotFound();
    }

    private function createMappedHndCourse(): Course
    {
        $department = Department::query()->where('code', 'BUSINESS')->firstOrFail();
        $programme = Programme::query()->where('code', 'HND-BUSINESS')->firstOrFail();
        $specialty = Specialty::query()->where('code', 'ACCOUNTING-FINANCE')->firstOrFail();
        $level = Level::query()->where('code', 1)->firstOrFail();
        $year = AcademicYear::query()->create([
            'code' => '2025-2026',
            'starts_on' => '2025-09-01',
            'ends_on' => '2026-08-31',
            'status' => 'active',
        ]);
        $semester = Semester::query()->create([
            'academic_year_id' => $year->id,
            'number' => 1,
            'name' => 'Semester 1',
            'starts_on' => '2025-09-01',
            'ends_on' => '2026-01-31',
            'status' => 'active',
        ]);
        $course = Course::query()->create([
            'department_id' => $department->id,
            'code' => 'ACC-101',
            'slug' => 'financial-accounting',
            'name' => 'Financial Accounting',
            'status' => 'draft',
        ]);

        ProgrammeCourse::query()->create([
            'programme_id' => $programme->id,
            'specialty_id' => $specialty->id,
            'level_id' => $level->id,
            'academic_year_id' => $year->id,
            'semester_id' => $semester->id,
            'course_id' => $course->id,
        ]);

        return $course;
    }
}
