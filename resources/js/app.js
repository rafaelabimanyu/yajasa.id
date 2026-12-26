document.addEventListener('DOMContentLoaded', () => {
    // Drawer navigasi mobile aksesibel
    const toggle = document.querySelector('[data-nav-toggle]');
    const drawer = document.querySelector('[data-nav-drawer]');

    if (toggle && drawer) {
        const iconOpen = toggle.querySelector('[data-icon-open]');
        const iconClose = toggle.querySelector('[data-icon-close]');

        const setOpen = (isOpen) => {
            toggle.setAttribute('aria-expanded', String(isOpen));
            drawer.classList.toggle('hidden', !isOpen);
            iconOpen?.classList.toggle('hidden', isOpen);
            iconClose?.classList.toggle('hidden', !isOpen);
        };

        toggle.addEventListener('click', () => {
            setOpen(toggle.getAttribute('aria-expanded') !== 'true');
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
    }

    // Tombol salin nomor telepon resmi YaJasa
    document.querySelectorAll('[data-copy-phone]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const value = btn.getAttribute('data-copy-phone') || '0812-9205-9125';
            const originalText = btn.textContent;
            let copied = false;

            if (navigator.clipboard?.writeText) {
                try {
                    await navigator.clipboard.writeText(value);
                    copied = true;
                } catch {
                    copied = false;
                }
            }

            if (!copied) {
                const temp = document.createElement('textarea');
                temp.value = value;
                temp.setAttribute('readonly', '');
                temp.style.position = 'fixed';
                temp.style.opacity = '0';
                document.body.appendChild(temp);
                temp.select();
                try {
                    copied = document.execCommand('copy');
                } finally {
                    document.body.removeChild(temp);
                }
            }

            if (copied) {
                btn.textContent = 'Tersalin!';
                btn.classList.add('border-status-success-border', 'bg-status-success-bg', 'text-status-success');
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.classList.remove('border-status-success-border', 'bg-status-success-bg', 'text-status-success');
                }, 2000);
            }
        });
    });
});
