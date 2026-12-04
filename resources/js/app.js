//
document.addEventListener('DOMContentLoaded', () => {
    window.lucide?.createIcons();

    const scrollBehavior = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
    const setHidden = (element, hidden) => {
        element.hidden = hidden;
        element.classList.toggle('hidden', hidden);
        element.style.display = hidden ? 'none' : '';
    };

    const sidebar = document.querySelector('#student-sidebar, #manager-sidebar, #super-admin-sidebar');
    const overlay = document.querySelector('#student-sidebar-overlay, #manager-sidebar-overlay, #super-admin-sidebar-overlay');
    const sidebarToggles = [...document.querySelectorAll('[data-sidebar-toggle]')];

    if (sidebar && overlay && sidebarToggles.length > 0) {
        const setSidebarOpen = (isOpen) => {
            const isDesktop = window.matchMedia('(min-width: 1024px)').matches;
            const shouldShowSidebar = isOpen || isDesktop;

            sidebar.classList.toggle('-translate-x-full', !shouldShowSidebar);
            sidebar.setAttribute('aria-hidden', String(!shouldShowSidebar));
            sidebar.inert = !shouldShowSidebar;
            setHidden(overlay, !isOpen || isDesktop);
            sidebarToggles.forEach((toggle) => toggle.setAttribute('aria-expanded', String(isOpen)));
        };

        setSidebarOpen(false);

        sidebarToggles.forEach((toggle) => {
            toggle.addEventListener('click', () => {
                const isOpen = sidebarToggles[0].getAttribute('aria-expanded') === 'true';
                setSidebarOpen(!isOpen);
            });
        });

        overlay.addEventListener('click', () => setSidebarOpen(false));
        window.matchMedia('(min-width: 1024px)').addEventListener('change', () => setSidebarOpen(false));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setSidebarOpen(false);
        });
    }

    const searchCourses = document.querySelector('[data-course-search]');

    if (searchCourses) {
        const cards = [...document.querySelectorAll('[data-course-card]')];
        const emptyMessage = document.querySelector('[data-course-empty-filter]');

        searchCourses.addEventListener('input', () => {
            const query = searchCourses.value.trim().toLocaleLowerCase();
            let visibleCount = 0;

            cards.forEach((card) => {
                const matches = card.dataset.courseName.includes(query);
                setHidden(card, !matches);
                visibleCount += Number(matches);
            });

            if (emptyMessage) setHidden(emptyMessage, visibleCount > 0);
        });
    }

    const searchResources = document.querySelector('[data-resource-search]');

    if (searchResources) {
        const cards = [...document.querySelectorAll('[data-resource-card]')];
        const emptyMessage = document.querySelector('[data-resource-empty-filter]');

        searchResources.addEventListener('input', () => {
            const query = searchResources.value.trim().toLocaleLowerCase();
            let visibleCount = 0;

            cards.forEach((card) => {
                const matches = card.dataset.resourceName.includes(query);
                setHidden(card, !matches);
                visibleCount += Number(matches);
            });

            if (emptyMessage) setHidden(emptyMessage, visibleCount > 0);
        });
    }

    document.querySelectorAll('[data-preview-assessment]').forEach((assessment) => {
        const questionNodes = [...assessment.querySelectorAll('[data-preview-question]')];
        const previousButton = assessment.querySelector('[data-assessment-previous]');
        const nextButton = assessment.querySelector('[data-assessment-next]');
        const submitButton = assessment.querySelector('[data-assessment-submit]');
        const status = assessment.querySelector('[data-assessment-status]');
        const progress = assessment.querySelector('[data-question-progress]');
        const progressBar = assessment.querySelector('[data-question-progress-bar]');
        const result = assessment.querySelector('[data-assessment-result]');
        const retryButton = assessment.querySelector('[data-assessment-retry]');
        const examDialog = assessment.querySelector('[data-exam-confirm]');
        const examTimer = assessment.querySelector('[data-exam-timer]');
        const questionJumpButtons = [...assessment.querySelectorAll('[data-question-jump]')];
        let visibleQuestions = questionNodes.map((_, index) => index);
        let currentPosition = 0;
        let timerInterval;

        const selectedOption = (question) => question.querySelector('[data-answer-option]:checked');

        const updateQuestion = () => {
            questionNodes.forEach((question) => {
                setHidden(question, true);
                question.disabled = true;
            });

            const questionIndex = visibleQuestions[currentPosition];
            const activeQuestion = questionNodes[questionIndex];

            setHidden(activeQuestion, false);
            activeQuestion.disabled = false;
            previousButton.disabled = currentPosition === 0;
            setHidden(nextButton, currentPosition === visibleQuestions.length - 1);
            setHidden(submitButton, currentPosition !== visibleQuestions.length - 1);
            progress?.setAttribute('aria-valuenow', String(currentPosition + 1));
            questionJumpButtons.forEach((button) => {
                const questionIndex = Number(button.dataset.questionJump);
                const isCurrent = questionIndex === visibleQuestions[currentPosition];
                const isAnswered = Boolean(selectedOption(questionNodes[questionIndex]));

                button.classList.toggle('border-blue-600', isCurrent);
                button.classList.toggle('bg-blue-50', isAnswered);
                button.classList.toggle('text-blue-800', isAnswered || isCurrent);
                button.setAttribute('aria-current', isCurrent ? 'step' : 'false');
            });

            if (progressBar) {
                progressBar.style.width = `${((currentPosition + 1) / visibleQuestions.length) * 100}%`;
            }

            status.textContent = `Question ${currentPosition + 1} of ${visibleQuestions.length}`;
        };

        const finishAssessment = () => {
            const unanswered = visibleQuestions.filter((index) => !selectedOption(questionNodes[index]));

            if (assessment.dataset.assessmentMode === 'quiz' && unanswered.length > 0) {
                status.textContent = 'Answer every question before submitting this practice quiz.';
                questionNodes[unanswered[0]].scrollIntoView({ behavior: scrollBehavior, block: 'center' });
                currentPosition = visibleQuestions.indexOf(unanswered[0]);
                updateQuestion();
                return;
            }

            const missedQuestions = visibleQuestions.filter((index) => {
                const answer = selectedOption(questionNodes[index]);
                return answer && Number(answer.value) !== Number(questionNodes[index].dataset.correctOption);
            });
            const correctCount = visibleQuestions.length - missedQuestions.length - unanswered.length;
            const scorePercent = Math.round((correctCount / visibleQuestions.length) * 100);
            const resultHeading = result.querySelector('[data-result-heading]');
            const resultScore = result.querySelector('[data-result-score]');
            const allCorrect = missedQuestions.length === 0 && unanswered.length === 0;

            resultHeading.textContent = allCorrect ? 'Great work — all answers are correct.' : 'Review the questions you missed.';
            resultScore.textContent = `${correctCount} of ${visibleQuestions.length} correct · ${scorePercent}%`;
            result.hidden = false;
            setHidden(retryButton, missedQuestions.length === 0);
            questionNodes.forEach((question, index) => {
                const isInCurrentRound = visibleQuestions.includes(index);

                setHidden(question, !isInCurrentRound);
                question.disabled = true;

                if (!isInCurrentRound) return;

                const answer = selectedOption(question);
                const isCorrect = answer && Number(answer.value) === Number(question.dataset.correctOption);
                const correctAnswer = question.querySelector(`[data-answer-option][value="${question.dataset.correctOption}"]`)?.nextElementSibling?.textContent.trim();
                const feedback = question.querySelector('[data-question-feedback]');
                const answerResult = question.querySelector('[data-feedback-result]');

                setHidden(feedback, false);
                answerResult.textContent = isCorrect
                    ? 'Correct.'
                    : `Review: the correct answer is ${correctAnswer}.`;
            });
            setHidden(previousButton, true);
            setHidden(nextButton, true);
            setHidden(submitButton, true);
            status.textContent = 'This preview result is not saved to your account.';
            result.scrollIntoView({ behavior: scrollBehavior, block: 'nearest' });

            if (timerInterval) window.clearInterval(timerInterval);
        };

        previousButton?.addEventListener('click', () => {
            currentPosition = Math.max(0, currentPosition - 1);
            updateQuestion();
        });

        nextButton?.addEventListener('click', () => {
            currentPosition = Math.min(visibleQuestions.length - 1, currentPosition + 1);
            updateQuestion();
        });

        assessment.querySelectorAll('[data-check-answer]').forEach((button) => {
            button.addEventListener('click', () => {
                const question = button.closest('[data-preview-question]');
                const answer = selectedOption(question);
                const feedback = question.querySelector('[data-question-feedback]');
                const answerResult = question.querySelector('[data-feedback-result]');

                if (!answer) {
                    status.textContent = 'Choose an answer before checking it.';
                    return;
                }

                const isCorrect = Number(answer.value) === Number(question.dataset.correctOption);
                setHidden(feedback, false);
                feedback.classList.remove('border-emerald-200', 'bg-emerald-50', 'text-emerald-900', 'border-amber-200', 'bg-amber-50', 'text-amber-900');
                feedback.classList.add(...(isCorrect
                    ? ['border-emerald-200', 'bg-emerald-50', 'text-emerald-900']
                    : ['border-amber-200', 'bg-amber-50', 'text-amber-900']));
                answerResult.textContent = isCorrect ? 'Correct.' : 'Not quite.';
            });
        });

        submitButton?.addEventListener('click', () => {
            if (assessment.dataset.assessmentMode === 'exam' && examDialog) {
                examDialog.showModal();
                return;
            }

            finishAssessment();
        });

        assessment.querySelector('[data-exam-cancel]')?.addEventListener('click', () => examDialog?.close());
        assessment.querySelector('[data-exam-confirm-submit]')?.addEventListener('click', () => {
            examDialog?.close();
            finishAssessment();
        });

        questionJumpButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const targetPosition = visibleQuestions.indexOf(Number(button.dataset.questionJump));

                if (targetPosition >= 0) {
                    currentPosition = targetPosition;
                    updateQuestion();
                }
            });
        });

        retryButton?.addEventListener('click', () => {
            visibleQuestions = questionNodes
                .map((question, index) => ({ question, index }))
                .filter(({ question }) => {
                    const answer = selectedOption(question);
                    return !answer || Number(answer.value) !== Number(question.dataset.correctOption);
                })
                .map(({ index }) => index);

            visibleQuestions.forEach((index) => {
                const question = questionNodes[index];
                question.querySelectorAll('[data-answer-option]').forEach((option) => {
                    option.checked = false;
                });
                const feedback = question.querySelector('[data-question-feedback]');

                if (feedback) setHidden(feedback, true);
            });

            if (visibleQuestions.length === 0) return;

            currentPosition = 0;
            result.hidden = true;
            setHidden(previousButton, false);
            setHidden(nextButton, false);
            setHidden(submitButton, false);
            updateQuestion();
        });

        if (questionNodes.length > 0) updateQuestion();

        if (examTimer) {
            let secondsRemaining = Number(examTimer.dataset.seconds);
            timerInterval = window.setInterval(() => {
                secondsRemaining -= 1;
                const minutes = Math.floor(secondsRemaining / 60);
                const seconds = secondsRemaining % 60;
                examTimer.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

                if (secondsRemaining <= 0) {
                    window.clearInterval(timerInterval);
                    finishAssessment();
                }
            }, 1000);
        }
    });
});
