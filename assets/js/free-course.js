(() => {
    'use strict';

    const course = document.querySelector('[data-free-course]');
    if (!course) return;

    const storageKey = 'sebasathi-cyber-protection-course-v1';
    const lessons = Array.from(course.querySelectorAll('[data-course-lesson]'));
    const progress = course.querySelector('[data-course-progress]');
    const progressLabel = course.querySelector('[data-course-progress-label]');
    const resetButton = course.querySelector('[data-course-reset]');
    let completed = new Set();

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
            button.textContent = isComplete ? 'Mark as not complete' : 'Mark lesson complete';
        });

        const count = completed.size;
        progress.value = count;
        progressLabel.textContent = count === lessons.length
            ? 'All 4 lessons complete — great work!'
            : `${count} of ${lessons.length} lessons complete`;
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
            if (completed.has(id)) completed.delete(id);
            else completed.add(id);
            save();
        });
    });

    resetButton.addEventListener('click', () => {
        completed.clear();
        save();
    });

    render();
})();
