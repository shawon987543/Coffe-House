// assets/js/script.js

document.addEventListener('DOMContentLoaded', () => {
    // Dark Mode Toggle Logic
    const themeToggle = document.getElementById('theme-toggle');
    const dbTheme = localStorage.getItem('theme');

    if (dbTheme === 'dark') {
        document.body.classList.add('dark-mode');
        if (themeToggle) themeToggle.checked = true;
    }

    if (themeToggle) {
        themeToggle.addEventListener('change', () => {
            if (themeToggle.checked) {
                document.body.classList.add('dark-mode');
                localStorage.setItem('theme', 'dark');
            } else {
                document.body.classList.remove('dark-mode');
                localStorage.setItem('theme', 'light');
            }
        });
    }
});
