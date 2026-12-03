(() => {
    'use strict';

    const course = document.querySelector('[data-free-course]');
    if (!course) return;

    const storageKey = 'sebasathi-cyber-protection-course-v1';
    const lessons = Array.from(course.querySelectorAll('[data-course-lesson]'));
    const progress = course.querySelector('[data-course-progress]');
    const progressLabel = course.querySelector('[data-course-progress-label]');
    const manageButton = course.querySelector('[data-course-manage]');
    const manageStatus = course.querySelector('[data-course-manage-status]');
    let completed = new Set();
    let managing = false;

    try {
        const stored = JSON.parse(window.localStorage.getItem(storageKey) || '[]');
        if (Array.isArray(stored)) completed = new Set(stored.filter((id) => lessons.some((lesson) => lesson.dataset.courseLesson === id)));
    } catch {
        // The course remains usable if browser storage is unavailable.
    }

    const render = () => {
        lessons.forEach((lesson) => {
            const isComplete = completed.has(lesson.dataset.courseLesson);
            lesson.classList.toggle('is-complete', isComplete);
            const button = lesson.querySelector('[data-lesson-toggle]');
            button.setAttribute('aria-pressed', String(isComplete));
            button.textContent = isComplete ? (managing ? 'Reset this lesson' : 'Completed') : 'Mark lesson complete';
            button.disabled = isComplete && !managing;
        });

        const count = completed.size;
        progress.value = count;
        progressLabel.textContent = count === lessons.length
            ? 'All 4 lessons complete — great work!'
            : `${count} of ${lessons.length} lessons complete`;
        manageButton.setAttribute('aria-pressed', String(managing));
        manageButton.textContent = managing ? 'Done managing' : 'Manage progress';
        manageStatus.textContent = managing
            ? 'Choose a completed lesson to reset it. Your other completed lessons will stay saved.'
            : 'Your completed lessons stay saved. Manage progress to reset one lesson at a time.';
    };

    const save = () => {
        try {
            window.localStorage.setItem(storageKey, JSON.stringify(Array.from(completed)));
        } catch {
            // Completion still updates for the current page view.
        }
        render();
    };

    lessons.forEach((lesson) => {
        lesson.querySelector('[data-lesson-toggle]').addEventListener('click', () => {
            const id = lesson.dataset.courseLesson;
            if (completed.has(id)) {
                if (!managing) return;
                completed.delete(id);
            } else {
                completed.add(id);
            }
            save();
        });
    });

    manageButton.addEventListener('click', () => {
        managing = !managing;
        render();
    });

    render();
})();