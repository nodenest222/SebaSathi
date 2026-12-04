(() => {
    const toggle = document.querySelector('[data-language-toggle]');
    if (!toggle) return;
    const selector = toggle.dataset.languageScope || '[data-advanced-content]';
    const scope = document.querySelector(selector);
    if (!scope) return;

    let language = 'en';
    const translate = (nextLanguage) => {
        scope.querySelectorAll('[data-en][data-bn]').forEach((element) => {
            element.textContent = element.dataset[nextLanguage];
        });
        language = nextLanguage;
        document.documentElement.lang = language;
        toggle.textContent = language === 'bn' ? 'Show in English' : 'বাংলায় দেখুন';
        toggle.setAttribute('aria-pressed', String(language === 'bn'));
    };

    toggle.addEventListener('click', () => translate(language === 'en' ? 'bn' : 'en'));
})();
