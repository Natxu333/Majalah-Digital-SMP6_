// Theme toggle
(function () {
  const prefersLight = matchMedia('(prefers-color-scheme: light)').matches;
  const root = document.documentElement;

  function setTheme(t) {
    root.classList.toggle('light', t === 'light');
    localStorage.setItem('theme', t);
  }

  setTheme(localStorage.getItem('theme') || (prefersLight ? 'light' : 'dark'));

  const btn = document.getElementById('themeToggle');
  if (btn) {
    btn.addEventListener('click', () =>
      setTheme(root.classList.contains('light') ? 'dark' : 'light')
    );
  }
})();

// Mobile menu + submenu artikel
(function () {
  const overlay = document.getElementById('menuOverlay');
  const openBtn = document.getElementById('menuToggle');
  const closeBtn = document.getElementById('menuClose');
  const submenu = document.getElementById('submenuArtikel');
  const toggleSubmenuBtn = document.getElementById('menuArtikelToggle');
  const artikelArrow = document.getElementById('artikelArrow');

  function openMenu() {
    overlay.classList.add('show');
  }

  function closeMenu() {
    overlay.classList.remove('show');
  }

  if (openBtn) openBtn.addEventListener('click', openMenu);
  if (closeBtn) closeBtn.addEventListener('click', closeMenu);

  if (overlay) {
    overlay.addEventListener('click', e => {
      if (e.target === overlay) closeMenu();
    });
  }

  function toggleSubmenu() {
    const show = !submenu.classList.contains('show');
    submenu.classList.toggle('show', show);
    artikelArrow.textContent = show ? '^' : 'v';
  }

  if (toggleSubmenuBtn) {
    toggleSubmenuBtn.addEventListener('click', toggleSubmenu);
  }

  if (submenu) {
    submenu
      .querySelectorAll('a.menu-item[href^="artikel.html#"]')
      .forEach(a => {
        a.addEventListener('click', e => {
          const url = new URL(a.getAttribute('href'), location.href);

          if (location.pathname.endsWith('artikel.html')) {
            e.preventDefault();
            const newHash = url.hash || '';

            if (location.hash !== newHash) {
              history.pushState(null, '', newHash);
              window.dispatchEvent(new HashChangeEvent('hashchange'));
            } else {
              window.dispatchEvent(new HashChangeEvent('hashchange'));
            }

            closeMenu();
          }
        });
      });
  }
})();

// Tahun di footer
(function () {
  const y = document.getElementById('y');
  if (y) y.textContent = new Date().getFullYear();
})();
