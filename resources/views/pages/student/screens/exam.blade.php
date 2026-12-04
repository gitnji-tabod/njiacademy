<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('student.screen', ['screen' => 'exams']) }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-blue-700"><i data-lucide="arrow-left" class="h-4 w-4"></i>Exam centre</a>
    <span class="text-[10px] font-semibold text-slate-500">Preview only · no official record</span>
</div>
@php($assessmentMode = 'exam')
@include('pages.student.partials.assessment-preview')
