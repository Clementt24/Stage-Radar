document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const openMenuBtn = document.getElementById('openMenu');
    const closeMenuBtn = document.getElementById('closeMenu');
    const backdrop = document.getElementById('menuBackdrop');

    if (!sidebar || !openMenuBtn || !closeMenuBtn || !backdrop) {
        return;
    }

    const setMenuOpen = (isOpen) => {
        sidebar.classList.toggle('active', isOpen);
        sidebar.setAttribute('aria-hidden', String(!isOpen));
        sidebar.inert = !isOpen;
        openMenuBtn.setAttribute('aria-expanded', String(isOpen));
        backdrop.setAttribute('aria-hidden', String(!isOpen));
        document.body.classList.toggle('menu-open', isOpen);

        if (isOpen) {
            closeMenuBtn.focus();
        } else {
            openMenuBtn.focus();
        }
    };

    openMenuBtn.addEventListener('click', () => setMenuOpen(true));
    closeMenuBtn.addEventListener('click', () => setMenuOpen(false));
    backdrop.addEventListener('click', () => setMenuOpen(false));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && sidebar.classList.contains('active')) {
            setMenuOpen(false);
            return;
        }

        if (event.key === 'Tab' && sidebar.classList.contains('active')) {
            const focusableElements = sidebar.querySelectorAll('a[href], button:not([disabled])');
            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];

            if (event.shiftKey && document.activeElement === firstElement) {
                event.preventDefault();
                lastElement.focus();
            } else if (!event.shiftKey && document.activeElement === lastElement) {
                event.preventDefault();
                firstElement.focus();
            }
        }
    });
});
