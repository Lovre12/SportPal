// Dark mode toggle that works on any page depth
document.addEventListener('DOMContentLoaded', () => {
  const btn = document.getElementById('dark-mode-toggle');
  const root = document.documentElement;
  const KEY = 'sp_theme';

  // Apply saved preference
  const saved = localStorage.getItem(KEY);
  if (saved === 'dark') root.classList.add('dark');
  if (saved === 'light') root.classList.remove('dark');

  if (!saved) {
    try {
      if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        root.classList.add('dark');
      }
    } catch (e) {}
  }

  if (btn) {
    btn.addEventListener('click', () => {
      root.classList.toggle('dark');
      localStorage.setItem(KEY, root.classList.contains('dark') ? 'dark' : 'light');
    });
  }
});
