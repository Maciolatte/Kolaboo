/* ==========================================================
   KOLABOO — app.js
   Interaksi ringan (tanpa backend): toast, form, filter, dll.
   ========================================================== */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* ---------- toast ---------- */
  var toastTimer;
  window.toast = function (msg) {
    var t = $('#toast'); if (!t) return;
    t.textContent = msg; t.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { t.classList.remove('show'); }, 2200);
  };

  /* ---------- datadropdown: satu tempat untuk semua menu ---------- */
  var FAV_KEY = 'kolaboo_favorit';
  var TIM_KEY = 'kolaboo_tim_hasil';
  var FAV_DEFAULT = [
    { name: 'Marketplace UMKM', pct: 92 },
    { name: 'Dashboard Banjir Kota', pct: 88 }
  ];
  var TIM_PROYEK = ['Marketplace UMKM', 'Aplikasi Kasir Sekolah'];
  var PROYEK_TIM = {
    umkm: {
      name: 'Marketplace UMKM', category: 'Bisnis Digital', duration: '3 bulan', format: 'Hybrid', owner: 'Shafa', pct: 92,
      desc: 'Platform digital yang menghubungkan pelaku usaha mikro lokal dengan pembeli, lengkap dengan katalog produk, pesanan, dan pembayaran sederhana.',
      members: [
        { name: 'Shafa', role: 'Project Manager', ini: 'S', owner: true },
        { name: 'Citra', role: 'UI/UX Designer', ini: 'C' },
        { name: 'Budi', role: 'Frontend Developer', ini: 'B' },
        { name: 'Cherry', role: 'Backend Developer', ini: 'JC' }
      ],
      openRole: 'Data Analyst', skills: ['Python', 'SQL']
    },
    banjir: {
      name: 'Dashboard Banjir Kota', category: 'Data', duration: '2 bulan', format: 'Online', owner: 'Rafi', pct: 88,
      desc: 'Dasbor visual yang memantau tinggi muka air, curah hujan, dan titik rawan banjir agar warga dan petugas bisa mengambil keputusan lebih cepat.',
      members: [
        { name: 'Rafi', role: 'Project Manager', ini: 'R', owner: true },
        { name: 'Dinda', role: 'Frontend Developer', ini: 'D' }
      ],
      openRole: 'Data Analyst', skills: ['Python', 'Visualisasi']
    },
    belajar: {
      name: 'Aplikasi Belajar Anak', category: 'Pendidikan', duration: '3 bulan', format: 'Online', owner: 'Laras', pct: 81,
      desc: 'Aplikasi belajar interaktif untuk anak SD dengan kuis adaptif yang menyesuaikan tingkat kesulitan berdasarkan kemampuan anak.',
      members: [
        { name: 'Laras', role: 'UI/UX Designer', ini: 'L', owner: true },
        { name: 'Gilang', role: 'Frontend Developer', ini: 'G' }
      ],
      openRole: 'Data Analyst', skills: ['Machine Learning', 'Figma']
    },
    stok: {
      name: 'Prediksi Stok Toko', category: 'Bisnis Digital', duration: '6 minggu', format: 'Hybrid', owner: 'Dimas', pct: 76,
      desc: 'Model prediksi kebutuhan stok untuk toko kelontong berdasarkan riwayat penjualan musiman, supaya pemilik toko tidak kehabisan atau kelebihan stok.',
      members: [
        { name: 'Dimas', role: 'Project Manager', ini: 'D', owner: true },
        { name: 'Rani', role: 'Backend Developer', ini: 'R' }
      ],
      openRole: 'Data Analyst', skills: ['Pandas', 'SQL']
    }
  };

  var TAB_MENUS = {
    'Beranda': [
      { label: 'Beranda', href: 'beranda.html' },
      { label: 'Keluar', href: 'index.html', danger: true }
    ],
    'Profil': [
      { label: 'Profil Saya', href: 'profil.html' },
      { label: 'Edit Skill', href: 'profil-skill.html' },
      { label: 'Edit Minat', href: 'profil-minat.html' },
      { label: 'Edit Pengalaman', href: 'profil-pengalaman.html' },
      { label: 'Edit Portofolio dan Kontak', href: 'profil-portofolio.html' }
    ],
    'Proyek': [
      { label: 'Semua Proyek', href: 'proyek.html' },
      { label: '+ Proyek Baru', href: 'proyek-baru.html' }
    ],
    'Cari Tim': [
      { label: 'Proyek Cocok', href: 'cari.html' },
      { label: 'Tim Impianmu', href: 'tim.html' }
    ]
  };

  /* localStorage dibungkus try/catch agar tetap jalan di mode file:// */
  function readFav() {
    try {
      var raw = localStorage.getItem(FAV_KEY);
      if (raw === null) return FAV_DEFAULT.slice();
      var v = JSON.parse(raw);
      return Array.isArray(v) ? v : [];
    } catch (e) { return FAV_DEFAULT.slice(); }
  }
  function writeFav(v) { try { localStorage.setItem(FAV_KEY, JSON.stringify(v)); } catch (e) {} }
  function readTim() { try { return localStorage.getItem(TIM_KEY); } catch (e) { return null; } }
  function writeTim() { try { localStorage.setItem(TIM_KEY, '1'); } catch (e) {} }
  function esc(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function koboSmall() {
    return '<svg class="kobo" viewBox="-12 -8 160 148" width="54" aria-hidden="true">' +
      '<path d="M62 129C48 129 34 113 30 99C28 91 28 85 26 80C14 78 8 67 10 53C12 41 22 37 30 37C29 25 39 20 48 22C50 10 64 6 74 10C82 13 86 18 86 25C95 23 104 29 104 38C113 42 119 53 115 65C112 75 103 80 96 82C96 101 90 117 78 125C73 128 67 129 62 129Z" fill="#ee8f84" stroke="#5b7b58" stroke-width="5.5" stroke-linejoin="round"/>' +
      '<circle cx="47" cy="62" r="4.6" fill="#3f5239"/><circle cx="73" cy="62" r="4.6" fill="#3f5239"/>' +
      '<path d="M54 71q6 6 12 0" fill="none" stroke="#3f5239" stroke-width="2.8" stroke-linecap="round"/>' +
      '<ellipse cx="38" cy="72" rx="7" ry="5" fill="#f9cfd0"/><ellipse cx="82" cy="72" rx="7" ry="5" fill="#f9cfd0"/></svg>';
  }

  function createModal(opts) {
    var backdrop = document.createElement('div');
    backdrop.className = 'modal-backdrop';
    backdrop.hidden = true;
    backdrop.innerHTML = '<div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="' + opts.titleId + '" tabindex="-1">' + opts.content + '</div>';
    (opts.mount || $('.win') || document.body).appendChild(backdrop);
    var card = $('.modal-card', backdrop);
    var restore = opts.restore || document.activeElement;
    function open() {
      restore = opts.restore || document.activeElement;
      backdrop.hidden = false;
      if (opts.onOpen) opts.onOpen(card);
      card.focus();
    }
    function close() {
      if (backdrop.hidden) return;
      backdrop.hidden = true;
      if (restore && restore.focus) restore.focus();
    }
    opts.trigger.addEventListener('click', function (e) { e.preventDefault(); open(); });
    var closeBtn = $('[data-modal-close]', card);
    if (closeBtn) closeBtn.addEventListener('click', close);
    backdrop.addEventListener('click', function (e) { if (e.target === backdrop) close(); });
    card.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); close(); return; }
      if (e.key !== 'Tab') return;
      var f = $$('button, a[href], input, [tabindex]:not([tabindex="-1"])', card).filter(function (el) { return !el.hidden && !el.disabled && el.offsetParent !== null; });
      if (!f.length) return;
      var first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !backdrop.hidden) { e.preventDefault(); close(); }
    });
    return { el: backdrop, card: card, open: open, close: close };
  }

  function initShareModal() {
    var trigger = $('[data-share-profile]');
    if (!trigger) return;
    var shareUrl = new URL('u.html?u=yanto', location.href).href;
    var shareText = 'Lihat profil Kolaboo saya: ' + shareUrl;
    var wa = 'https://wa.me/?text=' + encodeURIComponent(shareText);
    var mail = 'mailto:?subject=Profil%20Kolaboo%20Yanto&body=' + encodeURIComponent(shareText);
    var content =
      '<div class="modal-head"><span class="tag" id="shareModalTitle">Bagikan Profil</span>' +
      '<button type="button" class="modal-x" data-modal-close aria-label="Tutup">×</button></div>' +
      '<div class="share-row"><input class="field share-link" readonly value="' + esc(shareUrl) + '" aria-label="Tautan profil">' +
      '<button type="button" class="btn sm share-copy">Salin</button></div>' +
      '<div class="share-actions"><a class="btn sm" href="' + wa + '" target="_blank" rel="noopener">WhatsApp</a>' +
      '<a class="btn sm" href="' + mail + '">Email</a>' +
      '<button type="button" class="btn sm share-native" hidden>Bagikan lewat...</button></div>' +
      '<p class="modal-note share-note" hidden>Link ini baru bisa dibuka orang lain setelah situs di-deploy.</p>';
    var modal = createModal({
      trigger: trigger, titleId: 'shareModalTitle', content: content, restore: trigger,
      onOpen: function (card) {
        var note = $('.share-note', card);
        if (note) note.hidden = location.protocol !== 'file:';
        var native = $('.share-native', card);
        var canShare = !!navigator.share && (window.matchMedia && (matchMedia('(pointer: coarse)').matches || 'ontouchstart' in window));
        native.hidden = !canShare;
      }
    });
    $('.share-copy', modal.card).addEventListener('click', function () {
      var input = $('.share-link', modal.card);
      try {
        if (navigator.clipboard && navigator.clipboard.writeText) {
          var p = navigator.clipboard.writeText(input.value);
          if (p && p.catch) p.catch(function () {});
        } else {
          input.select(); document.execCommand('copy');
        }
      } catch (e) {}
      toast('Tautan profil tersalin');
    });
    $('.share-native', modal.card).addEventListener('click', function () {
      if (!navigator.share) return;
      try {
        var p = navigator.share({ title: 'Bagikan Profil', text: shareText, url: shareUrl });
        if (p && p.catch) p.catch(function () {});
      } catch (e) {}
    });
  }

  function initPublicProfile() {
    var file = decodeURIComponent(location.pathname.split('/').pop() || '').toLowerCase();
    if (file !== 'u.html') return;
    var user = new URLSearchParams(location.search).get('u');
    var valid = user === null || user === 'yanto';
    var content = $('#publicContent');
    var empty = $('#publicEmpty');
    if (content) content.hidden = !valid;
    if (empty) empty.hidden = valid;
    var url = $('#publicUrl');
    if (url) url.textContent = 'kolaboo.id/' + file + location.search;
  }

  var TIM_ICON = {
    'Project Manager': '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4M5 4h11l-2 4 2 4H5"/></svg>',
    'UI/UX Designer': '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 1 0 0 18c1.5 0 2-1 1.5-2s0-2 1.5-2h2a3 3 0 0 0 3-3A9 9 0 0 0 12 3z"/><path d="M7.5 11h.01M10 7.5h.01M14.5 7.5h.01"/></svg>',
    'Frontend Developer': '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 8l-5 4 5 4M16 8l5 4-5 4"/></svg>',
    'Backend Developer': '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l9 5-9 5-9-5z"/><path d="M3 13l9 5 9-5"/></svg>',
    'Data Analyst': '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 20v-8M12 20V6M18 20v-12"/></svg>'
  };
  var TIM_ICONS_META = {
    category: '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1"/></svg>',
    duration: '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
    format: '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg>',
    owner: '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-7 8-7s8 3 8 7"/></svg>'
  };
  var DUTIES = ['Mengolah dan membersihkan data proyek', 'Menyusun metrik dan dashboard', 'Menyajikan temuan ke tim'];

  function timRoleClass(role) {
    if (role.indexOf('Project Manager') > -1) return 'y';
    if (role.indexOf('UI/UX') > -1) return 'p';
    if (role.indexOf('Frontend') > -1) return 'b';
    if (role.indexOf('Backend') > -1) return 'g';
    return 'pe';
  }
  function timMember(m) {
    return '<div class="member ' + timRoleClass(m.role) + '"><span class="ric">' + TIM_ICON[m.role] + '</span>' +
      '<span class="av">' + esc(m.ini) + '</span><div class="info"><b>' + esc(m.name) + '</b><span>' + esc(m.role) + '</span></div>' +
      '<span class="badge w hand">' + (m.owner ? '★ Pemilik' : 'Anggota Tim') + '</span></div>';
  }
  function renderTimPage() {
    var cols = $('#timCols');
    if (!cols) return;
    var pageName = decodeURIComponent(location.pathname.split('/').pop() || '').toLowerCase();
    var terkirim = pageName === 'tim-proyek-terkirim.html';
    var code = (location.search.match(/[?&]p=([^&]+)/) || [0, 'umkm'])[1];
    try { code = decodeURIComponent(code); } catch (e) { code = 'umkm'; }
    if (!PROYEK_TIM[code]) code = 'umkm';
    var d = PROYEK_TIM[code];
    var filled = d.members.length + (terkirim ? 1 : 0);
    var total = d.members.length + 1;
    var fill = Math.round(filled / total * 100);
    var sub = $('#timSub'); if (sub) sub.textContent = d.name;
    var url = $('#timUrl'); if (url) url.textContent = 'kolaboo.id/' + code;
    document.title = d.name + ' · Tim Proyek · Kolaboo';

    var members = d.members.map(timMember).join('');
    if (terkirim) {
      members += '<div class="member pe waiting"><span class="ric">' + TIM_ICON['Data Analyst'] + '</span>' +
        '<span class="av">YK</span><div class="info"><b>Yanto Kopling <span class="badge c" style="background:#fff;color:var(--coral-d);font-size:9.5px">Kamu</span></b><span>Data Analyst</span></div>' +
        '<span class="badge hand" style="background:#c5deaa;font-size:13px"><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg> Menunggu</span></div>';
    } else {
      members += '<div class="member empty"><span class="ric">' + TIM_ICON['Data Analyst'] + '</span>' +
        '<span class="av">?</span><div class="info"><b>Posisi Kosong <span class="badge c" style="background:#fff;color:var(--ink);font-size:9.5px">Dibutuhkan Segera</span></b><span>' + esc(d.openRole) + '</span></div>' +
        '<a class="btn primary xs" href="tim-proyek-terkirim.html?p=' + code + '" style="font-size:14px"><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg> Untukmu</a></div>';
    }

    var note = terkirim
      ? '<i class="dotl" style="--c:#9fc27f"></i>Pengajuan gabung berhasil dikirim ke pemilik proyek.'
      : '<i class="dotl" style="--c:var(--coral)"></i>Formasi tim ' + filled + '/' + total + ' masih terbuka. Tinggal ' + (total - filled) + ' peran penentu!';
    var noteStrong = terkirim ? '100% Terisi Lengkap' : fill + '% Terbentuk';

    var meta = [
      { ic: TIM_ICONS_META.category, txt: esc(d.category) },
      { ic: TIM_ICONS_META.duration, txt: esc(d.duration) },
      { ic: TIM_ICONS_META.format, txt: esc(d.format) },
      { ic: TIM_ICONS_META.owner, txt: 'Pemilik: ' + esc(d.owner) }
    ].map(function (m) { return '<span class="xchip">' + m.ic + m.txt + '</span>'; }).join('');

    var skillLabel = terkirim ? 'Keahlian yang Kamu Ajukan:' : 'Keahlian Utama yang Dibutuhkan:';
    var skillState = terkirim ? 'Terverifikasi' : 'Kamu punya';
    var skills = d.skills.map(function (s) {
      return '<div class="member pe" style="margin:0;padding:5px 9px"><div class="info"><b style="font-size:11.5px">' + esc(s) + '</b><span>' + skillState + '</span></div>' +
        '<span class="stat-ok" style="border-radius:50%"><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7"/></svg></span></div>';
    }).join('');

    var actions = terkirim
      ? '<a class="btn primary block" href="proyek.html"><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V4h6v3M3 13h18"/></svg>Lihat Proyek</a>'
      : '<div class="tim-actions"><a class="btn sm block" href="cari.html"><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>Kembali</a>' +
        '<a class="btn primary sm block" href="tim-proyek-terkirim.html?p=' + code + '"><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 3L10 14M21 3l-7 18-4-7-7-4z"/></svg>Ajukan Gabung</a></div>';

    cols.innerHTML =
      '<section class="card" id="teamCard"><span class="tape l"></span>' +
      '<div class="head"><span class="tag">Anggota Tim</span><span class="badge end"' + (terkirim ? ' style="background:#c5deaa"' : '') + '>' +
      (terkirim ? '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7"/></svg> ' : '') +
      filled + ' dari ' + total + (terkirim ? ' Lengkap' : ' Terisi') + '</span></div>' + members +
      '<div class="barnote"><span>' + note + '</span><b>' + noteStrong + '</b></div></section>' +
      '<div class="side"><section class="card"><div class="head" style="margin-bottom:10px"><span class="tag">Proyek</span>' +
      '<span class="badge c end" style="background:#fff;color:var(--coral-d)">' + (terkirim ? 'Tim Lengkap' : 'Mencari Tim') + '</span></div>' +
      '<div class="proj-top"><span>' + esc(d.name) + '</span><span class="small muted">' + filled + '/' + total + ' Anggota</span></div>' +
      '<div class="bar" style="margin-top:8px"><i style="--w:' + fill + '%' + (terkirim ? ';--c:#9fc27f' : '') + '"></i></div>' +
      '<p class="proj-desc">' + esc(d.desc) + '</p><div class="proj-meta">' + meta + '</div></section>' +
      '<section class="card"><div class="head" style="margin-bottom:10px"><span class="tag peach">' + (terkirim ? 'Peranmu' : 'Posisi Kosong') + '</span>' +
      '<span class="small muted end" style="font-weight:700">' + (terkirim ? 'Status: Terkirim' : 'Peran Terbuka') + '</span></div>' +
      '<div class="pr-tile" style="background:var(--cream2);padding:10px 12px"><div class="l">' +
      '<span class="sq" style="background:var(--peach);border-radius:50%;width:34px;height:34px">' + TIM_ICON['Data Analyst'] + '</span>' +
      '<div><b style="font-size:14px">' + esc(d.openRole) + '</b><em style="color:var(--ink-soft)">Kecocokan Sangat Tinggi</em></div></div>' +
      '<div class="ring" style="--p:' + d.pct + ';--s:42px"><span>' + d.pct + '%<small>cocok</small></span></div></div>' +
      '<p class="small" style="font-weight:700;margin:8px 0 6px">' + skillLabel + '</p>' +
      '<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">' + skills + '</div>' +
      '<p class="small duty-title">Tanggung jawabmu</p><ul class="duty-list">' + DUTIES.map(function (x) { return '<li>' + esc(x) + '</li>'; }).join('') + '</ul></section>' +
      '<section class="card" style="background:#fbf6e0"><div class="qcard"><div>' +
      '<span class="badge w" style="font-size:9.5px;margin-bottom:6px"><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="' +
      (terkirim ? 'M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z' : 'M7 18a4 4 0 0 1-.5-8A5.5 5.5 0 0 1 17 8.5 4.5 4.5 0 0 1 17.5 18z') +
      '"/></svg> ' + (terkirim ? 'Sukses Diajukan' : 'Status Formasi') + '</span>' +
      '<p class="quote" style="font-size:20px;margin-top:6px">' + (terkirim ? '“Pengajuan terkirim!”' : '“Timnya hampir lengkap!”') + '</p>' +
      '<p class="small muted" style="margin-top:2px">' + (terkirim ? esc(d.owner) + ' akan meninjau profilmu segera.' : 'Gabung sekarang untuk mulai berkolaborasi.') + '</p>' +
      '</div><span class="qkobo">' + koboSmall() + '</span></div></section>' + actions + '</div>';
  }

  function initMenus() {
    var bar = $('.win-tabs');
    if (!bar) return;
    var win = bar.parentNode;
    var page = decodeURIComponent(location.pathname.split('/').pop() || 'index.html').toLowerCase();
    var layer = document.createElement('div');
    layer.className = 'tab-menus';
    win.insertBefore(layer, bar.nextSibling);

    var entries = [];
    var active = null;
    var closeTimer;
    var lastTouch = false;
    document.addEventListener('pointerdown', function (e) { lastTouch = e.pointerType === 'touch'; }, true);

    function touchMode() {
      return lastTouch || window.innerWidth < 860 || !window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    }
    function itemsOf(menu) { return $$('.tab-menu-item', menu); }
    function focusItem(entry, index) {
      var items = itemsOf(entry.menu);
      if (!items.length) return;
      var i = (index + items.length) % items.length;
      items.forEach(function (it, n) { it.tabIndex = n === i ? 0 : -1; });
      items[i].focus();
    }
    function place(entry) {
      var a = entry.anchor.getBoundingClientRect();
      var w = win.getBoundingClientRect();
      var left = (entry.align === 'right' ? a.right - w.left - win.clientLeft - entry.menu.offsetWidth : a.left - w.left - win.clientLeft);
      var top = a.bottom - w.top - win.clientTop;
      var maxLeft = win.clientWidth - entry.menu.offsetWidth - 8;
      entry.menu.style.left = Math.max(8, Math.min(left, maxLeft)) + 'px';
      entry.menu.style.top = top + 'px';
      entry.menu.style.maxHeight = Math.max(80, win.clientHeight - top - 12) + 'px';
    }
    function close(entry) {
      if (!entry || !entry.open) return;
      entry.open = false;
      entry.trigger.setAttribute('aria-expanded', 'false');
      entry.trigger.classList.remove('is-open');
      entry.menu.classList.remove('open');
      var menu = entry.menu;
      setTimeout(function () { if (!entry.open) menu.hidden = true; }, 200);
      if (active === entry) active = null;
    }
    function closeAll(except) {
      entries.forEach(function (e) { if (e !== except) close(e); });
    }
    function open(entry, focusIndex) {
      clearTimeout(closeTimer);
      if (active && active !== entry) close(active);
      if (entry.onBuild) entry.onBuild(entry.menu);
      entry.open = true;
      active = entry;
      entry.menu.hidden = false;
      entry.trigger.setAttribute('aria-expanded', 'true');
      entry.trigger.classList.add('is-open');
      place(entry);
      requestAnimationFrame(function () {
        if (!entry.open) return;
        entry.menu.classList.add('open');
        place(entry);
        if (focusIndex != null) focusItem(entry, focusIndex);
      });
    }
    function scheduleClose(entry) {
      clearTimeout(closeTimer);
      closeTimer = setTimeout(function () {
        if (entry.trigger.matches(':hover') || entry.menu.matches(':hover')) return;
        close(entry);
      }, 140);
    }
    function menuItem(item) {
      var here = item.href && item.href.toLowerCase() === page;
      return '<a class="tab-menu-item' + (item.danger ? ' danger' : '') + (here ? ' current' : '') + '" role="menuitem" tabindex="-1" href="' + item.href + '"' + (here ? ' aria-current="page"' : '') + '>' + item.label + '</a>';
    }
    function addEntry(cfg) {
      var menu = document.createElement('div');
      menu.className = 'tab-menu ' + (cfg.extraClass || '');
      menu.id = 'dropdown-' + (entries.length + 1);
      menu.hidden = true;
      menu.setAttribute('role', 'menu');
      menu.setAttribute('aria-label', cfg.label);
      if (cfg.onBuild) cfg.onBuild(menu);
      layer.appendChild(menu);
      var entry = {
        trigger: cfg.trigger, menu: menu, open: false, align: cfg.align || 'left',
        anchor: cfg.anchor || cfg.trigger, hover: !!cfg.hover, navigate: !!cfg.navigate, onBuild: cfg.onBuild
      };
      cfg.trigger.setAttribute('aria-haspopup', 'menu');
      cfg.trigger.setAttribute('aria-controls', menu.id);
      cfg.trigger.setAttribute('aria-expanded', 'false');
      if (cfg.trigger.tagName === 'SPAN' || cfg.trigger.tagName === 'BUTTON') {
        if (!cfg.trigger.hasAttribute('role')) cfg.trigger.setAttribute('role', 'button');
        if (!cfg.trigger.hasAttribute('tabindex')) cfg.trigger.tabIndex = 0;
      }
      entries.push(entry);

      if (entry.hover) {
        cfg.trigger.addEventListener('mouseenter', function () { if (!touchMode()) open(entry); });
        cfg.trigger.addEventListener('mouseleave', function () { if (!touchMode()) scheduleClose(entry); });
        menu.addEventListener('mouseenter', function () { clearTimeout(closeTimer); });
        menu.addEventListener('mouseleave', function () { if (!touchMode()) scheduleClose(entry); });
      }
      cfg.trigger.addEventListener('click', function (e) {
        if (entry.hover && !touchMode()) return;
        if (entry.open) {
          close(entry);
          if (!entry.navigate) e.preventDefault();
          return;
        }
        e.preventDefault();
        open(entry);
        closeAll(entry);
      });
      cfg.trigger.addEventListener('keydown', function (e) {
        if ((cfg.trigger.tagName === 'SPAN' || cfg.trigger.tagName === 'BUTTON') && (e.key === 'Enter' || e.key === ' ')) {
          e.preventDefault();
          if (entry.open) { close(entry); cfg.trigger.focus(); }
          else open(entry, 0);
          return;
        }
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
          e.preventDefault(); open(entry, e.key === 'ArrowDown' ? 0 : -1);
        }
      });
      menu.addEventListener('click', function (e) {
        if (e.target.closest('.tab-menu-item')) closeAll();
      });
      menu.addEventListener('keydown', function (e) {
        var items = itemsOf(menu);
        var i = items.indexOf(document.activeElement);
        if (e.key === 'Escape') {
          e.preventDefault(); close(entry); cfg.trigger.focus();
        } else if (e.key === 'ArrowDown') {
          e.preventDefault(); focusItem(entry, i + 1);
        } else if (e.key === 'ArrowUp') {
          e.preventDefault(); focusItem(entry, i - 1);
        } else if (e.key === 'Home') {
          e.preventDefault(); focusItem(entry, 0);
        } else if (e.key === 'End') {
          e.preventDefault(); focusItem(entry, items.length - 1);
        } else if (e.key === 'Tab') {
          close(entry);
        }
      });
      return entry;
    }

    /* tab atas */
    $$('.tab', bar).forEach(function (trigger, index) {
      var name = trigger.textContent.trim();
      var data = TAB_MENUS[name];
      if (!data) return;
      addEntry({
        trigger: trigger, label: name, hover: true, navigate: true,
        onBuild: function (menu) { menu.innerHTML = data.map(menuItem).join(''); }
      });
      var caret = document.createElement('span');
      caret.className = 'tab-caret';
      caret.setAttribute('aria-hidden', 'true');
      caret.textContent = '▾';
      trigger.appendChild(caret);
      trigger.setAttribute('data-tab-index', index);
    });

    function pulseHeart() {
      var h = $('.toolbar .heartbtn'); if (!h) return;
      h.classList.remove('pulse'); void h.offsetWidth; h.classList.add('pulse');
      setTimeout(function () { h.classList.remove('pulse'); }, 750);
    }

    /* dropdown tombol hati (kecuali halaman sebelum login) */
    var heart = $('.toolbar .heartbtn');
    if (heart && page !== 'index.html' && page !== 'daftar.html') {
      addEntry({
        trigger: heart, label: 'Tersimpan', align: 'right', extraClass: 'menu-panel',
        onBuild: function (menu) {
          var fav = readFav();
          var list = fav.length ? fav.slice(0, 3).map(function (f) {
            return '<a class="tab-menu-item fav-item" role="menuitem" tabindex="-1" href="tim-proyek.html"><span>' + esc(f.name) + '</span><b class="fav-pct">' + esc(f.pct == null ? '' : f.pct + '%') + '</b></a>';
          }).join('') : '<div class="menu-empty">' + koboSmall() + '<span>Belum ada favorit. Tandai proyek yang kamu suka!</span></div>';
          menu.innerHTML = '<div class="menu-head">Tersimpan</div>' + list +
            '<div class="menu-foot">' + menuItem({ label: 'Lihat semua proyek cocok', href: 'cari.html' }) + '</div>';
        }
      });
    }

    /* dropdown avatar YK (kecuali avatar kosong) */
    var avatar = $('.toolbar .avatar-btn');
    if (avatar && !avatar.classList.contains('empty')) {
      addEntry({
        trigger: avatar, label: 'Akun Yanto Kopling', align: 'right', extraClass: 'menu-panel',
        onBuild: function (menu) {
          menu.innerHTML = '<div class="menu-user"><span class="avatar-btn">YK</span><span class="user-meta"><b>Yanto Kopling</b><small>Data Analyst</small></span></div>' +
            [
              { label: 'Profil Saya', href: 'profil.html' },
              { label: 'Edit Profil', href: 'profil-skill.html' },
              { label: 'Proyek Saya', href: 'proyek.html' },
              { label: 'Kontak dan Portofolio', href: 'profil-portofolio.html' }
            ].map(menuItem).join('') +
            '<div class="menu-sep" role="separator"></div>' +
            menuItem({ label: 'Keluar', href: 'index.html', danger: true });
        }
      });
    }

    /* tombol hati kecil pada kartu proyek di cari.html */
    if (page === 'cari.html') {
      $$('#plist .pitem').forEach(function (pitem) {
        var name = pitem.getAttribute('data-name') || $('.nm', pitem).textContent.trim();
        var pct = +(pitem.getAttribute('data-m') || 0);
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'fav-btn';
        btn.innerHTML = '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 5.6a5 5 0 0 0-7.1 0L12 7.3l-1.7-1.7a5 5 0 0 0-7.1 7.1l1.7 1.7L12 21.5l7.1-7.1 1.7-1.7a5 5 0 0 0 0-7.1z"/></svg>';
        function sync() {
          var on = readFav().some(function (f) { return f.name === name; });
          btn.classList.toggle('on', on);
          btn.setAttribute('aria-pressed', on ? 'true' : 'false');
          btn.setAttribute('aria-label', (on ? 'Hapus favorit: ' : 'Tandai favorit: ') + name);
          btn.title = on ? 'Hapus dari favorit' : 'Tambahkan ke favorit';
        }
        btn.addEventListener('click', function (e) {
          e.preventDefault(); e.stopPropagation();
          var fav = readFav(), at = -1;
          fav.forEach(function (f, i) { if (f.name === name) at = i; });
          if (at > -1) { fav.splice(at, 1); toast('Dihapus dari favorit'); }
          else { fav.push({ name: name, pct: pct }); toast('Ditambahkan ke favorit'); pulseHeart(); }
          writeFav(fav); sync();
        });
        var go = $('.go', pitem);
        if (go) go.insertBefore(btn, go.firstChild); else pitem.appendChild(btn);
        sync();
      });
    }

    /* tim.html: chip pemilih proyek + keadaan kosong */
    if (page === 'tim.html') {
      var sub = $('.banner .sub');
      var divider = $('.page > .divider');
      var cols = $('.page > .cols');
      if (sub && divider) {
        var chipLabel = document.createElement('b');
        chipLabel.id = 'projChipLabel';
        chipLabel.textContent = TIM_PROYEK[0];
        var chip = document.createElement('button');
        chip.type = 'button';
        chip.className = 'proj-chip';
        chip.appendChild(document.createTextNode('Hasil untuk: '));
        chip.appendChild(chipLabel);
        var arrow = document.createElement('span');
        arrow.className = 'tab-caret';
        arrow.setAttribute('aria-hidden', 'true');
        arrow.textContent = '▾';
        chip.appendChild(arrow);
        divider.parentNode.insertBefore(chip, divider);

        var projectMenu = addEntry({
          trigger: chip, label: 'Pilih proyek', anchor: chip,
          onBuild: function (menu) {
            menu.innerHTML = TIM_PROYEK.map(function (p, i) {
              return '<button type="button" class="tab-menu-item proj-option" role="menuitem" tabindex="-1" data-proyek="' + i + '">' + esc(p) + '</button>';
            }).join('');
          }
        });
        projectMenu.menu.addEventListener('click', function (e) {
          var opt = e.target.closest('.proj-option'); if (!opt) return;
          var p = TIM_PROYEK[+opt.getAttribute('data-proyek')];
          chipLabel.textContent = p;
          sub.textContent = p;
          closeAll();
        });

        var empty = document.createElement('div');
        empty.className = 'card tim-empty';
        empty.hidden = true;
        empty.innerHTML = '<div class="tim-empty-inner">' + koboSmall() +
          '<p>Belum ada tim impian. Buat proyek baru dulu, lalu klik Cari Tim.</p>' +
          '<a class="btn primary" href="proyek-baru.html">Buat Proyek Baru</a></div>';
        divider.parentNode.insertBefore(empty, divider);
        if (/[?&]kosong=1(?:&|$)/.test(location.search) && !readTim()) {
          chip.hidden = true; divider.hidden = true; if (cols) cols.hidden = true;
          empty.hidden = false;
        }
      }
    }

    /* proyek-baru.html: penanda hasil tim sebelum pindah halaman */
    $$('[data-cari-tim]').forEach(function (a) { a.addEventListener('click', writeTim); });

    document.addEventListener('click', function (e) {
      if (!e.target.closest('[aria-haspopup="menu"], .tab-menu')) closeAll();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && active) {
        var trigger = active.trigger;
        closeAll();
        trigger.focus();
      }
    });
    window.addEventListener('resize', function () { closeAll(); });
    bar.addEventListener('scroll', function () { closeAll(); }, { passive: true });
  }
  initMenus();
  initShareModal();
  initPublicProfile();
  renderTimPage();

  /* ---------- elemen yang mengarahkan ke halaman lain ---------- */
  document.addEventListener('click', function (e) {
    var el = e.target.closest('[data-href]');
    if (el && !e.target.closest('a,button.stop')) { location.href = el.getAttribute('data-href'); }
    var soon = e.target.closest('[data-soon]');
    if (soon) { e.preventDefault(); toast(soon.getAttribute('data-soon') || 'Fitur ini aktif setelah backend tersambung'); }
    var cp = e.target.closest('[data-copy]');
    if (cp) {
      e.preventDefault();
      var txt = cp.getAttribute('data-copy');
      try { navigator.clipboard.writeText(txt); } catch (err) {}
      toast('Tersalin: ' + txt);
    }
  });

  /* ---------- form dengan data-go: kirim -> pindah halaman ---------- */
  $$('form[data-go]').forEach(function (f) {
    f.addEventListener('submit', function (e) { e.preventDefault(); location.href = f.getAttribute('data-go'); });
  });

  /* ---------- tampil/sembunyi kata sandi ---------- */
  $$('[data-toggle-pass]').forEach(function (b) {
    b.addEventListener('click', function () {
      var inp = b.parentNode.querySelector('input');
      inp.type = inp.type === 'password' ? 'text' : 'password';
    });
  });

  /* ---------- kekuatan kata sandi ---------- */
  var pw = $('#pw'), meter = $('#meter');
  if (pw && meter) {
    var upd = function () {
      var v = pw.value, s = 0;
      if (v.length >= 8) s++; if (/[A-Z]/.test(v) && /[a-z]/.test(v)) s++; if (/\d/.test(v)) s++; if (/[^A-Za-z0-9]/.test(v)) s++;
      $$('i', meter).forEach(function (i, n) { i.className = n < s ? (s >= 3 ? 'ok' : 'on') : ''; if (n < s) i.classList.add(s >= 3 && n >= 2 ? 'ok' : 'on'); });
    };
    pw.addEventListener('input', upd); upd();
  }

  /* ---------- rating skill (1-5) ---------- */
  function refreshSkillCount() {
    var n = $$('.skill').filter(function (r) { return r.querySelector('.dotrate .on'); }).length;
    var c = $('#skillCount'); if (c) c.textContent = n + ' Skill Tersimpan';
  }
  $$('.dotrate').forEach(function (g) {
    var btns = $$('button', g);
    btns.forEach(function (b, idx) {
      b.addEventListener('click', function () {
        var already = b.classList.contains('on') && (!btns[idx + 1] || !btns[idx + 1].classList.contains('on'));
        btns.forEach(function (x, j) { x.classList.toggle('on', !already && j <= idx); });
        refreshSkillCount();
      });
    });
  });
  refreshSkillCount();

  /* ---------- pilih minat / peran (batas maksimum) ---------- */
  function limited(selector, max, label, onChange) {
    var items = $$(selector); if (!items.length) return;
    items.forEach(function (t) {
      t.addEventListener('click', function () {
        var on = items.filter(function (x) { return x.classList.contains('on'); });
        if (!t.classList.contains('on') && on.length >= max) { toast('Maksimal ' + max + ' ' + label); t.classList.add('shake'); setTimeout(function () { t.classList.remove('shake'); }, 400); return; }
        t.classList.toggle('on');
        onChange && onChange();
      });
    });
  }
  function renderMinat() {
    var m = $$('.tile[data-kind=minat].on'), r = $$('.tile[data-kind=peran].on');
    var box = $('#sumMinat'); if (!box) return;
    var cls = { Web: 'b', 'AI dan ML': 'p', Data: 'pe', 'Bisnis Digital': 'g', Mobile: 'y', Game: 'y', IoT: 'b', 'UI/UX': 'p', 'Keamanan Siber': 'g', Pendidikan: 'pe' };
    box.innerHTML = m.map(function (t) { var n = t.getAttribute('data-name'); return '<span class="xchip ' + (cls[n] || 'g') + '">' + n + ' <i>•</i></span>'; }).join('') || '<span class="muted small">Belum ada minat dipilih</span>';
    $('#cntMinat').textContent = m.length + ' Minat'; $('#cntPeran').textContent = r.length + ' Peran';
    var rb = $('#sumPeran');
    rb.innerHTML = r.map(function (t, i) {
      return '<div class="member ' + t.getAttribute('data-c') + '" style="margin:0"><span class="ric">' + t.getAttribute('data-ic') + '</span><div class="info"><b style="font-size:11.5px">' + t.getAttribute('data-name') + '</b><span>' + (i === 0 ? 'Peran Utama' : 'Peran Kedua') + '</span></div></div>';
    }).join('');
    rb.style.display = 'grid'; rb.style.gridTemplateColumns = '1fr 1fr'; rb.style.gap = '8px';
  }
  limited('.tile[data-kind=minat]', 5, 'minat', renderMinat);
  limited('.tile[data-kind=peran]', 2, 'peran', renderMinat);
  renderMinat();

  /* ---------- toggle sederhana (segmented) ---------- */
  $$('.seg').forEach(function (s) {
    $$('button', s).forEach(function (b) { b.addEventListener('click', function () { $$('button', s).forEach(function (x) { x.classList.remove('on'); }); b.classList.add('on'); }); });
  });

  /* ---------- pengalaman: tambah / hapus proyek ---------- */
  var projList = $('#projList');
  function updProj() {
    var n = $$('.proj', projList).length;
    var c = $('#projCount'); if (c) c.textContent = n;
    var s = $('#expCount'); if (s) s.textContent = n + ' Pengalaman';
    var tl = $('#timeline'); if (tl) {
      tl.innerHTML = $$('.proj', projList).map(function (p) {
        return '<div class="tl" style="--c:' + (p.getAttribute('data-c') || 'var(--blue)') + '"><div class="r"><span>' + p.getAttribute('data-role') + '</span><em>' + p.getAttribute('data-year') + '</em></div><b>' + p.getAttribute('data-name') + '</b></div>';
      }).join('');
    }
  }
  if (projList) {
    projList.addEventListener('click', function (e) {
      var d = e.target.closest('[data-del]'); if (d) { d.closest('.proj').remove(); updProj(); toast('Proyek dihapus'); }
    });
    var save = $('#saveProj');
    save && save.addEventListener('click', function (e) {
      e.preventDefault();
      var name = $('#pName').value.trim(); if (!name) { toast('Isi nama proyek dulu ya'); return; }
      var role = $('#pRole').value, year = $('#pYear').value, skills = $$('#pSkills .ch:not(.add)').map(function (c) { return c.textContent.replace('×', '').trim(); });
      var colorMap = { 'Frontend Developer': '--blue', 'Data Analyst': '--peach', 'Backend Developer': '--green', 'UI/UX Designer': '--pink', 'Project Manager': '--yellow' };
      var cv = colorMap[role] || '--blue';
      var el = document.createElement('div'); el.className = 'proj'; el.setAttribute('data-name', name); el.setAttribute('data-role', role.replace(/ \(.*\)/, '')); el.setAttribute('data-year', year); el.setAttribute('data-c', 'var(' + cv + ')');
      el.innerHTML = '<div class="t"><span class="sq" style="width:22px;height:22px;font-size:12px">◎</span>' + name.replace(/</g, '&lt;') + '<a href="#" class="btn xs" data-del>Hapus</a></div><div class="m"><span class="badge" style="background:var(' + cv + ')">' + role.replace(/ \(.*\)/, '') + '</span><span class="badge w">' + year + '</span></div><div class="m">' + skills.map(function (s) { return '<span class="ch">' + s + '</span>'; }).join('') + '</div>';
      projList.appendChild(el); updProj(); toast('Proyek disimpan'); $('#pName').value = '';
    });
    updProj();
  }
  var addSkill = $('#addSkillBtn');
  addSkill && addSkill.addEventListener('click', function (e) {
    e.preventDefault();
    var v = prompt('Nama skill yang dipakai?'); if (!v) return;
    var s = document.createElement('span'); s.className = 'ch'; s.innerHTML = v.replace(/</g, '&lt;') + ' <b style="cursor:pointer" data-rm>×</b>';
    addSkill.parentNode.insertBefore(s, addSkill);
  });
  document.addEventListener('click', function (e) { var r = e.target.closest('[data-rm]'); if (r) r.parentNode.remove(); });

  /* ---------- cari: filter peran, slider, urutan ---------- */
  var plist = $('#plist');
  if (plist) {
    var range = $('#minMatch'), sort = $('#sortBy');
    var apply = function () {
      var min = +range.value; $('#minLbl').textContent = 'Min. ' + min + '%';
      range.style.setProperty('--v', ((min - 50) / 50 * 100) + '%');
      var roles = $$('#rolePick button.on').map(function (b) { return b.getAttribute('data-r'); });
      var items = $$('.pitem', plist);
      items.sort(function (a, b) {
        var pa = +a.getAttribute('data-m'), pb = +b.getAttribute('data-m');
        return sort.value === 'Paling cocok' ? pb - pa : a.getAttribute('data-name').localeCompare(b.getAttribute('data-name'));
      }).forEach(function (i) { plist.appendChild(i); });
      var shown = 0;
      items.forEach(function (i) {
        var okM = +i.getAttribute('data-m') >= min;
        var need = (i.getAttribute('data-roles') || '').split(',');
        var okR = !roles.length || roles.some(function (r) { return need.indexOf(r) > -1; });
        i.style.display = okM && okR ? '' : 'none'; if (okM && okR) shown++;
      });
      $('#pCount').textContent = shown + ' PROYEK';
    };
    $$('#rolePick button').forEach(function (b) { b.addEventListener('click', function () { b.classList.toggle('on'); apply(); }); });
    range.addEventListener('input', apply); sort.addEventListener('change', apply);
    $('#resetFilter').addEventListener('click', function (e) { e.preventDefault(); $$('#rolePick button').forEach(function (b) { b.classList.toggle('on', b.getAttribute('data-r') === 'da'); }); range.value = 70; sort.value = 'Paling cocok'; apply(); });
    apply();
  }

  /* ---------- proyek saya: filter ---------- */
  var fchips = $$('[data-filter]');
  if (fchips.length) {
    var show = function (f) {
      fchips.forEach(function (c) { c.classList.toggle('on', c.getAttribute('data-filter') === f); });
      $$('[data-st]').forEach(function (el) {
        var st = el.getAttribute('data-st').split(' ');
        el.style.display = (f === 'semua' ? st.indexOf('list') > -1 : st.indexOf(f) > -1) ? '' : 'none';
      });
      var sel = $$('[data-only]'); sel.forEach(function (el) { el.style.display = el.getAttribute('data-only').split(' ').indexOf(f) > -1 ? '' : 'none'; });
      try { history.replaceState(null, '', '#' + f); } catch (e) {}
    };
    fchips.forEach(function (c) { c.addEventListener('click', function () { show(c.getAttribute('data-filter')); }); });
    var filters = ['semua', 'aktif', 'draf', 'selesai'];
    var h = (location.hash || '').replace('#', '');
    if (filters.indexOf(h) < 0) h = (location.pathname.match(/proyek-(aktif|draf|selesai)\.html$/) || [])[1] || 'semua';
    show(filters.indexOf(h) > -1 ? h : 'semua');
    $$('[data-del-draft]').forEach(function (b) { b.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); b.closest('.pitem').remove(); toast('Draf dihapus'); }); });
  }

  /* ---------- proyek baru: pilih peran ---------- */
  var roleRows = $$('.rolereq');
  if (roleRows.length) {
    var recalc = function () {
      var total = 0, list = '';
      roleRows.forEach(function (r) {
        var on = r.querySelector('input[type=checkbox]').checked, n = +r.querySelector('.cnt').textContent;
        r.style.opacity = on ? 1 : .5;
        var li = $('#sum-' + r.getAttribute('data-k')); if (li) { li.style.display = on ? '' : 'none'; li.querySelector('b').textContent = n + 'x'; }
        if (on) total += n;
      });
      $('#totalMember').textContent = total + ' Anggota Tim';
    };
    roleRows.forEach(function (r) {
      var cnt = r.querySelector('.cnt');
      r.querySelectorAll('[data-d]').forEach(function (b) { b.addEventListener('click', function (e) { e.preventDefault(); var v = Math.max(1, Math.min(5, +cnt.textContent + (+b.getAttribute('data-d')))); cnt.textContent = v; recalc(); }); });
      r.querySelector('input').addEventListener('change', recalc);
    });
    recalc();
  }

  /* ---------- undang: pilih anggota ---------- */
  var inv = $$('.invrow input');
  if (inv.length && $('#invCount')) {
    var u = function () { var n = inv.filter(function (i) { return i.checked; }).length; $('#invCount').textContent = n + ' dipilih'; var sb = $('#sendBtn'); if (sb) sb.classList.toggle('disabled', n === 0); };
    inv.forEach(function (i) { i.addEventListener('change', u); });
    var all = $('#pickAll'); all && all.addEventListener('click', function (e) { e.preventDefault(); var every = inv.every(function (i) { return i.checked; }); inv.forEach(function (i) { i.checked = !every; }); u(); });
    var ta = $('#msg'); ta && ta.addEventListener('input', function () { $('#msgCount').textContent = ta.value.length + '/120'; });
    u();
  }

  /* ---------- alasan (Kenapa ...?) ---------- */
  var AL = {
    cherry: { n: 'Cherry', ini: 'JC', role: 'Backend Developer', sem: 5, m: 89, buddy: 'Backend Buddy', before: 72, pts: ['Python dan SQL kuat', 'Pengalaman proyek relevan', 'Portofolio tersedia', 'Melengkapi skill tim'] },
    citra: { n: 'Citra', ini: 'C', role: 'UI/UX Designer', sem: 5, m: 94, buddy: 'Design Buddy', before: 70, pts: ['Figma dan riset pengguna kuat', 'Pengalaman proyek relevan', 'Portofolio tersedia', 'Melengkapi skill tim'] },
    budi: { n: 'Budi', ini: 'B', role: 'Frontend Developer', sem: 5, m: 91, buddy: 'Frontend Buddy', before: 71, pts: ['React dan Tailwind kuat', 'Pengalaman proyek relevan', 'Portofolio tersedia', 'Melengkapi skill tim'] },
    leci: { n: 'Leci', ini: 'K', role: 'Data Analyst', sem: 5, m: 87, buddy: 'Data Buddy', before: 73, pts: ['Python dan SQL kuat', 'Pengalaman proyek relevan', 'Portofolio tersedia', 'Melengkapi skill tim'] },
    shafa: { n: 'Shafa', ini: 'S', role: 'Project Manager', sem: 5, m: 90, buddy: 'Planning Buddy', before: 72, pts: ['Scrum dan roadmap kuat', 'Pengalaman memimpin proyek', 'Portofolio tersedia', 'Melengkapi skill tim'] }
  };
  if ($('#alasanRoot')) {
    var key = (location.search.match(/m=(\w+)/) || [0, 'cherry'])[1]; var d = AL[key] || AL.cherry;
    $$('[data-fill]').forEach(function (el) {
      var k = el.getAttribute('data-fill'), v = { name: d.n, ini: d.ini, role: d.role, sem: 'Sem. ' + d.sem, m: d.m + '%', buddy: d.buddy, before: d.before + '%', plus: '+' + (100 - d.before) + '%', title: 'Kenapa ' + d.n + '?', invite: 'Undang ' + d.n, after: 'Sesudah ' + d.n + ' Masuk' }[k];
      if (v != null) el.textContent = v;
    });
    $$('[data-pt]').forEach(function (el, i) { el.textContent = d.pts[i]; });
    $('#ringM').style.setProperty('--p', d.m); $('#beforeBar').style.setProperty('--w', d.before + '%');
    document.title = 'Kenapa ' + d.n + '? · Kolaboo';
  }

  /* ---------- gating "Lihat Proyek Cocok" di beranda ---------- */
  /* (tautan langsung, tidak perlu JS) */
})();
