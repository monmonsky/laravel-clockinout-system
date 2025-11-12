import './bootstrap';

// Dark mode toggle functionality
function toggleTheme() {
    if (document.documentElement.classList.contains('dark')) {
        document.documentElement.classList.remove('dark');
        localStorage.theme = 'light';
    } else {
        document.documentElement.classList.add('dark');
        localStorage.theme = 'dark';
    }
}

function applyTheme() {
    // Apply theme from localStorage
    if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
}

function initThemeToggle() {
    // Apply theme first
    applyTheme();

    const themeToggleDesktop = document.getElementById('theme-toggle-desktop');
    const themeToggleMobile = document.getElementById('theme-toggle-mobile');

    // Remove existing listeners first to prevent duplicates
    if (themeToggleDesktop) {
        themeToggleDesktop.replaceWith(themeToggleDesktop.cloneNode(true));
        const newDesktop = document.getElementById('theme-toggle-desktop');
        newDesktop.addEventListener('click', toggleTheme);
    }

    if (themeToggleMobile) {
        themeToggleMobile.replaceWith(themeToggleMobile.cloneNode(true));
        const newMobile = document.getElementById('theme-toggle-mobile');
        newMobile.addEventListener('click', toggleTheme);
    }
}

// Initialize on DOMContentLoaded
document.addEventListener('DOMContentLoaded', initThemeToggle);

// Re-initialize after Livewire navigation
document.addEventListener('livewire:navigated', initThemeToggle);

// Also apply theme immediately on script load
applyTheme();
