<?php

namespace Tests\Feature\Manager;

use App\Models\ContentAsset;
use App\Models\ContentPublication;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Institution;
use App\Models\Lesson;
use App\Models\LessonQuiz;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Manager\Concerns\CreatesManagerAccounts;
use Tests\TestCase;

class ManagerContentControllerTest extends TestCase
{
    use CreatesManagerAccounts;
    use RefreshDatabase;

    public function test_creates_a_lesson_with_its_first_draft_version(): void
    {
        $manager = $this->createContentManager();
        $module = $this->createPlatformModule();

        $this->actingAs($manager)
            ->post(route('manager.lessons.store'), [
                'course_module_id' => $module->id,
                'code' => 'LESSON-01',
                'title' => 'Introduction to Accounting',
                'summary' => 'Core principles and terminology.',
                'learning_objectives' => 'Explain the accounting equation.',
                'estimated_duration_minutes' => 45,
                'position' => 1,
                'body' => 'Assets = liabilities + equity.',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $lesson = Lesson::query()->where('code', 'LESSON-01')->firstOrFail();
        $this->assertDatabaseHas('lessons', [
            'id' => $lesson->id,
            'learning_objectives' => 'Explain the accounting equation.',
            'estimated_duration_minutes' => 45,
            'status' => 'draft',
        ]);
        $this->assertDatabaseHas('lesson_versions', [
            'lesson_id' => $lesson->id,
            'created_by' => $manager->id,
            'version' => 1,
            'body' => 'Assets = liabilities + equity.',
            'status' => 'draft',
        ]);
    }

    public function test_institution_owned_lesson_versions_are_not_manager_accessible(): void
    {
        $manager = $this->createContentManager();
        $institution = Institution::query()->create([
            'created_by' => $manager->id,
            'name' => 'Partner Institute',
            'slug' => 'partner-institute',
            'contact_email' => 'contact@example.test',
            'status' => 'active',
        ]);
        $course = Course::query()->create([
            'owner_institution_id' => $institution->id,
            'code' => 'INST-101',
            'slug' => 'institution-course',
            'name' => 'Institution Course',
            'status' => 'published',
        ]);
        $module = $course->modules()->create([
            'code' => 'INST-MOD-1',
            'title' => 'Institution Module',
            'position' => 1,
            'status' => 'published',
        ]);
        $lesson = $module->lessons()->create([
            'code' => 'INST-LESSON-1',
            'title' => 'Institution Lesson',
            'position' => 1,
            'status' => 'draft',
        ]);

        $this->actingAs($manager)
            ->post(route('manager.lessons.versions.store', $lesson), ['body' => 'Unauthorized edit'])
            ->assertNotFound();

        $this->assertDatabaseCount('lesson_versions', 0);
    }

    public function test_file_resources_and_https_links_are_saved_with_private_defaults(): void
    {
        Storage::fake('local');
        $manager = $this->createContentManager();
        $lesson = $this->createPlatformModule()->lessons()->create([
            'code' => 'LESSON-RESOURCE',
            'title' => 'Resource lesson',
            'position' => 1,
            'status' => 'draft',
        ]);

        $this->actingAs($manager)
            ->post(route('manager.resources.store', $lesson), [
                'title' => 'Course guide',
                'description' => 'Revision notes',
                'file' => UploadedFile::fake()->create('course-guide.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $asset = ContentAsset::query()->firstOrFail();
        $this->assertDatabaseHas('resources', [
            'lesson_id' => $lesson->id,
            'content_asset_id' => $asset->id,
            'status' => 'private',
        ]);
        Storage::disk('local')->assertExists($asset->storage_key);

        $this->post(route('manager.links.store', $lesson), [
            'title' => 'Video lesson',
            'description' => 'External video',
            'url' => 'https://videos.example.test/lesson',
        ])->assertRedirect();

        $this->assertDatabaseHas('lesson_links', [
            'lesson_id' => $lesson->id,
            'title' => 'Video lesson',
            'url' => 'https://videos.example.test/lesson',
            'status' => 'private',
        ]);

        $this->get(route('manager.content.index'))
            ->assertOk()
            ->assertSee('Resource lesson')
            ->assertSee('Video lesson');

        $this->from(route('manager.content.index'))
            ->post(route('manager.links.store', $lesson), [
                'title' => 'Insecure link',
                'url' => 'http://videos.example.test/lesson',
            ])
            ->assertRedirect(route('manager.content.index'))
            ->assertSessionHasErrors('url');
    }

    public function test_lesson_versions_require_review_before_publication(): void
    {
        $manager = $this->createContentManager();
        $lesson = $this->createPlatformModule()->lessons()->create([
            'code' => 'LESSON-REVIEW',
            'title' => 'Reviewed lesson',
            'position' => 1,
            'status' => 'draft',
        ]);
        $version = $lesson->versions()->create([
            'created_by' => $manager->id,
            'version' => 1,
            'body' => 'Reviewed lesson body.',
            'status' => 'draft',
        ]);

        $this->actingAs($manager)
            ->post(route('manager.content.publish', $version))
            ->assertConflict();

        $this->post(route('manager.content.submit-review', $version))
            ->assertRedirect();
        $this->assertDatabaseHas('lesson_versions', ['id' => $version->id, 'status' => 'in_review']);

        $this->post(route('manager.content.review', $version), [
            'status' => 'approved',
            'comments' => 'Content checked.',
        ])->assertRedirect();
        $this->assertDatabaseHas('lesson_versions', ['id' => $version->id, 'status' => 'approved']);

        $this->post(route('manager.content.publish', $version))
            ->assertRedirect();
        $this->assertDatabaseHas('lesson_versions', ['id' => $version->id, 'status' => 'published']);
        $this->assertDatabaseHas('lessons', ['id' => $lesson->id, 'status' => 'published']);
        $this->assertDatabaseHas('content_publications', [
            'lesson_version_id' => $version->id,
            'institution_id' => null,
            'status' => 'published',
        ]);

        $this->delete(route('manager.content.unpublish', $version))
            ->assertRedirect();
        $this->assertDatabaseHas('lesson_versions', ['id' => $version->id, 'status' => 'approved']);
        $this->assertDatabaseHas('content_publications', [
            'lesson_version_id' => $version->id,
            'status' => 'unpublished',
        ]);
        self::assertSame(1, ContentPublication::query()->where('lesson_version_id', $version->id)->count());
    }

    public function test_quiz_requires_five_questions_before_activation(): void
    {
        $manager = $this->createContentManager();
        $lesson = $this->createPlatformModule()->lessons()->create([
            'code' => 'LESSON-QUIZ',
            'title' => 'Quiz lesson',
            'position' => 1,
            'status' => 'draft',
        ]);

        $this->actingAs($manager)
            ->post(route('manager.quizzes.store', $lesson), [
                'title' => 'Practice quiz',
                'passing_score_percent' => 60,
            ])
            ->assertRedirect();

        $quiz = LessonQuiz::query()->where('lesson_id', $lesson->id)->firstOrFail();
        for ($number = 1; $number <= 4; $number++) {
            $this->post(route('manager.questions.store', $quiz), [
                'prompt' => 'Question '.$number,
                'points' => 1,
                'options' => ['Correct', 'Incorrect A', 'Incorrect B', 'Incorrect C'],
                'correct_option' => 0,
            ])->assertRedirect();
        }

        $this->from(route('manager.content.index'))
            ->patch(route('manager.quizzes.status', $quiz), ['status' => 'active'])
            ->assertRedirect(route('manager.content.index'))
            ->assertSessionHasErrors('status');
        $this->assertDatabaseHas('lesson_quizzes', ['id' => $quiz->id, 'status' => 'draft']);

        $this->post(route('manager.questions.store', $quiz), [
            'prompt' => 'Question 5',
            'points' => 1,
            'options' => ['Correct', 'Incorrect A', 'Incorrect B', 'Incorrect C'],
            'correct_option' => 0,
        ])->assertRedirect();

        $this->patch(route('manager.quizzes.status', $quiz), ['status' => 'active'])
            ->assertRedirect();
        $this->assertDatabaseHas('lesson_quizzes', ['id' => $quiz->id, 'status' => 'active']);
    }

    private function createPlatformModule(): CourseModule
    {
        $course = Course::query()->create([
            'code' => 'PLAT-COURSE',
            'slug' => 'platform-course',
            'name' => 'Platform Course',
            'status' => 'draft',
        ]);

        return $course->modules()->create([
            'code' => 'PLAT-MOD-1',
            'title' => 'Platform Module',
            'position' => 1,
            'status' => 'draft',
        ]);
    }
}
