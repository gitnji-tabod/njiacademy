<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Department;
use App\Models\Entitlement;
use App\Models\Lesson;
use App\Models\Level;
use App\Models\Product;
use App\Models\Programme;
use App\Models\ProgrammeCourse;
use App\Models\Semester;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_screens_redirect_guests_to_login(): void
    {
        foreach (['/student', '/student/catalogue'] as $path) {
            $this->get($path)->assertRedirect(route('login'));
        }
    }

    public function test_all_student_screens_render_for_authenticated_users(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/student')
            ->assertOk()
            ->assertSee('Welcome back');

        foreach ([
            'learning', 'catalogue', 'course', 'lesson', 'quiz', 'exams', 'exam',
            'results', 'progress', 'resources', 'payments', 'profile', 'onboarding',
        ] as $screen) {
            $this->get(route('student.screen', ['screen' => $screen]))->assertOk();
        }
    }

    public function test_learning_lists_only_courses_with_an_active_entitlement(): void
    {
        $student = User::factory()->create();
        $course = $this->createCourse('SE-101', 'intro-software-engineering', 'Introduction to Software Engineering');
        $product = Product::query()->create([
            'key' => 'hnd-exam-preparation',
            'name' => 'HND Exam Preparation',
            'status' => 'active',
        ]);
        Entitlement::query()->create([
            'user_id' => $student->id,
            'product_id' => $product->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);

        $this->actingAs($student)
            ->get(route('student.screen', ['screen' => 'learning']))
            ->assertOk()
            ->assertSee('Introduction to Software Engineering')
            ->assertSee('Access active');
    }

    public function test_catalogue_shows_published_courses_but_not_drafts(): void
    {
        $student = User::factory()->create();
        $publishedCourse = $this->createCourse('SE-102', 'programming-fundamentals', 'Programming Fundamentals');
        $draftCourse = Course::query()->create([
            'code' => 'SE-103',
            'slug' => 'draft-databases',
            'name' => 'Draft Database Course',
            'status' => 'draft',
        ]);

        $this->actingAs($student)
            ->get(route('student.screen', ['screen' => 'catalogue']))
            ->assertOk()
            ->assertSee($publishedCourse->name)
            ->assertDontSee($draftCourse->name);
    }

    public function test_catalogue_applies_specialty_and_level_filters_to_the_same_mapping(): void
    {
        $student = User::factory()->create();
        $department = Department::query()->create([
            'code' => 'IT',
            'name' => 'Information Technology',
        ]);
        $programme = Programme::query()->create([
            'department_id' => $department->id,
            'code' => 'HND-SE',
            'slug' => 'hnd-software-engineering',
            'name' => 'HND Software Engineering',
        ]);
        $softwareSpecialty = Specialty::query()->create([
            'programme_id' => $programme->id,
            'code' => 'SE',
            'slug' => 'software-engineering',
            'name' => 'Software Engineering',
        ]);
        $networkSpecialty = Specialty::query()->create([
            'programme_id' => $programme->id,
            'code' => 'NW',
            'slug' => 'networking',
            'name' => 'Networking',
        ]);
        $level200 = Level::query()->create(['code' => 200, 'name' => 'HND Level 2']);
        $level300 = Level::query()->create(['code' => 300, 'name' => 'HND Level 3']);
        $academicYear = AcademicYear::query()->create([
            'code' => '2025-2026',
            'starts_on' => '2025-09-01',
            'ends_on' => '2026-08-31',
            'status' => 'active',
        ]);
        $semester = Semester::query()->create([
            'academic_year_id' => $academicYear->id,
            'number' => 1,
            'name' => 'Semester 1',
            'starts_on' => '2025-09-01',
            'ends_on' => '2026-01-31',
            'status' => 'active',
        ]);
        $matchingCourse = $this->createCourse('SE-105', 'software-level-two', 'Software Engineering Level 2', $department->id);
        $crossMatchingCourse = $this->createCourse('SE-106', 'split-mapping-course', 'Split Mapping Course', $department->id);

        ProgrammeCourse::query()->create([
            'programme_id' => $programme->id,
            'specialty_id' => $softwareSpecialty->id,
            'level_id' => $level200->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'course_id' => $matchingCourse->id,
        ]);
        ProgrammeCourse::query()->create([
            'programme_id' => $programme->id,
            'specialty_id' => $softwareSpecialty->id,
            'level_id' => $level300->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'course_id' => $crossMatchingCourse->id,
        ]);
        ProgrammeCourse::query()->create([
            'programme_id' => $programme->id,
            'specialty_id' => $networkSpecialty->id,
            'level_id' => $level200->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'course_id' => $crossMatchingCourse->id,
        ]);

        $this->actingAs($student)
            ->get(route('student.screen', [
                'screen' => 'catalogue',
                'specialty' => $softwareSpecialty->id,
                'level' => $level200->id,
            ]))
            ->assertOk()
            ->assertSee($matchingCourse->name)
            ->assertDontSee($crossMatchingCourse->name);
    }

    public function test_lesson_content_is_not_available_without_course_access(): void
    {
        $student = User::factory()->create();
        $course = $this->createCourse('SE-104', 'protected-course', 'Protected Course');
        $module = CourseModule::query()->create([
            'course_id' => $course->id,
            'code' => 'MOD-1',
            'title' => 'Module One',
            'position' => 1,
            'status' => 'published',
        ]);
        $lesson = Lesson::query()->create([
            'course_module_id' => $module->id,
            'code' => 'LESSON-1',
            'title' => 'Protected Lesson',
            'position' => 1,
            'status' => 'published',
        ]);

        $this->actingAs($student)
            ->get(route('student.screen', ['screen' => 'lesson', 'lesson' => $lesson->id]))
            ->assertNotFound();
    }

    private function createCourse(string $code, string $slug, string $name, ?int $departmentId = null): Course
    {
        return Course::query()->create([
            'department_id' => $departmentId,
            'code' => $code,
            'slug' => $slug,
            'name' => $name,
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);
    }
}
