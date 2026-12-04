<div class="mb-5">
    <a href="{{ route('student.screen', ['screen' => 'learning']) }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-blue-700"><i data-lucide="arrow-left" class="h-4 w-4"></i>Back to my learning</a>
</div>
@php($assessmentMode = 'quiz')
@include('pages.student.partials.assessment-preview')
