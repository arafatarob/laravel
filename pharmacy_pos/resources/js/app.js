import './bootstrap';

const savedTheme = localStorage.getItem('pharmacy-theme');
if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    document.documentElement.classList.add('dark');
}

document.addEventListener('click', (event) => {
    if (event.target.closest('[data-theme-toggle]')) {
        document.documentElement.classList.toggle('dark');
        localStorage.setItem('pharmacy-theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
    }
});
