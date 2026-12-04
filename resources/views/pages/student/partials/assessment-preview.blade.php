@php
    $previewQuestions = [
        [
            'prompt' => 'Which description best defines an algorithm?',
            'options' => ['A step-by-step procedure for solving a problem', 'A computer component that stores files', 'A programming language keyword', 'A type of network cable'],
            'correct' => 0,
            'explanation' => 'An algorithm is a finite, ordered set of steps used to solve a problem or complete a task.',
        ],
        [
            'prompt' => 'What is the primary purpose of a database primary key?',
            'options' => ['To encrypt every database column', 'To create a backup automatically', 'To uniquely identify each record', 'To sort all records alphabetically'],
            'correct' => 2,
            'explanation' => 'A primary key uniquely identifies each row in a table and helps establish reliable relationships.',
        ],
        [
            'prompt' => 'Which activity is most useful before writing a program?',
            'options' => ['Clarify the problem and plan the solution', 'Choose colours for the user interface', 'Delete the test data', 'Install every available package'],
            'correct' => 0,
            'explanation' => 'Understanding the problem and planning a solution reduces avoidable errors during implementation.',
        ],
        [
            'prompt' => 'What does testing help a developer discover?',
            'options' => ['The computer’s manufacturing date', 'The user’s internet password', 'A guaranteed increase in network speed', 'Whether the program behaves as expected'],
            'correct' => 3,
            'explanation' => 'Testing checks program behaviour against expected outcomes and helps expose defects.',
        ],
        [
            'prompt' => 'Which is a good way to prepare for an examination?',
            'options' => ['Wait until the night before to begin', 'Review topics regularly and practise recalling key ideas', 'Study only headings without checking understanding', 'Skip questions that feel unfamiliar'],
            'correct' => 1,
            'explanation' => 'Consistent review and active recall help reveal knowledge gaps before an examination.',
        ],
    ];
@endphp

