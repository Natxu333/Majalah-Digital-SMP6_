let ALL = [],
  VIEW = [],
  PAGE = 1,
  SIZE = 8,
  FILTER = 'all',
  Q = '',
  SORT = 'newest',
  VIEWS_MAP = {};

function sync() {
  const m = location.hash.match(/cat=([a-z]+)/i);
  FILTER = m ? m[1].toLowerCase() : 'all';
}

sync();

const $ = (s, a = false, c = document) => (a ? [...c.querySelectorAll(s)] : c.querySelector(s));

const esc = t =>
  String(t || '').replace(/[&<>]/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;' }[m]));

function hi(t, q) {
  if (!q) return esc(t);

  const k = q
    .split(/\s+/)
    .filter(Boolean)
    .map(x => x.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'));

  if (!k.length) return esc(t);

  const re = new RegExp('(' + k.join('|') + ')', 'gi');
  return esc(t).replace(re, '<mark>$1</mark>');
}

function toMs(s) {
  return new Date(s || 0).getTime() || 0;
}

function timeAgo(d) {
  const p = new Date(d).getTime();
  const now = Date.now();
  let s = Math.floor((now - p) / 1000);

  if (s < 0) s = 0;
  if (s < 5) return 'baru dipublish';
  if (s < 60) return s + ' detik yang lalu';

  const m = Math.floor(s / 60);
  if (m < 60) return m + ' menit yang lalu';

  const h = Math.floor(m / 60);
  if (h < 24) return h + ' jam yang lalu';

  const dd = Math.floor(h / 24);
  if (dd < 30) return dd + ' hari yang lalu';

  const mo = Math.floor(dd / 30);
  if (mo < 12) return mo + ' bulan yang lalu';

  const y = Math.floor(mo / 12);
  return y + ' tahun yang lalu';
}

function cmp(a, b) {
  if (SORT === 'popular') {
    return (getViews(b.slug) || 0) - (getViews(a.slug) || 0);
  }
  if (SORT === 'az') {
    return (a.title || '').localeCompare(b.title || '');
  }
  return toMs(b.date) - toMs(a.date);
}

function getViews(s) {
  return VIEWS_MAP[s] || 0;
}

function card(a) {
  const el = document.createElement('article');
  el.className = 'card';
  el.dataset.category = a.category || 'lainnya';

  el.innerHTML = `
    <img class="card__media" src="${a.img}" alt="${esc(a.title)}">
    <div class="card__body">
      <h3>${hi(a.title, Q)}</h3>
      <p>${hi(a.desc || '', Q)}</p>
      <div class="card__meta">
        <span class="meta-timeviews" data-date="${esc(a.date)}" data-slug="${esc(a.slug)}"></span>
        <a href="article.html?s=${a.slug}">Baca</a>
      </div>
    </div>
  `;

  return el;
}

function updateTV(c) {
  $('.meta-timeviews', true, c || document).forEach(n => {
    const d = n.getAttribute('data-date');
    const s = n.getAttribute('data-slug');
    const v = getViews(s);
    n.textContent = timeAgo(d) + ' • ' + v + ' views';
  });
}

function apply() {
  const q = Q.toLowerCase();

  VIEW = ALL.filter(a =>
    (FILTER === 'all' || (a.category || '') === FILTER) &&
    (q === '' ||
      ((a.title + ' ' + (a.desc || '') + ' ' + (a.body || '') + ' ' + (a.category || '')).toLowerCase().includes(q)))
  );

  VIEW.sort(cmp);
  PAGE = 1;
  render();
}

function render() {
  const g = $('#artikelGrid');
  const m = $('#notFoundMsg');

  g.classList.remove('fade-in', 'fade-out');
  // force reflow
  g.offsetHeight;
  g.classList.add('fade-out');
  g.innerHTML = '';

  if (VIEW.length === 0) {
    if (m) m.style.display = 'block';
    $('#pager').innerHTML = '';
  } else {
    if (m) m.style.display = 'none';

    const s = (PAGE - 1) * SIZE;
    const e = s + SIZE;

    VIEW.slice(s, e).forEach(a => g.append(card(a)));
  }

  pager();
  updateTV(g);

  setTimeout(() => {
    g.classList.remove('fade-out');
    g.classList.add('fade-in');
  }, 10);
}

function pager() {
  const n = Math.ceil(VIEW.length / Math.max(1, SIZE));
  const p = $('#pager');

  p.innerHTML = '';
  if (n <= 1) return;

  const mk = (label, go, disabled = false, active = false) => {
    const b = document.createElement('button');
    b.className = 'page' + (active ? ' is-active' : '');
    b.textContent = label;
    b.disabled = disabled;
    b.onclick = () => {
      PAGE = go;
      render();
    };
    return b;
  };

  p.append(mk('«', 1, PAGE === 1, false));
  p.append(mk('‹', Math.max(1, PAGE - 1), PAGE === 1, false));

  const w = 3;
  let s = Math.max(1, PAGE - w);
  let e = Math.min(n, PAGE + w);

  for (let i = s; i <= e; i++) {
    p.append(mk(String(i), i, false, i === PAGE));
  }

  p.append(mk('›', Math.min(n, PAGE + 1), PAGE === n, false));
  p.append(mk('»', n, PAGE === n, false));
}

window.addEventListener('hashchange', () => {
  sync();
  apply();
});

(async function () {
  const r = await fetch('data/content.json?ts=' + Date.now());
  const d = await r.json();

  ALL = d.articles || [];

  try {
    const vm = await fetch('api/views_list.php', { credentials: 'same-origin' }).then(r => r.json());
    VIEWS_MAP = vm.map || {};
  } catch (e) {
    VIEWS_MAP = {};
  }

  apply();
})();

let CURRENT_MTIME = 0;

async function checkVersion() {
  try {
    const v = await fetch('api/content_version.php?ts=' + Date.now(), {
      credentials: 'same-origin'
    }).then(r => r.json());

    if (v && v.ok) {
      if (!CURRENT_MTIME) CURRENT_MTIME = v.mtime || 0;

      if ((v.mtime || 0) > CURRENT_MTIME) {
        CURRENT_MTIME = v.mtime || 0;

        const r = await fetch('data/content.json?ts=' + Date.now());
        const d = await r.json();

        ALL = d.articles || [];
        apply();
      }
    }
  } catch (e) {
    // silent
  }
}

setInterval(checkVersion, 30000);
