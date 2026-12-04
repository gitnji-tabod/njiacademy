<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use App\Models\LearningProgress;
use App\Models\Lesson;
use App\Models\Level;
use App\Models\Order;
use App\Models\QuizAttempt;
use App\Models\Resource;
use App\Models\Specialty;
use App\Services\Learning\CourseAccessService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    public function __construct(private CourseAccessService $courseAccess) {}

    public function __invoke(Request $request, string $screen = 'dashboard'): View
    {
        $student = $request->user();

        abort_unless($student->isAccountActive(), 403);

        $activeEntitlements = $student->entitlements()
            ->where('status', 'active')
            ->whereNull('revoked_at')
            ->where(fn (Builder $query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()))
            ->with([
                'course.department',
                'package.items.course.department',
            ])
            ->get();

        $courses = $activeEntitlements
            ->flatMap(function ($entitlement): Collection {
                $courses = collect();

                if ($entitlement->course !== null) {
                    $courses->push($entitlement->course);
                }

                if ($entitlement->package !== null) {
                    $courses = $courses->merge(
                        $entitlement->package->items
                            ->where('item_type', 'course')
                            ->pluck('course')
                            ->filter(),
                    );
                }

                return $courses;
            })
            ->filter(fn (Course $course): bool => $this->isPublished($course))
            ->unique('id')
            ->sortBy('name')
            ->values();

        $courseIds = $courses->pluck('id')->map(fn ($id): int => (int) $id)->all();

        $courseCards = $this->courseCards($courses, $courseIds, $student->id);

        $learningProgress = LearningProgress::query()
            ->where('user_id', $student->id)
            ->whereHas('lesson.courseModule.course', fn (Builder $query) => $query->whereIn('courses.id', $courseIds))
            ->whereHas('lesson', fn (Builder $query) => $query
                ->where('lessons.status', 'published')
                ->whereHas('courseModule', fn (Builder $query) => $query->where('status', 'published')))
            ->with('lesson.courseModule.course')
            ->orderByDesc('last_accessed_at')
            ->get();

        $catalogueCourses = Course::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->with('department')
            ->with(['courseMappings.specialty', 'courseMappings.level'])
            ->withCount(['modules' => fn (Builder $query) => $query->where('status', 'published')])
            ->when($request->filled('search'), function (Builder $query) use ($request): void {
                $search = trim($request->string('search')->toString());

                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('department'), fn (Builder $query) => $query->where('department_id', $request->integer('department')))
            ->when($request->filled('specialty') || $request->filled('level'), function (Builder $query) use ($request): void {
                $query->whereHas('courseMappings', function (Builder $mapping) use ($request): void {
                    if ($request->filled('specialty')) {
                        $mapping->where('specialty_id', $request->integer('specialty'));
                    }

                    if ($request->filled('level')) {
                        $mapping->where('level_id', $request->integer('level'));
                    }
                });
            })
            ->orderBy('name')
            ->get();
        $catalogueLessonCounts = $this->publishedLessonCounts($catalogueCourses->modelKeys());

        $departments = Department::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        $specialties = Specialty::query()
            ->where('is_active', true)
            ->whereHas('courseMappings.course', fn (Builder $query) => $query
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now()))
            ->orderBy('name')
            ->get(['id', 'name']);

        $levels = Level::query()
            ->whereHas('courseMappings.course', fn (Builder $query) => $query
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now()))
            ->orderBy('sort_order')
            ->orderBy('code')
            ->get(['id', 'name', 'code']);

        $selectedCourse = null;
        $selectedCourseIsAccessible = false;

        if ($screen === 'course' && $request->filled('course')) {
            $selectedCourse = Course::query()
                ->where('slug', $request->string('course')->toString())
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->with('department')
                ->withCount(['modules' => fn (Builder $query) => $query->where('status', 'published')])
                ->firstOrFail();

            $selectedCourseIsAccessible = $this->courseAccess->canAccess($student, $selectedCourse);

            if ($selectedCourseIsAccessible) {
                $selectedCourse->load([
                    'modules' => fn ($query) => $query->where('status', 'published')->orderBy('position'),
                    'modules.lessons' => fn ($query) => $query->where('status', 'published'),
                ]);
            }
        }

        $selectedLesson = null;
        $previousLessonId = null;
        $nextLessonId = null;

        if ($screen === 'lesson' && $request->filled('lesson')) {
            $selectedLesson = Lesson::query()
                ->whereKey($request->integer('lesson'))
                ->where('status', 'published')
                ->with([
                    'courseModule.course',
                    'versions' => fn ($query) => $query
                        ->where('status', 'published')
                        ->whereNotNull('published_at')
                        ->where('published_at', '<=', now())
                        ->orderByDesc('version'),
                    'resources' => fn ($query) => $query->where('status', 'published')->with('contentAsset'),
                ])
                ->firstOrFail();

            abort_unless(
                $this->courseAccess->canAccess($student, $selectedLesson->courseModule->course),
                404,
            );

            $lessonIds = Lesson::query()
                ->join('course_modules', 'course_modules.id', '=', 'lessons.course_module_id')
                ->where('course_modules.course_id', $selectedLesson->courseModule->course_id)
                ->where('course_modules.status', 'published')
                ->where('lessons.status', 'published')
                ->orderBy('course_modules.position')
                ->orderBy('lessons.position')
                ->orderBy('lessons.id')
                ->pluck('lessons.id')
                ->map(fn ($id): int => (int) $id)
                ->values();

            $lessonPosition = $lessonIds->search($selectedLesson->id);

            if ($lessonPosition !== false) {
                $previousLessonId = $lessonIds->get($lessonPosition - 1);
                $nextLessonId = $lessonIds->get($lessonPosition + 1);
            }
        }

        $resources = Resource::query()
            ->where('status', 'published')
            ->whereHas('lesson.courseModule.course', fn (Builder $query) => $query->whereIn('courses.id', $courseIds))
            ->with(['lesson.courseModule.course', 'contentAsset'])
            ->orderBy('title')
            ->get();

        $quizAttempts = QuizAttempt::query()
            ->where('user_id', $student->id)
            ->with('quiz.lesson.courseModule.course')
            ->orderByDesc('submitted_at')
            ->get();

        $orders = Order::query()
            ->where('user_id', $student->id)
            ->with(['items.product', 'items.package', 'payments'])
            ->orderByDesc('created_at')
            ->get();

        $weeklyActivity = collect(range(0, 6))->map(function (int $offset) use ($learningProgress): array {
            $day = now()->startOfWeek()->addDays($offset);

            return [
                'label' => $day->format('D'),
                'count' => $learningProgress->filter(
                    fn (LearningProgress $progress): bool => $progress->completed_at?->isSameDay($day) ?? false,
                )->count(),
            ];
        });

        return view('pages.student.portal', [
            'screen' => $screen,
            'student' => $student,
            'courses' => $courses,
            'courseCards' => $courseCards,
            'catalogueCourses' => $catalogueCourses,
            'departments' => $departments,
            'specialties' => $specialties,
            'levels' => $levels,
            'learningProgress' => $learningProgress,
            'weeklyActivity' => $weeklyActivity,
            'resources' => $resources,
            'quizAttempts' => $quizAttempts,
            'orders' => $orders,
            'selectedCourse' => $selectedCourse,
            'selectedCourseIsAccessible' => $selectedCourseIsAccessible,
            'selectedLesson' => $selectedLesson,
            'previousLessonId' => $previousLessonId,
            'nextLessonId' => $nextLessonId,
            'catalogueLessonCounts' => $catalogueLessonCounts,
            'completedLessons' => $learningProgress->where('status', 'completed')->count(),
            'averageProgress' => $courseCards->sum(fn (array $card): int => $card['progress_percent'] * $card['total_lessons']) > 0
                ? (int) round(
                    $courseCards->sum(fn (array $card): int => $card['progress_percent'] * $card['total_lessons'])
                    / max(1, $courseCards->sum('total_lessons')),
                )
                : 0,
            'passedQuizzes' => $quizAttempts->where('passed', true)->count(),
            'activeAttempts' => $quizAttempts->where('status', 'in_progress')->count(),
        ]);
    }

    /**
     * @param  Collection<int, Course>  $courses
     * @param  array<int, int>  $courseIds
     * @return Collection<int, array{course: Course, total_lessons: int, completed_lessons: int, progress_percent: int}>
     */
    private function courseCards(Collection $courses, array $courseIds, int $studentId): Collection
    {
        $lessonCounts = Lesson::query()
            ->selectRaw('course_modules.course_id, count(lessons.id) as total')
            ->join('course_modules', 'course_modules.id', '=', 'lessons.course_module_id')
            ->whereIn('course_modules.course_id', $courseIds)
            ->where('course_modules.status', 'published')
            ->where('lessons.status', 'published')
            ->groupBy('course_modules.course_id')
            ->pluck('total', 'course_modules.course_id');

        $progressByCourse = LearningProgress::query()
            ->where('user_id', $studentId)
            ->whereHas('lesson.courseModule.course', fn (Builder $query) => $query->whereIn('courses.id', $courseIds))
            ->whereHas('lesson', fn (Builder $query) => $query
                ->where('lessons.status', 'published')
                ->whereHas('courseModule', fn (Builder $query) => $query->where('status', 'published')))
            ->with('lesson.courseModule')
            ->get()
            ->groupBy(fn (LearningProgress $progress): int => $progress->lesson->courseModule->course_id);

        return $courses->map(function (Course $course) use ($lessonCounts, $progressByCourse): array {
            $totalLessons = (int) ($lessonCounts[$course->id] ?? 0);
            $progress = $progressByCourse->get($course->id, collect());

            return [
                'course' => $course,
                'total_lessons' => $totalLessons,
                'completed_lessons' => $progress->where('status', 'completed')->count(),
                'progress_percent' => $totalLessons > 0
                    ? (int) round($progress->sum('progress_percent') / $totalLessons)
                    : 0,
            ];
        });
    }

    private function isPublished(Course $course): bool
    {
        return $course->status === 'published'
            && $course->published_at !== null
            && $course->published_at->isPast();
    }

    /**
     * @param  array<int, int>  $courseIds
     * @return Collection<int, int>
     */
    private function publishedLessonCounts(array $courseIds): Collection
    {
        if ($courseIds === []) {
            return collect();
        }

        return Lesson::query()
            ->selectRaw('course_modules.course_id, count(lessons.id) as total')
            ->join('course_modules', 'course_modules.id', '=', 'lessons.course_module_id')
            ->whereIn('course_modules.course_id', $courseIds)
            ->where('course_modules.status', 'published')
            ->where('lessons.status', 'published')
            ->groupBy('course_modules.course_id')
            ->pluck('total', 'course_modules.course_id');
    }
}
