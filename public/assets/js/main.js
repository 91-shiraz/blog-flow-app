const config = window.BLOGFLOW || {};

const notify = (message, type = 'success') => {
  const toast = document.createElement('div');
  toast.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
  toast.style.cssText = 'top:20px;right:20px;z-index:9999;min-width:280px;box-shadow:0 8px 30px rgba(0,0,0,.15);border-radius:var(--radius-sm)';
  toast.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>`;
  document.body.appendChild(toast);
  window.setTimeout(() => toast.remove(), 4000);
};

const searchOverlay = document.getElementById('search-overlay');
const searchInput = document.getElementById('global-search-input');
const searchResults = document.getElementById('global-search-results');

const openSearch = () => {
  if (!searchOverlay) return;
  searchOverlay.classList.add('show');
  window.setTimeout(() => searchInput?.focus(), 150);
};

const closeSearch = () => searchOverlay?.classList.remove('show');

document.querySelectorAll('.nav-search-btn').forEach((button) => {
  button.addEventListener('click', (event) => {
    event.preventDefault();
    openSearch();
  });
});

searchOverlay?.addEventListener('click', (event) => {
  if (event.target === searchOverlay) closeSearch();
});

document.addEventListener('keydown', (event) => {
  if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
    event.preventDefault();
    searchOverlay?.classList.contains('show') ? closeSearch() : openSearch();
  }
  if (event.key === 'Escape') closeSearch();
});

let searchTimer;
searchInput?.addEventListener('input', () => {
  window.clearTimeout(searchTimer);
  searchTimer = window.setTimeout(async () => {
    const query = searchInput.value.trim();
    if (query.length < 2 || !config.searchUrl) {
      if (searchResults) searchResults.innerHTML = '<div class="search-empty">Type at least 2 characters to search...</div>';
      return;
    }

    try {
      const response = await fetch(`${config.searchUrl}?q=${encodeURIComponent(query)}`, {
        headers: { Accept: 'application/json' },
      });
      const blogs = await response.json();
      if (!blogs.length) {
        searchResults.innerHTML = `<div class="search-empty"><i class="bi bi-search" style="font-size:2rem;display:block;margin-bottom:.5rem"></i>No results found for "${query}"</div>`;
        return;
      }

      searchResults.innerHTML = blogs
        .map(
          (blog) =>
            `<a href="${config.blogBase}${encodeURIComponent(blog.slug)}" class="search-item"><div class="search-item-title">${blog.title}</div><div class="search-item-cat">${blog.category} &middot; ${blog.published_at}</div></a>`
        )
        .join('');
    } catch (error) {
      searchResults.innerHTML = '<div class="search-empty">Search is unavailable right now.</div>';
    }
  }, 200);
});

const scrollTopButton = document.querySelector('.scroll-top');
window.addEventListener('scroll', () => {
  scrollTopButton?.classList.toggle('visible', window.scrollY > 300);
});
scrollTopButton?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

document.querySelector('.nav-user-dropdown')?.addEventListener('click', (event) => {
  event.stopPropagation();
});

document.querySelector('.nav-user-toggle')?.addEventListener('click', (event) => {
  const menu = document.getElementById('nav-user-dropdown-menu');
  const isOpen = menu?.classList.toggle('show') ?? false;
  event.currentTarget.setAttribute('aria-expanded', String(isOpen));
});

document.addEventListener('click', () => {
  document.getElementById('nav-user-dropdown-menu')?.classList.remove('show');
  document.querySelector('.nav-user-toggle')?.setAttribute('aria-expanded', 'false');
});

document.querySelectorAll('[data-auto-submit]').forEach((input) => {
  input.addEventListener('change', () => input.form?.requestSubmit());
});

window.BlogFlowNotify = notify;
