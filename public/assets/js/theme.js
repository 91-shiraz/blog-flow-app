const ThemeManager = {
  init() {
    const saved = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', saved);
    this.updateIcons(saved);

    document.querySelectorAll('.theme-toggle').forEach((button) => {
      button.addEventListener('click', (event) => {
        event.preventDefault();
        this.toggle();
      });
    });
  },

  toggle() {
    const current = document.documentElement.getAttribute('data-theme') || 'light';
    const next = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('theme', next);
    this.updateIcons(next);
  },

  updateIcons(theme) {
    document.querySelectorAll('.theme-toggle').forEach((button) => {
      const icon = button.querySelector('i');
      if (icon) {
        icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
      }
    });

    document.querySelectorAll('[data-theme-switch]').forEach((input) => {
      input.checked = theme === 'dark';
    });
  },
};

document.addEventListener('DOMContentLoaded', () => ThemeManager.init());
