(() => {
    const assistant = document.querySelector('[data-quick-assistant]');
    if (!assistant) return;

    const answer = assistant.querySelector('[data-assistant-answer]');
    const action = assistant.querySelector('[data-assistant-action]');
    const requestUrl = assistant.dataset.requestUrl || '';
    const dashboardUrl = assistant.dataset.dashboardUrl || '../auth/login.php';
    const replies = {
        account: {
            text: 'Choose Cybersecurity & Incident Support, then select Session Handling. Never include your password or login code.',
            department: 'cybersecurity',
            label: 'Choose Cybersecurity & Incident Support'
        },
        email: {
            text: 'Choose Cybersecurity & Incident Support, then select Email Working Procedure to report a suspicious message.',
            department: 'cybersecurity',
            label: 'Choose Cybersecurity & Incident Support'
        },
        website: {
            text: 'Choose Domain & Network Support for DNS or connection questions, or Firewall & Web Application Support for a website application issue.',
            department: 'domain_network',
            label: 'Choose Domain & Network Support'
        },
        status: {
            text: 'Sign in and open your dashboard to see request status and administrator review updates.',
            department: null,
            label: 'Sign in to view my dashboard'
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
                if (departmentRadio) {
                    departmentRadio.checked = true;
                    departmentRadio.dispatchEvent(new Event('change', { bubbles: true }));
                    action.href = '#request-form';
                } else {
                    action.href = `${requestUrl}?department=${encodeURIComponent(reply.department)}`;
                }
            } else {
                action.href = dashboardUrl;
            }
            action.hidden = false;
        });
    });
})();
