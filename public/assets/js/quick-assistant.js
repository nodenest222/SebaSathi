(() => {
    const assistant = document.querySelector('[data-quick-assistant]');
    if (!assistant) return;

    const answer = assistant.querySelector('[data-assistant-answer]');
    const action = assistant.querySelector('[data-assistant-action]');
    const requestUrl = assistant.dataset.requestUrl || '';
    const dashboardUrl = assistant.dataset.dashboardUrl || '../auth/login.php';
    const replies = {
        account: {
            text: 'Choose Account & Login Support, then select the closest sign-in or account recovery issue. Never include your password or one-time code.',
            department: 'account_login',
            supportArea: 'login_access',
            label: 'Choose Account & Login Support'
        },
        progress: {
            text: 'Manage your course progress by resetting one completed lesson at a time. Other lesson completions stay saved. If progress looks wrong, ask Learning Progress & Course Support to review a specific lesson.',
            url: assistant.dataset.courseUrl || '../public/digital-safety.php#free-course',
            label: 'Manage course progress'
        },
        technical: {
            text: 'Choose Website & Technical Support for broken pages, uploads, slow loading, or browser problems.',
            department: 'website_technical',
            supportArea: 'site_error',
            label: 'Choose Website & Technical Support'
        },
        email: {
            text: 'Do not click links, open attachments, reply, or share a password or code. Verify the message through the organization’s official website or phone number. If you interacted with it, secure the affected account from a trusted device and report the message.',
            url: assistant.dataset.contactUrl || 'contact.php',
            label: 'Report this message'
        },
        website: {
            text: 'For a broken page, failed upload, slow loading, or browser issue, choose Website & Technical Support and describe the affected page and device. Do not include passwords or private keys.',
            department: 'website_technical',
            supportArea: 'site_error',
            label: 'Choose Website & Technical Support'
        },
        status: {
            text: 'Sign in and open your dashboard to see each request, its current status, and the latest team update.',
            url: dashboardUrl,
            label: 'Sign in to view my dashboard'
        },
        password: {
            text: 'Use Forgot Password to request a one-time reset link. SebaSathi will show the same confirmation whether or not the email matches an account.',
            url: '../auth/forgot-password.php',
            label: 'Open Forgot Password'
        }
    };

    assistant.querySelectorAll('[data-intent]').forEach((button) => {
        button.addEventListener('click', () => {
            const reply = replies[button.dataset.intent];
            if (!reply) return;
            assistant.querySelectorAll('[data-intent]').forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
            answer.textContent = reply.text;
            action.textContent = `${reply.label} →`;

            if (reply.department) {
                const departmentRadio = document.querySelector(`input[name="department"][value="${reply.department}"]`);
                const supportAreaSelect = document.querySelector('#support-area');
                if (departmentRadio) {
                    departmentRadio.checked = true;
                    departmentRadio.dispatchEvent(new Event('change', { bubbles: true }));
                    if (supportAreaSelect && reply.supportArea) supportAreaSelect.value = reply.supportArea;
                    action.href = '#request-form';
                } else {
                    const params = new URLSearchParams({ department: reply.department });
                    if (reply.supportArea) params.set('support_area', reply.supportArea);
                    action.href = `${requestUrl}?${params.toString()}`;
                }
            } else {
                action.href = reply.url || dashboardUrl;
            }
            action.hidden = false;
        });
    });
})();
