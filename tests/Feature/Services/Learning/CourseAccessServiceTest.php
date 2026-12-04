<?php

namespace Tests\Feature\Services\Learning;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Department;
use App\Models\Entitlement;
use App\Models\Institution;
use App\Models\InstitutionCourseEnrolment;
use App\Models\InstitutionCourseOffering;
use App\Models\InstitutionLicence;
use App\Models\InstitutionMembership;
use App\Models\Level;
use App\Models\Partnership;
use App\Models\PartnershipCohort;
use App\Models\PartnershipCourseEnrolment;
use App\Models\PartnershipEnrolment;
use App\Models\PartnershipProgramme;
use App\Models\PlatformTutorAssignment;
use App\Models\Product;
use App\Models\ProductItem;
use App\Models\ProductPackage;
use App\Models\Programme;
use App\Models\ProgrammeCourse;
use App\Models\Semester;
use App\Models\Specialty;
use App\Models\User;
use App\Services\Learning\CourseAccessService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseAccessServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_package_entitlement_grants_access_until_its_expiration(): void
    {
        $this->travelTo('2026-06-01 12:00:00');
        $user = User::factory()->create();
        $course = $this->createPublishedCourse();
        $product = Product::create(['key' => 'hnd-exam', 'name' => 'HND Exam Preparation']);
        $package = ProductPackage::create([
            'product_id' => $product->id,
            'key' => 'hnd-exam-standard',
            'name' => 'Standard access',
            'status' => 'active',
        ]);
        ProductItem::create([
            'product_package_id' => $package->id,
            'course_id' => $course->id,
            'item_type' => 'course',
        ]);
        $entitlement = Entitlement::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'product_package_id' => $package->id,
            'status' => 'active',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
        ]);
        $access = app(CourseAccessService::class);

        self::assertTrue($user->isAccountActive());
        self::assertSame('published', $course->status);
        self::assertFalse($course->published_at->isFuture());
        self::assertSame(
            1,
            $user->entitlements()->whereHas('package.items', fn ($query) => $query
                ->where('course_id', $course->id))->count(),
        );
        self::assertTrue($access->canAccess($user, $course));

        $entitlement->update(['ends_at' => now()->subSecond()]);

        self::assertFalse($access->canAccess($user, $course));
    }

    public function test_institution_course_access_requires_active_membership_and_licence(): void
    {
        $user = User::factory()->create();
        $owner = User::factory()->create();
        $course = $this->createPublishedCourse();
        $institution = Institution::create([
            'created_by' => $owner->id,
            'name' => 'Learning College',
            'slug' => 'learning-college',
            'contact_email' => 'learning@example.com',
            'status' => 'active',
        ]);
        InstitutionLicence::create([
            'institution_id' => $institution->id,
            'licence_key' => 'learning-college-licence',
            'status' => 'active',
            'starts_on' => today()->subDay(),
            'ends_on' => today()->addDay(),
        ]);
        $level = Level::create(['code' => 1, 'name' => 'HND Year 1']);
        $academicYear = AcademicYear::create([
            'code' => '2026-2027',
            'starts_on' => today()->subMonth(),
            'ends_on' => today()->addMonths(11),
            'status' => 'active',
        ]);
        $semester = Semester::create([
            'academic_year_id' => $academicYear->id,
            'number' => 1,
            'name' => 'Semester 1',
            'starts_on' => today()->subMonth(),
            'ends_on' => today()->addMonths(5),
            'status' => 'active',
        ]);
        $offering = InstitutionCourseOffering::create([
            'institution_id' => $institution->id,
            'course_id' => $course->id,
            'level_id' => $level->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'offering_code' => 'HND1-COURSE-01',
            'status' => 'active',
        ]);
        InstitutionCourseEnrolment::create([
            'institution_course_offering_id' => $offering->id,
            'user_id' => $user->id,
            'status' => 'active',
        ]);
        $access = app(CourseAccessService::class);

        self::assertFalse($access->canAccess($user, $course));

        InstitutionMembership::create([
            'institution_id' => $institution->id,
            'user_id' => $user->id,
            'status' => 'active',
            'joined_at' => now(),
        ]);

        self::assertTrue($user->isAccountActive());
        self::assertNotNull($institution->fresh()->activeLicence);
        self::assertTrue($access->canAccess($user, $course));
    }

    public function test_partnership_enrolment_and_mapped_cohort_tutor_assignments_grant_scoped_access(): void
    {
        $learner = User::factory()->create();
        $tutor = User::factory()->create();
        $owner = User::factory()->create();
        $course = $this->createPublishedCourse();
        $unmappedCourse = $this->createPublishedCourse();
        $cohort = $this->createPartnershipCohort($owner, $course);
        $partnershipProgramme = $cohort->partnershipProgramme;
        $enrolment = PartnershipEnrolment::create([
            'partnership_programme_id' => $partnershipProgramme->id,
            'partnership_cohort_id' => $cohort->id,
            'user_id' => $learner->id,
            'source' => 'direct',
            'status' => 'active',
        ]);
        $courseEnrolment = PartnershipCourseEnrolment::create([
            'partnership_enrolment_id' => $enrolment->id,
            'partnership_cohort_id' => $cohort->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);
        PlatformTutorAssignment::create([
            'user_id' => $tutor->id,
            'partnership_cohort_id' => $cohort->id,
            'starts_at' => now()->subMinute(),
            'ends_at' => now()->addDay(),
        ]);
        $access = app(CourseAccessService::class);

        self::assertTrue($access->canAccess($learner, $course));
        self::assertTrue($access->canAccess($tutor, $course));
        self::assertFalse($access->canAccess($tutor, $unmappedCourse));

        $courseEnrolment->update(['status' => 'inactive']);
        self::assertFalse($access->canAccess($learner, $course));
    }

    private function createPublishedCourse(): Course
    {
        return Course::create([
            'code' => 'COURSE-'.fake()->unique()->numerify('####'),
            'slug' => 'course-'.fake()->unique()->numerify('####'),
            'name' => 'HND Course',
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);
    }

    private function createPartnershipCohort(User $creator, Course $course): PartnershipCohort
    {
        $department = Department::create(['code' => 'TEST-DEPT', 'name' => 'Test Department']);
        $programme = Programme::create([
            'department_id' => $department->id,
            'code' => 'TEST-PROGRAMME',
            'slug' => 'test-programme',
            'name' => 'Test Programme',
            'qualification' => 'HND',
            'is_active' => true,
        ]);
        $specialty = Specialty::create([
            'programme_id' => $programme->id,
            'code' => 'TEST-SPECIALTY',
            'slug' => 'test-specialty',
            'name' => 'Test Specialty',
            'is_active' => true,
        ]);
        $level = Level::create(['code' => 1, 'name' => 'HND Year 1']);
        $academicYear = AcademicYear::create([
            'code' => 'TEST-2026',
            'starts_on' => today()->subMonth(),
            'ends_on' => today()->addMonths(11),
            'status' => 'active',
        ]);
        $semester = Semester::create([
            'academic_year_id' => $academicYear->id,
            'number' => 1,
            'name' => 'Semester 1',
            'starts_on' => today()->subMonth(),
            'ends_on' => today()->addMonths(5),
            'status' => 'active',
        ]);
        ProgrammeCourse::create([
            'programme_id' => $programme->id,
            'specialty_id' => $specialty->id,
            'level_id' => $level->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'course_id' => $course->id,
        ]);
        $partnership = Partnership::create([
            'created_by' => $creator->id,
            'name' => 'Test Partnership',
            'slug' => 'test-partnership',
            'status' => 'active',
        ]);
        $partnershipProgramme = PartnershipProgramme::create([
            'partnership_id' => $partnership->id,
            'programme_id' => $programme->id,
            'status' => 'active',
        ]);

        return PartnershipCohort::create([
            'partnership_programme_id' => $partnershipProgramme->id,
            'academic_year_id' => $academicYear->id,
            'name' => 'Test Cohort',
            'code' => 'TEST-COHORT',
            'status' => 'active',
            'starts_on' => today()->subDay(),
            'ends_on' => today()->addDay(),
        ]);
    }
}
