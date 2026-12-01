/* ===== Blue Horizon – main script ===== */
const $  = (s, p = document) => p.querySelector(s);
const $$ = (s, p = document) => [...p.querySelectorAll(s)];

const state = { csrf: '', user: null, requireLogin: true };

/* ---------- API helper ---------- */
async function api(path, body) {
  const opt = body === undefined ? {} : {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': state.csrf },
    body: JSON.stringify(body),
  };
  let res, data = {};
  try { res = await fetch('api/' + path, opt); data = await res.json(); }
  catch (e) { throw { message: 'Could not reach the server. Is Apache running?' }; }
  if (!res.ok) throw Object.assign(data, { status: res.status });
  if (data.csrf) state.csrf = data.csrf;
  return data;
}

function toast(msg) {
  const t = $('#toast'); t.textContent = msg; t.classList.add('show');
  clearTimeout(toast.t); toast.t = setTimeout(() => t.classList.remove('show'), 3500);
}
function setStatus(el, msg, type) { el.textContent = msg || ''; el.className = 'status' + (type ? ' ' + type : ''); }

/* ---------- broken image fallback (shows a pretty tile instead of a broken icon) ---------- */
document.addEventListener('error', e => {
  const im = e.target;
  if (im.tagName !== 'IMG' || im.dataset.fallback) return;
  im.dataset.fallback = '1';
  const label = (im.alt || 'Blue Horizon').replace(/[<>&]/g, '');
  const svg = `<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 800 500'><defs><linearGradient id='g' x1='0' y1='0' x2='1' y2='1'><stop offset='0' stop-color='#1f7a8c'/><stop offset='1' stop-color='#102b35'/></linearGradient></defs><rect width='800' height='500' fill='url(#g)'/><text x='40' y='455' font-family='Georgia,serif' font-size='28' fill='#e7cd9f' fill-opacity='.65'>${label}</text></svg>`;
  im.src = 'data:image/svg+xml;utf8,' + encodeURIComponent(svg);
}, true);

/* ---------- page load, header, progress ---------- */
window.addEventListener('load', () => setTimeout(() => $('#loader').classList.add('done'), 1300));
$('#year').textContent = new Date().getFullYear();

const header = $('#header'), toTop = $('#toTop'), prog = $('#progress');
function onScroll() {
  const y = scrollY, h = document.documentElement.scrollHeight - innerHeight;
  header.classList.toggle('scrolled', y > 40);
  toTop.classList.toggle('show', y > 700);
  prog.style.width = (h > 0 ? y / h * 100 : 0) + '%';
}
addEventListener('scroll', onScroll, { passive: true }); onScroll();
toTop.onclick = () => scrollTo({ top: 0, behavior: 'smooth' });
$('#menuBtn').onclick = () => $('#navlinks').classList.toggle('open');
$$('#navlinks a').forEach(a => a.addEventListener('click', () => $('#navlinks').classList.remove('open')));

/* scroll reveal + counters */
const revObs = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); revObs.unobserve(e.target); } }), { threshold: .12 });
$$('.reveal,.reveal-left,.reveal-right').forEach(el => revObs.observe(el));
const cntObs = new IntersectionObserver(es => es.forEach(e => {
  if (!e.isIntersecting) return;
  const el = e.target, to = +el.dataset.count, t0 = performance.now();
  (function tick(t) {
    const p = Math.min((t - t0) / 1600, 1);
    el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))) + (p === 1 ? '+' : '');
    if (p < 1) requestAnimationFrame(tick);
  })(t0);
  cntObs.unobserve(el);
}), { threshold: .6 });
$$('[data-count]').forEach(el => cntObs.observe(el));

/* ---------- dates ---------- */
const todayISO = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);
function linkDates(inId, outId) {
  const a = $('#' + inId), b = $('#' + outId);
  a.min = b.min = todayISO;
  a.addEventListener('change', () => { b.min = a.value || todayISO; if (b.value && b.value <= a.value) b.value = ''; });
}
linkDates('sIn', 'sOut'); linkDates('eIn', 'eOut');

