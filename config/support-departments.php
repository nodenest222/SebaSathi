<?php
declare(strict_types=1);

return [
    'account_login' => [
        'name' => 'Account & Login Support',
        'summary' => 'Recover account access and resolve sign-in, password, and verification problems.',
        'areas' => [
            'login_access' => ['curriculum_topic' => null, 'service' => 'Cannot log in or access account', 'description' => 'Report sign-in errors, an account that will not open, or a login block. Never include your password or one-time code.'],
            'forgot_password' => ['curriculum_topic' => null, 'service' => 'Forgot password or reset link', 'description' => 'Get help requesting a password reset or if the reset email or link does not arrive.'],
            'account_verification' => ['curriculum_topic' => null, 'service' => 'Email verification or account details', 'description' => 'Report a missing verification email or a problem updating your account details.'],
        ],
    ],
    'learning_progress' => [
        'name' => 'Learning Progress & Course Support',
        'summary' => 'Resolve course access, lesson completion, progress, and reset questions.',
        'areas' => [
            'missing_progress' => ['curriculum_topic' => null, 'service' => 'Course progress is missing or incorrect', 'description' => 'Report completed lessons or progress that are not showing correctly.'],
            'reset_progress' => ['curriculum_topic' => null, 'service' => 'Reset course progress', 'description' => 'Ask for help resetting a course or lesson progress. Tell us which course or section; reset requests may clear completed lessons.'],
            'course_access' => ['curriculum_topic' => null, 'service' => 'Cannot open a course or lesson', 'description' => 'Report a course or lesson that is locked, unavailable, or not loading.'],
        ],
    ],
    'website_technical' => [
        'name' => 'Website & Technical Support',
        'summary' => 'Troubleshoot website errors, broken features, uploads, and slow pages.',
        'areas' => [
            'site_error' => ['curriculum_topic' => null, 'service' => 'Website page or feature is not working', 'description' => 'Report an error message, a button that does not work, or information that displays incorrectly.'],
            'upload_problem' => ['curriculum_topic' => null, 'service' => 'File, image, or form submission problem', 'description' => 'Report a failed upload or a form that will not submit. Do not attach passwords, identity documents, or private keys.'],
            'slow_or_compatibility' => ['curriculum_topic' => null, 'service' => 'Website is slow or does not work in my browser', 'description' => 'Describe slow loading or a compatibility problem on your device or browser.'],
        ],
    ],
];