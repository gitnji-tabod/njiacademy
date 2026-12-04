<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Department;
use App\Models\Lesson;
use App\Models\LessonVersion;
use App\Models\ProductPackage;
use App\Models\Specialty;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagerDashboardController extends Controller
{
    public function profile(Request $request): View
    {
        return view('pages.manager.profile', ['manager' => $request->user()]);
    }

    public function __invoke(Request $request): View
    {
        $globalCourses = Course::query()->whereNull('owner_institution_id');

        $statistics = [
            'departments' => Department::query()->count(),
            'specialties' => Specialty::query()->count(),
            'courses' => (clone $globalCourses)->count(),
            'modules' => CourseModule::query()
                ->whereHas('course', fn ($query) => $query->whereNull('owner_institution_id'))
                ->count(),
            'lessons' => Lesson::query()
                ->whereHas('courseModule.course', fn ($query) => $query->whereNull('owner_institution_id'))
                ->count(),
            'published_lessons' => Lesson::query()
                ->where('status', 'published')
                ->whereHas('courseModule.course', fn ($query) => $query->whereNull('owner_institution_id'))
                ->count(),
            'draft_lessons' => Lesson::query()
                ->where('status', 'draft')
                ->whereHas('courseModule.course', fn ($query) => $query->whereNull('owner_institution_id'))
                ->count(),
            'active_packages' => ProductPackage::query()
                ->where('status', 'active')
                ->whereHas('product', fn ($query) => $query->where('key', 'hnd_exam_prep'))
                ->count(),
            'pending_reviews' => LessonVersion::query()
                ->where('status', 'in_review')
                ->whereHas('lesson.courseModule.course', fn ($query) => $query->whereNull('owner_institution_id'))
                ->count(),
        ];

        $recentCourses = (clone $globalCourses)
            ->with('department')
            ->latest('updated_at')
            ->limit(5)
            ->get();

        $recentLessons = Lesson::query()
            ->whereHas('courseModule.course', fn ($query) => $query->whereNull('owner_institution_id'))
            ->with('courseModule.course')
            ->latest('updated_at')
            ->limit(5)
            ->get();

        $packages = ProductPackage::query()
            ->withCount('items')
            ->with([
                'specialty',
                'level',
                'prices' => fn ($query) => $query
                    ->where('currency', 'XAF')
                    ->where('is_active', true)
                    ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
                    ->where(fn ($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now())),
            ])
            ->whereHas('product', fn ($query) => $query->where('key', 'hnd_exam_prep'))
            ->latest('updated_at')
            ->limit(5)
            ->get();

        return view('pages.manager.dashboard', [
            'statistics' => $statistics,
            'recentCourses' => $recentCourses,
            'recentLessons' => $recentLessons,
            'packages' => $packages,
            'manager' => $request->user(),
        ]);
    }
}
