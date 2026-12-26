document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('[data-nav-toggle]');
    const drawer = document.querySelector('[data-nav-drawer]');

    if (!toggle || !drawer) {
        return;
    }

    const iconOpen = toggle.querySelector('[data-icon-open]');
    const iconClose = toggle.querySelector('[data-icon-close]');

    const setOpen = (isOpen) => {
        toggle.setAttribute('aria-expanded', String(isOpen));
        drawer.classList.toggle('hidden', !isOpen);
        iconOpen?.classList.toggle('hidden', isOpen);
        iconClose?.classList.toggle('hidden', !isOpen);
    };

    toggle.addEventListener('click', () => {
        const isCurrentlyOpen = toggle.getAttribute('aria-expanded') === 'true';
        setOpen(!isCurrentlyOpen);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            toggle.focus();
        }
    });

    drawer.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });
});
