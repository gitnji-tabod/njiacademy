<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Level;
use App\Models\Product;
use App\Models\ProductPackage;
use App\Models\Specialty;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ManagerProductController extends Controller
{
    private const PACKAGE_TYPES = ['exam_prep', 'course_bundle', 'mock_exam', 'revision'];

    public function index(): View
    {
        $product = Product::query()->where('key', 'hnd_exam_prep')->firstOrFail();

        return view('pages.manager.products.index', [
            'packages' => $this->examPrepPackages()
                ->with([
                    'specialty.programme.department',
                    'level',
                    'items.course',
                    'prices' => fn (Relation $query) => $query->where('currency', 'XAF')->orderBy('billing_interval'),
                ])
                ->withCount('items')
                ->latest('updated_at')
                ->paginate(12)
                ->withQueryString(),
            'courses' => $this->platformHndCourses()
                ->where('status', '!=', 'archived')
                ->orderBy('name')
                ->get(['id', 'name', 'code', 'status']),
            'specialties' => Specialty::query()
                ->where('is_active', true)
                ->whereHas('programme', fn (Builder $query) => $query->where('qualification', 'HND')->where('is_active', true))
                ->with('programme')
                ->orderBy('name')
                ->get(),
            'levels' => Level::query()->orderBy('sort_order')->get(),
            'product' => $product,
        ]);
    }

    public function storePackage(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'key' => ['required', 'string', 'max:96', 'alpha_dash:ascii', 'unique:product_packages,key'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'package_type' => ['required', Rule::in(self::PACKAGE_TYPES)],
            'specialty_id' => ['nullable', 'integer', Rule::exists('specialties', 'id')->where('is_active', true)],
            'level_id' => ['nullable', 'integer', Rule::exists('levels', 'id')],
            'course_ids' => ['required', 'array', 'min:1', 'max:50'],
            'course_ids.*' => ['required', 'integer', 'distinct', Rule::exists('courses', 'id')],
        ]);
        $this->validateSpecialtyAndLevel($data);
        $courses = $this->validatePlatformCourses($data['course_ids']);

        DB::transaction(function () use ($data, $courses): void {
            $product = Product::query()->where('key', 'hnd_exam_prep')->firstOrFail();
            $package = $product->packages()->create([
                'key' => $data['key'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'package_type' => $data['package_type'],
                'specialty_id' => $data['specialty_id'] ?? null,
                'level_id' => $data['level_id'] ?? null,
                'status' => 'draft',
            ]);

            $package->items()->createMany(
                $courses->values()->map(fn (Course $course, int $position): array => [
                    'course_id' => $course->id,
                    'item_type' => 'course_access',
                    'quantity' => 1,
                    'position' => $position + 1,
                ])->all(),
            );
        });

        return back()->with('status', 'HND exam-preparation package created as a draft. Add XAF pricing before activation.');
    }

    public function updatePackage(Request $request, ProductPackage $package): RedirectResponse
    {
        $package = $this->findExamPrepPackage($package->id);
        $data = $request->validate([
            'key' => ['required', 'string', 'max:96', 'alpha_dash:ascii', Rule::unique('product_packages', 'key')->ignore($package)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'package_type' => ['required', Rule::in(self::PACKAGE_TYPES)],
            'specialty_id' => ['nullable', 'integer', Rule::exists('specialties', 'id')->where('is_active', true)],
            'level_id' => ['nullable', 'integer', Rule::exists('levels', 'id')],
            'course_ids' => ['required', 'array', 'min:1', 'max:50'],
            'course_ids.*' => ['required', 'integer', 'distinct', Rule::exists('courses', 'id')],
        ]);
        $this->validateSpecialtyAndLevel($data);
        $courses = $this->validatePlatformCourses($data['course_ids']);

        DB::transaction(function () use ($package, $data, $courses): void {
            $package->update([
                'key' => $data['key'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'package_type' => $data['package_type'],
                'specialty_id' => $data['specialty_id'] ?? null,
                'level_id' => $data['level_id'] ?? null,
            ]);
            $package->items()->delete();
            $package->items()->createMany(
                $courses->values()->map(fn (Course $course, int $position): array => [
                    'course_id' => $course->id,
                    'item_type' => 'course_access',
                    'quantity' => 1,
                    'position' => $position + 1,
                ])->all(),
            );
        });

        return back()->with('status', 'HND exam-preparation package and course inclusions updated.');
    }

    public function updatePackageStatus(Request $request, ProductPackage $package): RedirectResponse
    {
        $package = $this->findExamPrepPackage($package->id);
        $status = $request->validate([
            'status' => ['required', Rule::in(['draft', 'active', 'archived'])],
        ])['status'];

        if ($status === 'active') {
            $hasCourse = $package->items()->whereNotNull('course_id')->exists();
            $courseIds = $package->items()->whereNotNull('course_id')->pluck('course_id');
            $hasPublishedCoursesOnly = $courseIds->isNotEmpty()
                && $this->platformHndCourses()->where('status', 'published')->whereIn('id', $courseIds)->count() === $courseIds->count();
            $hasActivePrice = $package->prices()
                ->where('currency', 'XAF')
                ->where('is_active', true)
                ->where(fn (Builder $query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
                ->where(fn (Builder $query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()))
                ->exists();

            if (! $hasCourse || ! $hasPublishedCoursesOnly || ! $hasActivePrice) {
                throw ValidationException::withMessages([
                    'status' => 'To activate a package, include at least one published platform course and configure an active XAF price.',
                ]);
            }
        }

        $package->update(['status' => $status]);

        return back()->with('status', 'HND exam-preparation package status updated.');
    }

    public function updatePrice(Request $request, ProductPackage $package): RedirectResponse
    {
        $package = $this->findExamPrepPackage($package->id);
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:1', 'max:9999999999'],
            'billing_interval' => ['required', Rule::in(['one_time', 'monthly', 'yearly'])],
        ]);

        $package->prices()->updateOrCreate(
            [
                'currency' => 'XAF',
                'billing_interval' => $data['billing_interval'],
            ],
            [
                'amount' => $data['amount'],
                'starts_at' => now(),
                'ends_at' => null,
                'is_active' => true,
            ],
        );

        return back()->with('status', 'XAF package price saved.');
    }

    private function examPrepPackages(): Builder
    {
        return ProductPackage::query()
            ->whereHas('product', fn (Builder $query) => $query->where('key', 'hnd_exam_prep'))
            ->whereDoesntHave('items', fn (Builder $query) => $query
                ->whereNull('course_id')
                ->orWhere('item_type', '!=', 'course_access')
                ->orWhereHas('course', fn (Builder $courseQuery) => $courseQuery->whereNotNull('owner_institution_id')));
    }

    private function findExamPrepPackage(int $packageId): ProductPackage
    {
        return $this->examPrepPackages()->findOrFail($packageId);
    }

    private function validatePlatformCourses(array $courseIds): Collection
    {
        $requestedIds = collect($courseIds)->map(fn (int|string $id): int => (int) $id);
        $courses = $this->platformHndCourses()
            ->whereNull('owner_institution_id')
            ->whereIn('id', $requestedIds)
            ->orderBy('name')
            ->get();

        if ($courses->count() !== $requestedIds->count()) {
            throw ValidationException::withMessages([
                'course_ids' => 'Only platform-owned courses can be added to HND exam-preparation packages.',
            ]);
        }

        return $courses;
    }

    private function platformHndCourses(): Builder
    {
        return Course::query()
            ->whereNull('owner_institution_id')
            ->whereHas('courseMappings.programme', fn (Builder $query) => $query->where('qualification', 'HND'));
    }

    private function validateSpecialtyAndLevel(array $data): void
    {
        if (isset($data['specialty_id']) && ! Specialty::query()
            ->whereKey($data['specialty_id'])
            ->where('is_active', true)
            ->whereHas('programme', fn (Builder $query) => $query->where('qualification', 'HND')->where('is_active', true))
            ->exists()) {
            throw ValidationException::withMessages([
                'specialty_id' => 'Select an active HND specialty.',
            ]);
        }

        if (isset($data['level_id']) && ! Level::query()->whereKey($data['level_id'])->whereIn('code', [1, 2])->exists()) {
            throw ValidationException::withMessages([
                'level_id' => 'Select HND Level 100 or HND Level 200.',
            ]);
        }
    }
}
