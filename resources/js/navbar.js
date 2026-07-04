// Profile Menu Toggle
(() => {
    const button = document.getElementById('profileMenuButton');
    const menu = document.getElementById('profileMenuPanel');
    const wrapper = document.getElementById('profileMenuWrapper');

    if (!button || !menu || !wrapper) return;

    const openMenu = () => {
        menu.style.opacity = '1';
        menu.style.visibility = 'visible';
        menu.style.transform = 'translateY(0)';
        button.setAttribute('aria-expanded', 'true');
        button.style.borderColor = 'var(--accent-red)';
    };

    const closeMenu = () => {
        menu.style.opacity = '0';
        menu.style.visibility = 'hidden';
        menu.style.transform = 'translateY(-8px)';
        button.setAttribute('aria-expanded', 'false');
        button.style.borderColor = 'var(--border-color)';
    };

    button.addEventListener('click', () => {
        const expanded = button.getAttribute('aria-expanded') === 'true';
        if (expanded) {
            closeMenu();
            return;
        }
        openMenu();
    });

    document.addEventListener('click', (event) => {
        if (!wrapper.contains(event.target)) {
            closeMenu();
        }
    });
})();