/* ---------- WhatsApp float ---------- */
$('#waFloat').href = 'https://wa.me/' + SITE.owner + '?text=' + encodeURIComponent('Hello! I would like to know more about Blue Horizon Beach Resort & Villas.');

/* ---------- modals ---------- */
function openModal(id) { $(id).classList.add('show'); document.body.style.overflow = 'hidden'; }
function closeModals() { $$('.modal.show').forEach(m => m.classList.remove('show')); document.body.style.overflow = ''; }
$$('.modal').forEach(m => {
  m.addEventListener('click', e => { if (e.target === m) closeModals(); });
  $$('[data-close]', m).forEach(b => b.addEventListener('click', closeModals));
});
addEventListener('keydown', e => { if (e.key === 'Escape') { closeModals(); $('#lightbox').classList.remove('open'); } });

/* ---------- lightbox ---------- */
const lb = $('#lightbox'), lbImg = $('img', lb), lbCap = $('p', lb);
let lbList = [], lbIdx = 0;
function openLB(list, i) { lbList = list; lbIdx = i; showLB(); lb.classList.add('open'); }
function showLB() { const it = lbList[lbIdx]; lbImg.src = it.src; lbImg.alt = it.cap; lbCap.textContent = it.cap; }
const stepLB = d => { lbIdx = (lbIdx + d + lbList.length) % lbList.length; showLB(); };
$('.lb-close', lb).onclick = () => lb.classList.remove('open');
$('.lb-prev', lb).onclick = () => stepLB(-1);
$('.lb-next', lb).onclick = () => stepLB(1);
lb.addEventListener('click', e => { if (e.target === lb) lb.classList.remove('open'); });
addEventListener('keydown', e => { if (!lb.classList.contains('open')) return; if (e.key === 'ArrowLeft') stepLB(-1); if (e.key === 'ArrowRight') stepLB(1); });

/* ---------- auth (login / sign up) ---------- */
function renderAuth() {
  const slot = $('#authSlot');
  if (state.user) {
    slot.innerHTML = '<span class="hello">👤 ' + escapeHtml(state.user.name.split(' ')[0]) + '</span><button class="btn outline-dark sm" id="logoutBtn" type="button">Logout</button>';
    $('#logoutBtn').onclick = doLogout;
  } else {
    slot.innerHTML = '<button class="btn gold sm" id="loginBtn" type="button">Guest Login</button>';
    $('#loginBtn').onclick = () => openAuth('login');
  }
  // enquiry form state
  const locked = state.requireLogin && !state.user;
  $('#lockNote').classList.toggle('show', locked);
  $('#enqForm').classList.toggle('locked', locked);
  if (state.user) {
    if (!$('#eName').value) $('#eName').value = state.user.name;
    if (!$('#ePhone').value) $('#ePhone').value = state.user.rawPhone.replace(/^91(\d{10})$/, '$1');
  }
}
function escapeHtml(s) { return s.replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c])); }

function openAuth(tab) { switchAuth(tab || 'login'); setStatus($('#authStatus'), ''); openModal('#authModal'); setTimeout(() => $(tab === 'register' ? '#rName' : '#lPhone').focus(), 80); }
function switchAuth(tab) {
  $$('[data-auth]').forEach(b => b.classList.toggle('active', b.dataset.auth === tab));
  $('#loginForm').hidden = tab !== 'login'; $('#registerForm').hidden = tab !== 'register';
  $('#authTitle').textContent = tab === 'login' ? 'Welcome back' : 'Create your account';
}
$$('[data-auth]').forEach(b => b.addEventListener('click', () => switchAuth(b.dataset.auth)));
$$('[data-open-login]').forEach(b => b.addEventListener('click', () => openAuth('login')));

