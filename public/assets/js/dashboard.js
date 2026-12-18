const sidebar = document.querySelector('.sidebar');
const overlay = document.querySelector('.sidebar-overlay');

document.querySelector('.menu-toggle')?.addEventListener('click', () => {
  sidebar?.classList.toggle('show');
  overlay?.classList.toggle('show');
});

overlay?.addEventListener('click', () => {
  sidebar?.classList.remove('show');
  overlay?.classList.remove('show');
});

const toggleDropdown = (button, menu) => {
  if (!button || !menu) return;
  button.addEventListener('click', (event) => {
    event.stopPropagation();
    const wasOpen = menu.classList.contains('show');
    document.querySelectorAll('.profile-dropdown-menu.show, .notification-dropdown-menu.show').forEach((item) => item.classList.remove('show'));
    menu.classList.toggle('show', !wasOpen);
  });
};

toggleDropdown(document.querySelector('.user-profile'), document.querySelector('.profile-dropdown-menu'));
toggleDropdown(document.querySelector('.notif-toggle'), document.querySelector('.notification-dropdown-menu'));

document.addEventListener('click', () => {
  document.querySelectorAll('.profile-dropdown-menu.show, .notification-dropdown-menu.show').forEach((item) => item.classList.remove('show'));
});

document.querySelectorAll('form[data-confirm]').forEach((form) => {
  form.addEventListener('submit', (event) => {
    if (!window.confirm(form.dataset.confirm)) event.preventDefault();
  });
});

const tableSearch = document.getElementById('table-search');
tableSearch?.addEventListener('input', () => {
  const query = tableSearch.value.toLowerCase();
  document.querySelectorAll('[data-searchable-row]').forEach((row) => {
    row.hidden = !row.textContent.toLowerCase().includes(query);
  });
});

document.querySelectorAll('.filter-btn').forEach((button) => {
  button.addEventListener('click', () => {
    document.querySelectorAll('.filter-btn').forEach((item) => item.classList.remove('active'));
    button.classList.add('active');
    const filter = button.dataset.filter || 'all';
    document.querySelectorAll('[data-status-row]').forEach((row) => {
      row.hidden = filter !== 'all' && row.dataset.statusRow !== filter;
    });
  });
});
