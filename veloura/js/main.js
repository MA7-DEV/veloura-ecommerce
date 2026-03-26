// Dark Mode
function initDarkMode() {
    const saved = localStorage.getItem('veloura_theme');
    const icon = document.getElementById('themeIcon');
    if (saved === 'dark') {
        document.documentElement.classList.add('dark');
        if (icon) icon.classList.replace('fa-moon', 'fa-sun');
    }
    const toggle = document.getElementById('themeToggle');
    if (toggle) {
        toggle.addEventListener('click', () => {
            const isDark = document.documentElement.classList.contains('dark');
            if (isDark) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('veloura_theme', 'light');
                if (icon) icon.classList.replace('fa-sun', 'fa-moon');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('veloura_theme', 'dark');
                if (icon) icon.classList.replace('fa-moon', 'fa-sun');
            }
        });
    }
}

// Scroll to Top
function initScrollTop() {
    const btn = document.getElementById('scrollTop');
    if (!btn) return;
    window.addEventListener('scroll', () => btn.classList.toggle('active', window.scrollY > 300));
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

// Scroll Progress Bar
function initScrollProgress() {
    const bar = document.getElementById('scrollProgress');
    if (!bar) return;
    window.addEventListener('scroll', () => {
        const scroll = document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        bar.style.width = (scroll / height) * 100 + '%';
    });
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    initDarkMode();
    initScrollTop();
    initScrollProgress();
});