async function submitAuth(form, endpoint) {
  const st = $('#authStatus'), btn = $('button[type=submit]', form);
  setStatus(st, 'Please wait…'); btn.disabled = true;
  try {
    const d = await api(endpoint, Object.fromEntries(new FormData(form)));
    state.user = d.user; form.reset(); closeModals(); renderAuth(); toast('✅ ' + d.message);
    if (pendingEnquiry) { pendingEnquiry = false; $('#enquiry').scrollIntoView({ behavior: 'smooth' }); }
  } catch (err) { setStatus(st, err.message || 'Something went wrong.', 'error'); }
  btn.disabled = false;
}
$('#loginForm').addEventListener('submit', e => { e.preventDefault(); submitAuth(e.target, 'login.php'); });
$('#registerForm').addEventListener('submit', e => { e.preventDefault(); submitAuth(e.target, 'register.php'); });
async function doLogout() { try { await api('logout.php', {}); } catch (e) {} state.user = null; renderAuth(); toast('You have been logged out.'); }

/* ---------- rooms ---------- */
function pickRoom(name) { $('#eRoom').value = name; $('#enquiry').scrollIntoView({ behavior: 'smooth' }); }
$$('[data-choose-room]').forEach(b => b.addEventListener('click', () => pickRoom(b.dataset.chooseRoom)));
$$('[data-room-view]').forEach(b => b.addEventListener('click', () => {
  const r = SITE.rooms[+b.dataset.roomView];
  $('#rmTitle').textContent = r.name; $('#rmDesc').textContent = r.desc;
  $('#rmAmen').innerHTML = r.amenities.map(a => '<span>' + escapeHtml(a) + '</span>').join('');
  $('#rmPrice').textContent = 'From ₹' + r.price.toLocaleString('en-IN') + ' / night';
  const list = r.photos.map((p, i) => ({ src: p.replace('w=1000', 'w=1600'), cap: r.name + ' · photo ' + (i + 1) }));
  $('#rmPhotos').innerHTML = r.photos.map((p, i) => '<img loading="lazy" src="' + p + '" alt="' + escapeHtml(r.name) + ' photo ' + (i + 1) + '" data-i="' + i + '">').join('');
  $$('#rmPhotos img').forEach(im => im.addEventListener('click', () => openLB(list, +im.dataset.i)));
  $('#rmEnquire').onclick = () => { closeModals(); pickRoom(r.name); };
  openModal('#roomModal');
}));

/* ---------- views tabs ---------- */
(function () {
  const img = $('#viewImg');
  $$('#viewTabs .tab').forEach(t => t.addEventListener('click', () => {
    $$('#viewTabs .tab').forEach(x => x.classList.remove('active')); t.classList.add('active');
    const v = SITE.views[+t.dataset.view];
    img.classList.add('swap');
    setTimeout(() => { delete img.dataset.fallback; img.src = v.img; img.alt = v.label; img.onload = () => img.classList.remove('swap'); img.onerror = () => img.classList.remove('swap'); }, 350);
    $('#viewTitle').textContent = v.title; $('#viewText').textContent = v.text;
    $('#viewEnquire').dataset.note = v.label;
  }));
  $('#viewEnquire').addEventListener('click', e => {
    const note = e.currentTarget.dataset.note || SITE.views[0].label;
    const m = $('#eMsg'); if (!m.value.includes(note)) m.value = (m.value ? m.value + '\n' : '') + 'Preferred view: ' + note;
    $('#enquiry').scrollIntoView({ behavior: 'smooth' });
  });
})();

/* ---------- food carousel + menu tabs ---------- */
(function () {
  const root = $('#foodCarousel'), track = $('.car-track', root), n = track.children.length, dots = $('.car-dots', root);
  let i = 0, timer;
  for (let k = 0; k < n; k++) { const d = document.createElement('i'); d.onclick = () => go(k); dots.appendChild(d); }
  function go(k) { i = (k + n) % n; track.style.transform = 'translateX(-' + i * 100 + '%)'; $$('i', dots).forEach((d, x) => d.classList.toggle('on', x === i)); restart(); }
  function restart() { clearInterval(timer); timer = setInterval(() => go(i + 1), 4800); }
  $('.prev', root).onclick = () => go(i - 1); $('.next', root).onclick = () => go(i + 1);
  let sx = 0;
  root.addEventListener('touchstart', e => sx = e.touches[0].clientX, { passive: true });
  root.addEventListener('touchend', e => { const dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 50) go(i + (dx < 0 ? 1 : -1)); });
  go(0);

  $$('#menuTabs .tab').forEach(t => t.addEventListener('click', () => {
    $$('#menuTabs .tab').forEach(x => x.classList.remove('active')); t.classList.add('active');
    $$('.menu-panel').forEach(p => p.classList.toggle('active', p.dataset.panel === t.dataset.menu));
  }));
})();

