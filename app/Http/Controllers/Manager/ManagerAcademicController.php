<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Department;
use App\Models\Level;
use App\Models\Programme;
use App\Models\ProgrammeCourse;
use App\Models\Semester;
use App\Models\Specialty;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ManagerAcademicController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        return view('pages.manager.academics.index', [
            'departments' => Department::query()
                ->withCount('programmes')
                ->orderBy('name')
                ->paginate(10, ['*'], 'department_page')
                ->withQueryString(),
            'programmes' => Programme::query()
                ->with('department')
                ->withCount('specialties')
                ->orderBy('name')
                ->paginate(10, ['*'], 'programme_page')
                ->withQueryString(),
            'specialties' => Specialty::query()
                ->with('programme.department')
                ->orderBy('name')
                ->paginate(10, ['*'], 'specialty_page')
                ->withQueryString(),
            'levels' => Level::query()->orderBy('sort_order')->get(),
            'academicYears' => AcademicYear::query()
                ->with('semesters')
                ->withCount('semesters')
                ->orderByDesc('starts_on')
                ->paginate(10, ['*'], 'year_page')
                ->withQueryString(),
            'semesters' => Semester::query()
                ->with('academicYear')
                ->orderByDesc('starts_on')
                ->paginate(10, ['*'], 'semester_page')
                ->withQueryString(),
            'courses' => $this->globalCourses()
                ->when($search !== '', fn (Builder $query) => $query->where(
                    fn (Builder $query) => $query
                        ->where('name', 'like', '%'.$search.'%')
                        ->orWhere('code', 'like', '%'.$search.'%'),
                ))
                ->with([
                    'department',
                    'courseMappings.programme',
                    'courseMappings.specialty',
                    'courseMappings.level',
                    'courseMappings.academicYear',
                    'courseMappings.semester',
                ])
                ->withCount(['modules', 'courseMappings'])
                ->latest('updated_at')
                ->paginate(10, ['*'], 'course_page')
                ->withQueryString(),
            'modules' => CourseModule::query()
                ->whereHas('course', fn (Builder $query) => $query->whereNull('owner_institution_id'))
                ->with('course')
                ->withCount('lessons')
                ->orderBy('course_id')
                ->orderBy('position')
                ->paginate(10, ['*'], 'module_page')
                ->withQueryString(),
            'departmentsForSelect' => Department::query()->where('is_active', true)->orderBy('name')->get(),
            'programmesForSelect' => Programme::query()->where('is_active', true)->with('department')->orderBy('name')->get(),
            'specialtiesForSelect' => Specialty::query()->where('is_active', true)->with('programme')->orderBy('name')->get(),
            'levelsForSelect' => Level::query()->orderBy('sort_order')->get(),
            'academicYearsForSelect' => AcademicYear::query()->orderByDesc('starts_on')->get(),
            'semestersForSelect' => Semester::query()->with('academicYear')->orderBy('number')->get(),
            'search' => $search,
        ]);
    }

    public function storeDepartment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:64', 'alpha_dash:ascii', 'unique:departments,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        Department::query()->create($data + ['is_active' => true]);

        return back()->with('status', 'Department created.');
    }

    public function updateDepartment(Request $request, Department $department): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:64', 'alpha_dash:ascii', Rule::unique('departments', 'code')->ignore($department)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['required', 'boolean'],
        ]);

        $department->update($data);

        return back()->with('status', 'Department updated.');
    }

    public function storeProgramme(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'department_id' => ['required', 'integer', Rule::exists('departments', 'id')->where('is_active', true)],
            'code' => ['required', 'string', 'max:64', 'alpha_dash:ascii', 'unique:programmes,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        Programme::query()->create($data + [
            'slug' => Str::slug($data['name']).'-'.Str::lower($data['code']),
            'qualification' => 'HND',
            'is_active' => true,
        ]);

        return back()->with('status', 'HND programme created.');
    }

    public function updateProgramme(Request $request, Programme $programme): RedirectResponse
    {
        $data = $request->validate([
            'department_id' => ['required', 'integer', Rule::exists('departments', 'id')->where('is_active', true)],
            'code' => ['required', 'string', 'max:64', 'alpha_dash:ascii', Rule::unique('programmes', 'code')->ignore($programme)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['required', 'boolean'],
        ]);

        $mappedCourseHasDifferentDepartment = $programme->courseMappings()
            ->whereHas('course', fn (Builder $query) => $query
                ->whereNotNull('department_id')
                ->where('department_id', '!=', $data['department_id']))
            ->exists();
        if ($mappedCourseHasDifferentDepartment) {
            throw ValidationException::withMessages([
                'department_id' => 'The programme department cannot be changed while mapped courses belong to another department.',
            ]);
        }

        $programme->update($data + [
            'slug' => Str::slug($data['name']).'-'.Str::lower($data['code']),
            'qualification' => 'HND',
        ]);

        return back()->with('status', 'HND programme updated.');
    }

    public function storeSpecialty(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'programme_id' => [
                'required',
                'integer',
                Rule::exists('programmes', 'id')->where('is_active', true)->where('qualification', 'HND'),
            ],
            'code' => ['required', 'string', 'max:64', 'alpha_dash:ascii', 'unique:specialties,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        Specialty::query()->create($data + [
            'slug' => Str::slug($data['name']).'-'.Str::lower($data['code']),
            'is_active' => true,
        ]);

        return back()->with('status', 'Specialty created.');
    }

    public function updateSpecialty(Request $request, Specialty $specialty): RedirectResponse
    {
        $data = $request->validate([
            'programme_id' => [
                'required',
                'integer',
                Rule::exists('programmes', 'id')->where('is_active', true)->where('qualification', 'HND'),
            ],
            'code' => ['required', 'string', 'max:64', 'alpha_dash:ascii', Rule::unique('specialties', 'code')->ignore($specialty)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($specialty->programme_id !== (int) $data['programme_id'] && $specialty->courseMappings()->exists()) {
            throw ValidationException::withMessages([
                'programme_id' => 'A specialty with existing curriculum mappings cannot be moved to another programme.',
            ]);
        }

        $specialty->update($data + ['slug' => Str::slug($data['name']).'-'.Str::lower($data['code'])]);

        return back()->with('status', 'Specialty updated.');
    }

    public function updateLevel(Request $request, Level $level): RedirectResponse
    {
        abort_unless(in_array((int) $level->code, [1, 2], true), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'between:1,2'],
        ]);

        $level->update($data);

        return back()->with('status', 'HND level updated.');
    }

    public function storeAcademicYear(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:24', 'unique:academic_years,code'],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after:starts_on'],
            'status' => ['required', Rule::in(['planned', 'active', 'completed'])],
        ]);

        AcademicYear::query()->create($data);

        return back()->with('status', 'Academic year created.');
    }

    public function updateAcademicYear(Request $request, AcademicYear $academicYear): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:24', Rule::unique('academic_years', 'code')->ignore($academicYear)],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after:starts_on'],
            'status' => ['required', Rule::in(['planned', 'active', 'completed'])],
        ]);

        $datesExcludeSemesters = $academicYear->semesters()
            ->where(fn (Builder $query) => $query
                ->whereDate('starts_on', '<', $data['starts_on'])
                ->orWhereDate('ends_on', '>', $data['ends_on']))
            ->exists();
        if ($datesExcludeSemesters) {
            throw ValidationException::withMessages([
                'starts_on' => 'The academic year dates must continue to contain every existing semester.',
            ]);
        }

        $academicYear->update($data);

        return back()->with('status', 'Academic year updated.');
    }

    public function storeSemester(Request $request, AcademicYear $academicYear): RedirectResponse
    {
        $data = $request->validate([
            'number' => ['required', 'integer', 'between:1,2', Rule::unique('semesters', 'number')->where('academic_year_id', $academicYear->id)],
            'name' => ['required', 'string', 'max:255'],
            'starts_on' => ['required', 'date', 'after_or_equal:'.$academicYear->starts_on->toDateString()],
            'ends_on' => ['required', 'date', 'after:starts_on', 'before_or_equal:'.$academicYear->ends_on->toDateString()],
            'status' => ['required', Rule::in(['planned', 'active', 'completed'])],
        ]);

        $academicYear->semesters()->create($data);

        return back()->with('status', 'Semester created.');
    }

    public function updateSemester(Request $request, Semester $semester): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'starts_on' => ['required', 'date', 'after_or_equal:'.$semester->academicYear->starts_on->toDateString()],
            'ends_on' => ['required', 'date', 'after:starts_on', 'before_or_equal:'.$semester->academicYear->ends_on->toDateString()],
            'status' => ['required', Rule::in(['planned', 'active', 'completed'])],
        ]);

        $semester->update($data);

        return back()->with('status', 'Semester updated.');
    }

    public function storeCourse(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'department_id' => ['nullable', 'integer', Rule::exists('departments', 'id')->where('is_active', true)],
            'code' => ['required', 'string', 'max:64', 'alpha_dash:ascii', 'unique:courses,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'learning_objectives' => ['nullable', 'string', 'max:10000'],
            'credit_value' => ['nullable', 'integer', 'between:0,100'],
        ]);

        $slug = Str::slug($data['name']);
        $course = Course::query()->create($data + [
            'slug' => $slug.'-'.Str::lower($data['code']),
            'created_by' => $request->user()->id,
            'status' => 'draft',
        ]);

        return redirect()->route('manager.academics.index', ['search' => $course->code])
            ->with('status', 'Course created as a draft.');
    }

    public function updateCourse(Request $request, Course $course): RedirectResponse
    {
        $course = $this->findGlobalCourse($course->id);
        $data = $request->validate([
            'department_id' => ['nullable', 'integer', Rule::exists('departments', 'id')->where('is_active', true)],
            'code' => ['required', 'string', 'max:64', 'alpha_dash:ascii', Rule::unique('courses', 'code')->ignore($course)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'learning_objectives' => ['nullable', 'string', 'max:10000'],
            'credit_value' => ['nullable', 'integer', 'between:0,100'],
        ]);

        $course->update($data + ['slug' => Str::slug($data['name']).'-'.Str::lower($data['code'])]);

        return back()->with('status', 'Course updated.');
    }

    public function storeCourseMapping(Request $request, Course $course): RedirectResponse
    {
        $course = $this->findGlobalCourse($course->id);
        $data = $request->validate([
            'programme_id' => ['required', 'integer', Rule::exists('programmes', 'id')->where('is_active', true)->where('qualification', 'HND')],
            'specialty_id' => ['required', 'integer', Rule::exists('specialties', 'id')->where('is_active', true)],
            'level_id' => ['required', 'integer', Rule::exists('levels', 'id')],
            'academic_year_id' => ['required', 'integer', Rule::exists('academic_years', 'id')],
            'semester_id' => ['required', 'integer', Rule::exists('semesters', 'id')],
        ]);

        $specialtyMatches = Specialty::query()
            ->whereKey($data['specialty_id'])
            ->where('programme_id', $data['programme_id'])
            ->exists();
        $semesterMatches = Semester::query()
            ->whereKey($data['semester_id'])
            ->where('academic_year_id', $data['academic_year_id'])
            ->exists();
        $programmeMatchesDepartment = $course->department_id === null
            || Programme::query()
                ->whereKey($data['programme_id'])
                ->where('department_id', $course->department_id)
                ->exists();

        if (! $specialtyMatches || ! $semesterMatches || ! $programmeMatchesDepartment) {
            throw ValidationException::withMessages([
                'specialty_id' => 'Choose a specialty, programme and semester that match the selected course and academic year.',
            ]);
        }

        ProgrammeCourse::query()->firstOrCreate(
            $data + ['course_id' => $course->id],
            ['created_by' => $request->user()->id],
        );

        return back()->with('status', 'Course added to the selected HND curriculum path.');
    }

    public function archiveCourse(Course $course): RedirectResponse
    {
        $course = $this->findGlobalCourse($course->id);
        $course->update(['status' => 'archived']);

        return back()->with('status', 'Course archived. Existing curriculum and package history was preserved.');
    }

    public function publishCourse(Course $course): RedirectResponse
    {
        $course = $this->findGlobalCourse($course->id);
        Gate::authorize('content.publish');
        $course->update(['status' => 'published', 'published_at' => now()]);

        return back()->with('status', 'Course published.');
    }

    public function storeModule(Request $request, Course $course): RedirectResponse
    {
        $course = $this->findGlobalCourse($course->id);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:64', 'alpha_dash:ascii', Rule::unique('course_modules', 'code')->where('course_id', $course->id)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'position' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $course->modules()->create($data + ['status' => 'draft']);

        return back()->with('status', 'Course module created.');
    }

    public function updateModule(Request $request, CourseModule $module): RedirectResponse
    {
        $module = $this->findGlobalModule($module->id);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:64', 'alpha_dash:ascii', Rule::unique('course_modules', 'code')->where('course_id', $module->course_id)->ignore($module)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'position' => ['required', 'integer', 'min:1', 'max:999'],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
        ]);

        $module->update($data);

        return back()->with('status', 'Course module updated.');
    }

    public function moveModule(Request $request, CourseModule $module): RedirectResponse
    {
        $module = $this->findGlobalModule($module->id);
        $direction = $request->validate(['direction' => ['required', Rule::in(['up', 'down'])]])['direction'];

        DB::transaction(function () use ($module, $direction): void {
            $modules = CourseModule::query()
                ->where('course_id', $module->course_id)
                ->orderBy('position')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();
            $currentIndex = $modules->search(fn (CourseModule $item): bool => $item->is($module));
            $targetIndex = $direction === 'up' ? $currentIndex - 1 : $currentIndex + 1;

            if ($currentIndex === false || ! $modules->has($targetIndex)) {
                return;
            }

            $current = $modules[$currentIndex];
            $target = $modules[$targetIndex];
            $currentPosition = $current->position;
            $current->update(['position' => $target->position]);
            $target->update(['position' => $currentPosition]);
        });

        return back()->with('status', 'Module order updated.');
    }

    private function globalCourses(): Builder
    {
        return Course::query()->whereNull('owner_institution_id');
    }

    private function findGlobalCourse(int $courseId): Course
    {
        return $this->globalCourses()->findOrFail($courseId);
    }

    private function findGlobalModule(int $moduleId): CourseModule
    {
        return CourseModule::query()
            ->whereKey($moduleId)
            ->whereHas('course', fn (Builder $query) => $query->whereNull('owner_institution_id'))
            ->firstOrFail();
    }
}
