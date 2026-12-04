<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\ContentAsset;
use App\Models\ContentPublication;
use App\Models\CourseModule;
use App\Models\Lesson;
use App\Models\LessonLink;
use App\Models\LessonQuiz;
use App\Models\LessonVersion;
use App\Models\Question;
use App\Models\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ManagerContentController extends Controller
{
    public function index(): View
    {
        return view('pages.manager.content.index', [
            'modules' => $this->globalModules()->with('course')->orderBy('course_id')->orderBy('position')->get(),
            'lessons' => $this->globalLessons()
                ->with([
                    'courseModule.course',
                    'versions.reviews.reviewer',
                    'resources' => fn (Relation $query) => $query->whereIn(
                        'resources.id',
                        $this->visibleResources()->select('resources.id'),
                    )->with('contentAsset'),
                    'links',
                    'quizzes.questions.options',
                ])
                ->withCount(['links', 'quizzes', 'versions'])
                ->latest('updated_at')
                ->paginate(10)
                ->withQueryString(),
            'reviewQueue' => LessonVersion::query()
                ->where('status', 'in_review')
                ->whereHas('lesson', fn (Builder $query) => $query->whereHas(
                    'courseModule.course',
                    fn (Builder $courseQuery) => $courseQuery->whereNull('owner_institution_id'),
                ))
                ->with(['lesson.courseModule.course', 'creator'])
                ->latest()
                ->paginate(10, ['*'], 'review_page')
                ->withQueryString(),
            'resourceCount' => $this->visibleResources()->count(),
        ]);
    }

    public function storeLesson(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'course_module_id' => ['required', 'integer', Rule::exists('course_modules', 'id')],
            'code' => ['required', 'string', 'max:64', 'alpha_dash:ascii'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:5000'],
            'learning_objectives' => ['nullable', 'string', 'max:10000'],
            'estimated_duration_minutes' => ['nullable', 'integer', 'between:1,1440'],
            'position' => ['required', 'integer', 'between:1,999'],
            'body' => ['required', 'string', 'max:100000'],
        ]);
        $module = $this->findGlobalModule((int) $data['course_module_id']);

        if ($module->lessons()->where('code', $data['code'])->exists()) {
            throw ValidationException::withMessages([
                'code' => 'A lesson with this code already exists in the selected module.',
            ]);
        }

        DB::transaction(function () use ($data, $module, $request): void {
            $lesson = $module->lessons()->create([
                'code' => $data['code'],
                'title' => $data['title'],
                'summary' => $data['summary'] ?? null,
                'learning_objectives' => $data['learning_objectives'] ?? null,
                'estimated_duration_minutes' => $data['estimated_duration_minutes'] ?? null,
                'position' => $data['position'],
                'status' => 'draft',
            ]);

            $lesson->versions()->create([
                'created_by' => $request->user()->id,
                'version' => 1,
                'body' => $data['body'],
                'status' => 'draft',
            ]);
        });

        return back()->with('status', 'Lesson created as a draft with its first content version.');
    }

    public function updateLesson(Request $request, Lesson $lesson): RedirectResponse
    {
        $lesson = $this->findGlobalLesson($lesson->id);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:64', 'alpha_dash:ascii', Rule::unique('lessons', 'code')->where('course_module_id', $lesson->course_module_id)->ignore($lesson)],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:5000'],
            'learning_objectives' => ['nullable', 'string', 'max:10000'],
            'estimated_duration_minutes' => ['nullable', 'integer', 'between:1,1440'],
            'position' => ['required', 'integer', 'between:1,999'],
        ]);

        $lesson->update($data);

        return back()->with('status', 'Lesson details updated.');
    }

    public function storeLessonVersion(Request $request, Lesson $lesson): RedirectResponse
    {
        $lesson = $this->findGlobalLesson($lesson->id);
        $data = $request->validate(['body' => ['required', 'string', 'max:100000']]);

        DB::transaction(function () use ($lesson, $data, $request): void {
            $nextVersion = ((int) $lesson->versions()->max('version')) + 1;
            $lesson->versions()->create([
                'created_by' => $request->user()->id,
                'version' => $nextVersion,
                'body' => $data['body'],
                'status' => 'draft',
            ]);
        });

        return back()->with('status', 'A new draft version was created. Previous versions remain available.');
    }

    public function submitVersionForReview(LessonVersion $version): RedirectResponse
    {
        $version = $this->findGlobalVersion($version->id);
        abort_unless($version->status === 'draft', 409, 'Only a draft version can be submitted for review.');

        $version->update(['status' => 'in_review']);

        return back()->with('status', 'Lesson version submitted to the review queue.');
    }

    public function reviewVersion(Request $request, LessonVersion $version): RedirectResponse
    {
        $version = $this->findGlobalVersion($version->id);
        abort_unless($version->status === 'in_review', 409, 'This lesson version is not awaiting review.');

        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
            'comments' => ['nullable', 'required_if:status,rejected', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($version, $data, $request): void {
            $version->reviews()->create([
                'reviewer_id' => $request->user()->id,
                'status' => $data['status'],
                'comments' => $data['comments'] ?? null,
                'reviewed_at' => now(),
            ]);
            $version->update(['status' => $data['status']]);
        });

        return back()->with('status', 'Lesson version review recorded.');
    }

    public function publishVersion(Request $request, LessonVersion $version): RedirectResponse
    {
        $version = $this->findGlobalVersion($version->id);
        abort_unless($version->status === 'approved', 409, 'Only an approved lesson version can be published.');

        DB::transaction(function () use ($version, $request): void {
            $lesson = $version->lesson;
            $lesson->versions()
                ->where('id', '!=', $version->id)
                ->where('status', 'published')
                ->update(['status' => 'approved', 'published_at' => null]);

            ContentPublication::query()
                ->whereNull('institution_id')
                ->whereHas('lessonVersion', fn (Builder $query) => $query->where('lesson_id', $lesson->id))
                ->where('status', 'published')
                ->update(['status' => 'unpublished', 'unpublished_at' => now()]);

            ContentPublication::query()->updateOrCreate(
                ['lesson_version_id' => $version->id, 'institution_id' => null],
                [
                    'published_by' => $request->user()->id,
                    'status' => 'published',
                    'published_at' => now(),
                    'unpublished_at' => null,
                ],
            );
            $version->update(['status' => 'published', 'published_at' => now()]);
            $lesson->update(['status' => 'published']);
            $this->visibleResources()->where('lesson_id', $lesson->id)->update(['status' => 'published']);
            $lesson->links()->update(['status' => 'published']);
        });

        return back()->with('status', 'Approved lesson version published to the platform.');
    }

    public function unpublishVersion(LessonVersion $version): RedirectResponse
    {
        $version = $this->findGlobalVersion($version->id);
        abort_unless($version->status === 'published', 409, 'This lesson version is not published.');

        DB::transaction(function () use ($version): void {
            $version->publications()
                ->whereNull('institution_id')
                ->where('status', 'published')
                ->update(['status' => 'unpublished', 'unpublished_at' => now()]);
            $version->update(['status' => 'approved', 'published_at' => null]);

            $anotherPublishedVersionExists = $version->lesson->versions()
                ->where('status', 'published')
                ->exists();
            $version->lesson->update(['status' => $anotherPublishedVersionExists ? 'published' : 'draft']);

            if (! $anotherPublishedVersionExists) {
                $this->visibleResources()->where('lesson_id', $version->lesson->id)->update(['status' => 'private']);
                $version->lesson->links()->update(['status' => 'private']);
            }
        });

        return back()->with('status', 'Lesson version unpublished. Its review and version history were preserved.');
    }

    public function storeResource(Request $request, Lesson $lesson): RedirectResponse
    {
        $lesson = $this->findGlobalLesson($lesson->id);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'file' => ['required', 'file', 'mimes:pdf,docx,pptx,xlsx,jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $file = $request->file('file');
        $storedPath = $this->storeFile($file);

        try {
            DB::transaction(function () use ($lesson, $data, $file, $storedPath, $request): void {
                $asset = $this->createAsset($file, $storedPath, $request->user()->id);
                $lesson->resources()->create([
                    'content_asset_id' => $asset->id,
                    'created_by' => $request->user()->id,
                    'title' => $data['title'],
                    'description' => $data['description'] ?? null,
                    'position' => ((int) $lesson->resources()->max('position')) + 1,
                    'status' => 'private',
                ]);
            });
        } catch (Throwable $exception) {
            $this->cleanupStoredFile($storedPath);

            throw $exception;
        }

        return back()->with('status', 'Private learning resource uploaded.');
    }

    public function updateResource(Request $request, Resource $resource): RedirectResponse
    {
        $resource = $this->findWritableResource($resource->id);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'file' => ['nullable', 'file', 'mimes:pdf,docx,pptx,xlsx,jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $file = $request->file('file');
        if ($file instanceof UploadedFile) {
            $storedPath = $this->storeFile($file);

            try {
                DB::transaction(function () use ($resource, $data, $file, $storedPath, $request): void {
                    $this->replaceAssetFile($resource->contentAsset, $file, $storedPath, $request->user()->id);
                    $resource->update([
                        'title' => $data['title'],
                        'description' => $data['description'] ?? null,
                    ]);
                });
            } catch (Throwable $exception) {
                $this->cleanupStoredFile($storedPath);

                throw $exception;
            }
        } else {
            $resource->update([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
            ]);
        }

        return back()->with('status', 'Learning resource updated.');
    }

    public function destroyResource(Resource $resource): RedirectResponse
    {
        $resource = $this->findWritableResource($resource->id);
        $resource->delete();

        return back()->with('status', 'Learning resource removed. Its private asset and version history were retained.');
    }

    public function downloadResource(Resource $resource): StreamedResponse
    {
        $resource = $this->findVisibleResource($resource->id);
        $asset = $resource->contentAsset;
        abort_unless($asset->storage_disk === 'local', 404);
        abort_unless(Storage::disk('local')->exists($asset->storage_key), 404, 'The stored resource file is missing.');

        return Storage::disk('local')->download(
            $asset->storage_key,
            $asset->original_file_name ?: $asset->file_name,
            ['Content-Type' => $asset->mime_type, 'X-Content-Type-Options' => 'nosniff'],
        );
    }

    public function storeLessonLink(Request $request, Lesson $lesson): RedirectResponse
    {
        $lesson = $this->findGlobalLesson($lesson->id);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'url' => ['required', 'url', 'starts_with:https://', 'max:2048'],
        ]);

        $lesson->links()->create($data + [
            'created_by' => $request->user()->id,
            'position' => ((int) $lesson->links()->max('position')) + 1,
            'status' => 'private',
        ]);

        return back()->with('status', 'Private learning link added.');
    }

    public function updateLessonLink(Request $request, LessonLink $link): RedirectResponse
    {
        $link = $this->findGlobalLink($link->id);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'url' => ['required', 'url', 'starts_with:https://', 'max:2048'],
        ]);

        $link->update($data);

        return back()->with('status', 'Learning link updated.');
    }

    public function destroyLessonLink(LessonLink $link): RedirectResponse
    {
        $link = $this->findGlobalLink($link->id);
        $link->delete();

        return back()->with('status', 'Learning link removed.');
    }

    public function storeQuiz(Request $request, Lesson $lesson): RedirectResponse
    {
        $lesson = $this->findGlobalLesson($lesson->id);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['nullable', 'string', 'max:5000'],
            'passing_score_percent' => ['required', 'integer', 'between:0,100'],
            'time_limit_minutes' => ['nullable', 'integer', 'between:1,180'],
            'max_attempts' => ['nullable', 'integer', 'between:1,20'],
        ]);

        if ($lesson->quizzes()->exists()) {
            throw ValidationException::withMessages([
                'title' => 'This lesson already has a quiz. Edit the existing quiz instead.',
            ]);
        }

        $lesson->quizzes()->create([
            'created_by' => $request->user()->id,
            'title' => $data['title'],
            'instructions' => $data['instructions'] ?? null,
            'passing_score_percent' => $data['passing_score_percent'],
            'time_limit_seconds' => isset($data['time_limit_minutes']) ? $data['time_limit_minutes'] * 60 : null,
            'max_attempts' => $data['max_attempts'] ?? null,
            'status' => 'draft',
        ]);

        return back()->with('status', 'Draft quiz created. Add exactly five multiple-choice questions before activating it.');
    }

    public function updateQuiz(Request $request, LessonQuiz $quiz): RedirectResponse
    {
        $quiz = $this->findGlobalQuiz($quiz->id);
        $this->ensureQuizEditable($quiz);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['nullable', 'string', 'max:5000'],
            'passing_score_percent' => ['required', 'integer', 'between:0,100'],
            'time_limit_minutes' => ['nullable', 'integer', 'between:1,180'],
            'max_attempts' => ['nullable', 'integer', 'between:1,20'],
        ]);

        $quiz->update([
            'title' => $data['title'],
            'instructions' => $data['instructions'] ?? null,
            'passing_score_percent' => $data['passing_score_percent'],
            'time_limit_seconds' => isset($data['time_limit_minutes']) ? $data['time_limit_minutes'] * 60 : null,
            'max_attempts' => $data['max_attempts'] ?? null,
        ]);

        return back()->with('status', 'Quiz settings updated.');
    }

    public function updateQuizStatus(Request $request, LessonQuiz $quiz): RedirectResponse
    {
        $quiz = $this->findGlobalQuiz($quiz->id);
        $status = $request->validate([
            'status' => ['required', Rule::in(['draft', 'active'])],
        ])['status'];

        if ($status === 'active') {
            $this->ensureQuizIsPublishable($quiz);
        }

        $quiz->update(['status' => $status]);

        return back()->with('status', $status === 'active' ? 'Quiz activated.' : 'Quiz returned to draft. Learner attempts were preserved.');
    }

    public function storeQuestion(Request $request, LessonQuiz $quiz): RedirectResponse
    {
        $quiz = $this->findGlobalQuiz($quiz->id);
        $this->ensureQuizEditable($quiz);
        $data = $request->validate([
            'prompt' => ['required', 'string', 'max:10000'],
            'explanation' => ['nullable', 'string', 'max:10000'],
            'points' => ['required', 'integer', 'between:1,100'],
            'options' => ['required', 'array', 'min:2', 'max:6'],
            'options.*' => ['required', 'string', 'max:1000'],
            'correct_option' => ['required', 'integer', 'min:0'],
        ]);

        if ($quiz->questions()->count() >= 5) {
            throw ValidationException::withMessages([
                'prompt' => 'A quiz can contain no more than five questions.',
            ]);
        }

        if ($data['correct_option'] >= count($data['options'])) {
            throw ValidationException::withMessages([
                'correct_option' => 'Choose one of the listed answer options as correct.',
            ]);
        }

        DB::transaction(function () use ($quiz, $data, $request): void {
            $question = $quiz->questions()->create([
                'created_by' => $request->user()->id,
                'question_type' => 'single_choice',
                'prompt' => $data['prompt'],
                'explanation' => $data['explanation'] ?? null,
                'position' => ((int) $quiz->questions()->max('position')) + 1,
                'points' => $data['points'],
                'status' => 'active',
            ]);

            $question->options()->createMany(
                collect($data['options'])
                    ->values()
                    ->map(fn (string $body, int $position): array => [
                        'body' => $body,
                        'is_correct' => $position === (int) $data['correct_option'],
                        'position' => $position + 1,
                    ])
                    ->all(),
            );
        });

        return back()->with('status', 'Multiple-choice question added to the draft quiz.');
    }

    public function updateQuestion(Request $request, Question $question): RedirectResponse
    {
        $question = $this->findGlobalQuestion($question->id);
        $this->ensureQuizEditable($question->quiz);
        $data = $request->validate([
            'prompt' => ['required', 'string', 'max:10000'],
            'explanation' => ['nullable', 'string', 'max:10000'],
            'points' => ['required', 'integer', 'between:1,100'],
            'options' => ['required', 'array', 'min:2', 'max:6'],
            'options.*' => ['required', 'string', 'max:1000'],
            'correct_option' => ['required', 'integer', 'min:0'],
        ]);

        if ($data['correct_option'] >= count($data['options'])) {
            throw ValidationException::withMessages([
                'correct_option' => 'Choose one of the listed answer options as correct.',
            ]);
        }

        DB::transaction(function () use ($question, $data): void {
            $question->update([
                'prompt' => $data['prompt'],
                'explanation' => $data['explanation'] ?? null,
                'points' => $data['points'],
            ]);
            $question->options()->delete();
            $question->options()->createMany(
                collect($data['options'])
                    ->values()
                    ->map(fn (string $body, int $position): array => [
                        'body' => $body,
                        'is_correct' => $position === (int) $data['correct_option'],
                        'position' => $position + 1,
                    ])
                    ->all(),
            );
        });

        return back()->with('status', 'Question and answer options updated.');
    }

    public function moveQuestion(Request $request, Question $question): RedirectResponse
    {
        $question = $this->findGlobalQuestion($question->id);
        $this->ensureQuizEditable($question->quiz);
        $direction = $request->validate(['direction' => ['required', Rule::in(['up', 'down'])]])['direction'];

        DB::transaction(function () use ($question, $direction): void {
            $questions = Question::query()
                ->where('lesson_quiz_id', $question->lesson_quiz_id)
                ->orderBy('position')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();
            $currentIndex = $questions->search(fn (Question $item): bool => $item->is($question));
            if ($currentIndex === false) {
                return;
            }

            $targetIndex = $direction === 'up' ? $currentIndex - 1 : $currentIndex + 1;
            if (! $questions->has($targetIndex)) {
                return;
            }

            $current = $questions[$currentIndex];
            $target = $questions[$targetIndex];
            $currentPosition = $current->position;
            $current->update(['position' => 32767]);
            $target->update(['position' => $currentPosition]);
            $current->update(['position' => $target->position]);
        });

        return back()->with('status', 'Question order updated.');
    }

    public function destroyQuestion(Question $question): RedirectResponse
    {
        $question = $this->findGlobalQuestion($question->id);
        $this->ensureQuizEditable($question->quiz);

        DB::transaction(function () use ($question): void {
            $quiz = $question->quiz;
            $question->delete();
            $remaining = Question::query()
                ->where('lesson_quiz_id', $quiz->id)
                ->orderBy('position')
                ->get();
            $offset = $remaining->count() + 10;

            foreach ($remaining as $index => $item) {
                $item->update(['position' => $item->position + $offset]);
            }
            foreach ($remaining as $index => $item) {
                $item->update(['position' => $index + 1]);
            }
        });

        return back()->with('status', 'Question removed from the draft quiz.');
    }

    private function globalModules(): Builder
    {
        return CourseModule::query()
            ->whereHas('course', fn (Builder $query) => $query->whereNull('owner_institution_id'));
    }

    private function globalLessons(): Builder
    {
        return Lesson::query()
            ->whereHas('courseModule.course', fn (Builder $query) => $query->whereNull('owner_institution_id'));
    }

    private function visibleResources(): Builder
    {
        $now = now();

        return Resource::query()
            ->whereHas('lesson', fn (Builder $query) => $query->whereHas(
                'courseModule.course',
                fn (Builder $courseQuery) => $courseQuery->whereNull('owner_institution_id'),
            ))
            ->whereHas('contentAsset', function (Builder $query) use ($now): void {
                $query->where(function (Builder $assetQuery) use ($now): void {
                    $assetQuery->whereNull('owner_institution_id')
                        ->orWhereHas('licences', function (Builder $licenceQuery) use ($now): void {
                            $licenceQuery
                                ->whereColumn('content_licences.owner_institution_id', 'content_assets.owner_institution_id')
                                ->whereNull('licensee_institution_id')
                                ->where('licensee_scope', 'platform')
                                ->whereNull('revoked_at')
                                ->where(fn (Builder $query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
                                ->where(fn (Builder $query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', $now));
                        });
                });
            });
    }

    private function findGlobalModule(int $moduleId): CourseModule
    {
        return $this->globalModules()->findOrFail($moduleId);
    }

    private function findGlobalLesson(int $lessonId): Lesson
    {
        return $this->globalLessons()->findOrFail($lessonId);
    }

    private function findGlobalVersion(int $versionId): LessonVersion
    {
        return LessonVersion::query()
            ->whereKey($versionId)
            ->whereHas('lesson', fn (Builder $query) => $query->whereHas(
                'courseModule.course',
                fn (Builder $courseQuery) => $courseQuery->whereNull('owner_institution_id'),
            ))
            ->firstOrFail();
    }

    private function findGlobalQuiz(int $quizId): LessonQuiz
    {
        return LessonQuiz::query()
            ->whereKey($quizId)
            ->whereHas('lesson', fn (Builder $query) => $query->whereHas(
                'courseModule.course',
                fn (Builder $courseQuery) => $courseQuery->whereNull('owner_institution_id'),
            ))
            ->firstOrFail();
    }

    private function findGlobalQuestion(int $questionId): Question
    {
        return Question::query()
            ->whereKey($questionId)
            ->whereHas('quiz.lesson', fn (Builder $query) => $query->whereHas(
                'courseModule.course',
                fn (Builder $courseQuery) => $courseQuery->whereNull('owner_institution_id'),
            ))
            ->with('quiz')
            ->firstOrFail();
    }

    private function findGlobalLink(int $linkId): LessonLink
    {
        return LessonLink::query()
            ->whereKey($linkId)
            ->whereHas('lesson', fn (Builder $query) => $query->whereHas(
                'courseModule.course',
                fn (Builder $courseQuery) => $courseQuery->whereNull('owner_institution_id'),
            ))
            ->firstOrFail();
    }

    private function findWritableResource(int $resourceId): Resource
    {
        return Resource::query()
            ->whereKey($resourceId)
            ->whereHas('lesson', fn (Builder $query) => $query->whereHas(
                'courseModule.course',
                fn (Builder $courseQuery) => $courseQuery->whereNull('owner_institution_id'),
            ))
            ->whereHas('contentAsset', fn (Builder $query) => $query->whereNull('owner_institution_id'))
            ->with('contentAsset')
            ->firstOrFail();
    }

    private function findVisibleResource(int $resourceId): Resource
    {
        return $this->visibleResources()->with('contentAsset')->findOrFail($resourceId);
    }

    private function ensureQuizEditable(LessonQuiz $quiz): void
    {
        abort_unless($quiz->status === 'draft', 409, 'Only draft quizzes can be edited. Create a new lesson version before changing a quiz that learners may have used.');
        abort_if($quiz->attempts()->exists(), 409, 'This quiz has learner attempts and can no longer be changed.');
    }

    private function ensureQuizIsPublishable(LessonQuiz $quiz): void
    {
        $questions = $quiz->questions()->withCount([
            'options as correct_options_count' => fn (Builder $query) => $query->where('is_correct', true),
        ])->get();

        if ($questions->count() !== 5 || $questions->contains(fn (Question $question): bool => $question->correct_options_count !== 1)) {
            throw ValidationException::withMessages([
                'status' => 'An active quiz must contain exactly five multiple-choice questions, each with exactly one correct answer.',
            ]);
        }
    }

    private function storeFile(UploadedFile $file): string
    {
        $path = $file->store('manager/resources', 'local');
        abort_if($path === false, 500, 'The learning resource could not be stored.');

        return $path;
    }

    private function cleanupStoredFile(string $path): void
    {
        if (! Storage::disk('local')->delete($path)) {
            Log::error('A failed manager content write left an uploaded file behind.', ['storage_key' => $path]);
        }
    }

    private function createAsset(UploadedFile $file, string $storedPath, int $userId): ContentAsset
    {
        return ContentAsset::query()->create([
            'owner_institution_id' => null,
            'created_by' => $userId,
            'storage_disk' => 'local',
            'storage_key' => $storedPath,
            'file_name' => basename($storedPath),
            'original_file_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'byte_size' => $file->getSize(),
            'checksum_sha256' => hash_file('sha256', $file->getRealPath()) ?: null,
            'status' => 'private',
        ]);
    }

    private function replaceAssetFile(ContentAsset $asset, UploadedFile $file, string $storedPath, int $userId): void
    {
        $nextVersion = ((int) $asset->versions()->max('version')) + 1;
        if ($nextVersion === 1) {
            $asset->versions()->create([
                'created_by' => $asset->created_by,
                'version' => 1,
                'storage_key' => $asset->storage_key,
                'mime_type' => $asset->mime_type,
                'byte_size' => $asset->byte_size,
                'checksum_sha256' => $asset->checksum_sha256,
            ]);
            $nextVersion = 2;
        }

        $mimeType = $file->getMimeType() ?: 'application/octet-stream';
        $checksum = hash_file('sha256', $file->getRealPath()) ?: null;
        $asset->versions()->create([
            'created_by' => $userId,
            'version' => $nextVersion,
            'storage_key' => $storedPath,
            'mime_type' => $mimeType,
            'byte_size' => $file->getSize(),
            'checksum_sha256' => $checksum,
        ]);
        $asset->update([
            'created_by' => $userId,
            'storage_key' => $storedPath,
            'file_name' => basename($storedPath),
            'original_file_name' => $file->getClientOriginalName(),
            'mime_type' => $mimeType,
            'byte_size' => $file->getSize(),
            'checksum_sha256' => $checksum,
        ]);
    }
}
