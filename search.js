(() => {
    const input = document.querySelector('.mp-header .mp-fibo .dgwt-wcas-search-input');
    if (!input) return;

    let autocomplete;
    let panel;
    const formatTotal = new Intl.NumberFormat('es-CO');

    function positionPanel() {
        if (!panel) return;
        const form = input.form.getBoundingClientRect();
        const viewport = document.documentElement.clientWidth;
        const inset = 12;
        const width = Math.min(Math.max(form.width, 420), viewport - inset * 2);
        const left = Math.max(inset, Math.min(form.right - width, viewport - inset - width));
        panel.style.setProperty('--mp-search-width', width + 'px');
        panel.style.setProperty('--mp-search-shift', left - form.left + 'px');
    }

    function styleResults(event) {
        if (event.detail?.element !== input) return;
        autocomplete = event.detail;
        panel = autocomplete.getSuggestionsContainer()[0];
        if (!panel) return;

        panel.classList.add('mp-search-results');
        positionPanel();

        const more = panel.querySelector('.dgwt-wcas-st-more');
        const total = Number(more?.querySelector('.dgwt-wcas-st-more-total')?.textContent.replace(/\D/g, ''));
        if (more && total > 0) {
            more.textContent = total === 1 ? 'Ver el resultado' : 'Ver los ' + formatTotal.format(total) + ' resultados';
        }
    }

    for (const event of ['fibosearch/show-suggestions', 'fibosearch/no-results', 'fibosearch/show-pre-suggestions']) {
        document.addEventListener(event, styleResults);
    }
    window.addEventListener('resize', positionPanel);

    input.addEventListener('keydown', event => {
        if (event.key !== 'Escape' || !autocomplete?.visible) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        autocomplete.hide();
    }, true);
})();