<section data-preview-assessment data-assessment-mode="{{ $assessmentMode }}" class="mx-auto max-w-4xl">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.12em] text-amber-800">
            <i data-lucide="flask-conical" class="h-4 w-4"></i>Interactive preview · not a real assessment
        </div>
        @if ($assessmentMode === 'exam')
            <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700" aria-live="polite">
                <i data-lucide="timer" class="h-4 w-4 text-blue-700"></i><span data-exam-timer data-seconds="300">05:00</span>
            </div>
        @endif
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-blue-700">{{ $assessmentMode === 'quiz' ? 'Lesson practice' : 'Timed practice' }}</p>
                <h1 class="mt-2 text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">{{ $assessmentMode === 'quiz' ? 'Quick knowledge check' : 'HND preparation mock examination' }}</h1>
                <p class="mt-2 max-w-xl text-xs leading-5 text-slate-500">Sample questions demonstrate the interface only. Answers and results are not sent to or saved by NJI Academy.</p>
            </div>
            <span class="shrink-0 rounded-lg bg-slate-100 px-3 py-2 text-[10px] font-bold text-slate-600">5 sample questions</span>
        </div>

        <div class="mt-7 h-1.5 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-label="Preview question progress" aria-valuenow="1" aria-valuemin="1" aria-valuemax="5" data-question-progress>
            <div class="h-full w-1/5 rounded-full bg-blue-600 transition-all" data-question-progress-bar></div>
        </div>

        @if ($assessmentMode === 'exam')
            <nav aria-label="Question navigation" class="mt-5 flex flex-wrap gap-2">
                @foreach ($previewQuestions as $index => $question)
                    <button type="button" data-question-jump="{{ $index }}" aria-label="Go to question {{ $index + 1 }}" class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-[11px] font-bold text-slate-500 transition hover:border-blue-300 hover:text-blue-700">{{ $index + 1 }}</button>
                @endforeach
            </nav>
        @endif

        <div class="mt-7 space-y-6">
            @foreach ($previewQuestions as $index => $question)
                <fieldset data-preview-question data-correct-option="{{ $question['correct'] }}" class="{{ $index === 0 ? '' : 'hidden' }}" @if ($index !== 0) disabled @endif>
                    <legend class="text-base font-bold leading-7 text-slate-900 sm:text-lg">
                        <span class="mb-2 block text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Question {{ $index + 1 }} of {{ count($previewQuestions) }}</span>
                        {{ $question['prompt'] }}
                    </legend>
                    <div class="mt-5 grid gap-2.5">
                        @foreach ($question['options'] as $optionIndex => $option)
                            <label class="group flex min-h-12 cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-3.5 text-xs leading-5 text-slate-700 transition hover:border-blue-300 hover:bg-blue-50/50 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 has-[:focus-visible]:outline has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-offset-2 has-[:focus-visible]:outline-blue-600">
                                <input type="radio" name="preview-question-{{ $index }}" value="{{ $optionIndex }}" class="mt-0.5 h-4 w-4 shrink-0 accent-blue-700" data-answer-option>
                                <span>{{ $option }}</span>
                            </label>
                        @endforeach
                    </div>
                    <button type="button" data-check-answer class="mt-4 inline-flex min-h-9 items-center gap-2 rounded-lg border border-blue-200 px-3 text-[11px] font-bold text-blue-800 transition hover:bg-blue-50">
                        Check answer<i data-lucide="check" class="h-3.5 w-3.5"></i>
                    </button>
                    <p class="mt-4 hidden rounded-xl border px-4 py-3 text-xs leading-5" data-question-feedback>
                        <span data-feedback-result class="font-bold"></span>
                        <span class="mt-1 block" data-feedback-explanation>{{ $question['explanation'] }}</span>
                    </p>
                </fieldset>
            @endforeach
        </div>

        <div class="mt-7 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-5">
            <button type="button" data-assessment-previous class="inline-flex min-h-10 items-center gap-2 rounded-xl px-3 text-xs font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-slate-800 disabled:cursor-not-allowed disabled:opacity-40" disabled>
                <i data-lucide="arrow-left" class="h-4 w-4"></i>Previous
            </button>
            <div class="flex flex-wrap gap-2">
                <button type="button" data-assessment-next class="inline-flex min-h-10 items-center gap-2 rounded-xl bg-blue-700 px-4 text-xs font-bold text-white transition hover:bg-blue-800">
                    Next question<i data-lucide="arrow-right" class="h-4 w-4"></i>
                </button>
                <button type="button" data-assessment-submit class="hidden min-h-10 items-center gap-2 rounded-xl bg-emerald-700 px-4 text-xs font-bold text-white transition hover:bg-emerald-800">
                    Submit preview<i data-lucide="check" class="h-4 w-4"></i>
                </button>
            </div>
        </div>
        <p data-assessment-status role="status" class="mt-3 min-h-5 text-xs text-slate-500"></p>

        <section data-assessment-result hidden class="mt-6 rounded-2xl border border-blue-100 bg-blue-50 p-5" aria-live="polite">
            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-blue-700">Preview result · not saved</p>
            <h2 class="mt-2 text-lg font-bold text-slate-900" data-result-heading></h2>
            <p class="mt-1 text-sm text-slate-600" data-result-score></p>
            <p class="mt-2 text-xs leading-5 text-slate-500">This local sample has no effect on your account, course access, or official assessment record.</p>
            <button type="button" data-assessment-retry class="mt-4 inline-flex min-h-10 items-center gap-2 rounded-xl border border-blue-200 bg-white px-4 text-xs font-bold text-blue-800 transition hover:bg-blue-100">
                Retry missed questions<i data-lucide="rotate-ccw" class="h-4 w-4"></i>
            </button>
        </section>
    </div>

    @if ($assessmentMode === 'exam')
        <dialog data-exam-confirm class="w-[min(28rem,calc(100%-2rem))] rounded-2xl border border-slate-200 p-0 shadow-2xl">
            <div class="p-6">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700"><i data-lucide="triangle-alert" class="h-5 w-5"></i></span>
                <h2 class="mt-4 text-base font-bold text-slate-900">Submit this preview?</h2>
                <p class="mt-2 text-xs leading-5 text-slate-500">You can review your selected answers first. Submitting only calculates a result in this browser; nothing will be saved.</p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" data-exam-cancel class="min-h-10 rounded-xl border border-slate-200 px-4 text-xs font-bold text-slate-600 hover:bg-slate-50">Keep reviewing</button>
                    <button type="button" data-exam-confirm-submit class="min-h-10 rounded-xl bg-blue-700 px-4 text-xs font-bold text-white hover:bg-blue-800">Submit preview</button>
                </div>
            </div>
        </dialog>
    @endif
</section>
