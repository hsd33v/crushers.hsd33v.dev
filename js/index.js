// ---- Tema oscuro ----
function getTheme() {
    const match = document.cookie.match(/(?:^|;\s*)theme=([^;]*)/);
    return match ? match[1] : 'light';
}

function setTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    document.cookie = `theme=${theme};path=/;max-age=31536000`;
    const toggleButtons = document.querySelectorAll('.themeToggle');
    toggleButtons.forEach(btn => btn.setAttribute('aria-pressed', theme === 'dark'));
}

setTheme(getTheme());

document.querySelectorAll('.themeToggle').forEach(btn => {
    btn.addEventListener('click', () => {
        const current = document.documentElement.getAttribute('data-theme');
        setTheme(current === 'dark' ? 'light' : 'dark');
    });
});
