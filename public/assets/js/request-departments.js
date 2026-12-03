(() => {
    const form = document.querySelector('#request-form');
    if (!form) return;

    const departmentInputs = [...form.querySelectorAll('input[name="department"]')];
    const supportAreaSelect = form.querySelector('#support-area');
    if (!departmentInputs.length || !supportAreaSelect) return;

    const supportAreaGroups = [...supportAreaSelect.querySelectorAll('optgroup[data-department]')];
    const supportAreaOptions = [...supportAreaSelect.querySelectorAll('option[data-department]')];

    const updateSupportAreas = () => {
        const selectedDepartment = departmentInputs.find((input) => input.checked)?.value;
        if (!selectedDepartment) return;

        supportAreaGroups.forEach((group) => {
            group.hidden = group.dataset.department !== selectedDepartment;
        });
        supportAreaOptions.forEach((option) => {
            option.hidden = option.dataset.department !== selectedDepartment;
        });

        const current = supportAreaOptions.find((option) => option.value === supportAreaSelect.value);
        if (!current || current.dataset.department !== selectedDepartment) {
            const firstAvailable = supportAreaOptions.find((option) => option.dataset.department === selectedDepartment);
            if (firstAvailable) supportAreaSelect.value = firstAvailable.value;
        }
    };

    departmentInputs.forEach((input) => input.addEventListener('change', updateSupportAreas));
    updateSupportAreas();
})();