/* ---------- gallery ---------- */
(function () {
  const figs = $$('#galGrid figure');
  const visible = () => figs.filter(f => !f.classList.contains('hide')).map(f => ({ src: $('img', f).src.replace('w=1000', 'w=1600'), cap: $('figcaption', f).textContent, el: f }));
  figs.forEach(f => f.addEventListener('click', () => { const l = visible(); openLB(l, l.findIndex(x => x.el === f)); }));
  $$('#galFilters .chip').forEach(b => b.addEventListener('click', () => {
    $$('#galFilters .chip').forEach(x => x.classList.remove('active')); b.classList.add('active');
    figs.forEach(f => f.classList.toggle('hide', b.dataset.f !== 'all' && f.dataset.c !== b.dataset.f));
  }));
})();

/* ---------- reviews ---------- */
(function () {
  const q = $$('#quotes blockquote'), dots = $('#quoteDots'); let i = 0;
  q.forEach((_, k) => { const d = document.createElement('i'); d.onclick = () => show(k); dots.appendChild(d); });
  function show(k) { i = k; q.forEach((b, x) => b.classList.toggle('show', x === i)); $$('i', dots).forEach((d, x) => d.classList.toggle('on', x === i)); }
  show(0); setInterval(() => show((i + 1) % q.length), 5500);
})();

/* ---------- quick availability strip → enquiry form ---------- */
$('#stripForm').addEventListener('submit', e => {
  e.preventDefault();
  $('#eIn').value = $('#sIn').value; $('#eOut').min = $('#sIn').value; $('#eOut').value = $('#sOut').value;
  $('#eGuests').value = $('#sGuests').value; $('#eRoom').value = $('#sRoom').value;
  $('#enquiry').scrollIntoView({ behavior: 'smooth' });
});

/* ---------- enquiry form ---------- */
let pendingEnquiry = false;
$('#enqForm').addEventListener('submit', async e => {
  e.preventDefault();
  const form = e.target, st = $('#enqStatus'), btn = $('#enqBtn');
  if (state.requireLogin && !state.user) { pendingEnquiry = true; setStatus(st, 'Please log in first – then your details stay filled in.', 'error'); openAuth('login'); return; }
  if (!form.reportValidity()) return;

  const body = Object.fromEntries(new FormData(form));
  setStatus(st, 'Sending your enquiry…'); btn.disabled = true;
  try {
    const d = await api('enquiry.php', body);
    form.hidden = true; $('#successBox').hidden = false;
    $('#refCode').textContent = d.reference;
    const link = $('#waBtn');
    if (d.whatsapp.sent) {
      $('#waLine').textContent = '✅ Your enquiry has been sent to the resort on WhatsApp. We will reply shortly.';
      link.hidden = true;
    } else {
      $('#waLine').textContent = 'Saved! Tap the button below to send it on WhatsApp so our team sees it instantly.';
      link.href = d.whatsapp.link; link.hidden = false;
    }
    $('#successBox').scrollIntoView({ behavior: 'smooth', block: 'center' });
    setStatus(st, '');
  } catch (err) {
    if (err.needLogin) { state.user = null; renderAuth(); openAuth('login'); }
    setStatus(st, err.message || 'Could not send. Please try again.', 'error');
  }
  btn.disabled = false;
});
$('#againBtn').addEventListener('click', () => {
  const f = $('#enqForm'); f.hidden = false; $('#successBox').hidden = true;
  ['eIn', 'eOut', 'eMsg'].forEach(id => $('#' + id).value = '');
});

/* ---------- start ---------- */
(async function init() {
  try {
    const s = await api('session.php');
    state.csrf = s.csrf; state.user = s.user; state.requireLogin = s.requireLogin;
  } catch (e) { toast(e.message); }
  renderAuth();
})();
