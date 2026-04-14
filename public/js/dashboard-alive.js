/**
 * dashboard-alive.js
 * Efek interaktif untuk semua dashboard AMS.
 * Tidak mengubah struktur HTML – hanya menambah CSS class & listener.
 */
(function () {
  'use strict';

  /* ─────────────────────────────────────────────
     1. COUNTER ANIMASI
     Angka pada stat card di-count-up dari 0
  ───────────────────────────────────────────── */
  function animateCounter(el) {
    const raw = el.textContent.trim();
    const num = parseFloat(raw.replace(/[^0-9.]/g, ''));
    if (isNaN(num) || num === 0) return;

    const isDecimal = raw.includes('.');
    const decimalPlaces = isDecimal ? (raw.split('.')[1] || '').length : 0;
    const duration = 900;
    const start = performance.now();

    function tick(now) {
      const elapsed = now - start;
      const progress = Math.min(elapsed / duration, 1);
      // ease-out cubic
      const eased = 1 - Math.pow(1 - progress, 3);
      const current = num * eased;
      el.textContent = isDecimal
        ? current.toFixed(decimalPlaces)
        : Math.floor(current).toString();
      if (progress < 1) requestAnimationFrame(tick);
      else el.textContent = raw; // restore original (may have suffix)
    }
    requestAnimationFrame(tick);
  }

  /* Jalankan counter pada semua elemen angka besar */
  function initCounters() {
    // Target: angka besar di stat cards (text-2xl, text-3xl, text-4xl, text-5xl)
    const selectors = [
      '.text-3xl.font-bold',
      '.text-2xl.font-bold',
      '.text-4xl.font-bold',
      '.text-5xl.font-bold',
    ];
    selectors.forEach(sel => {
      document.querySelectorAll(sel).forEach(el => {
        // Hanya angka murni atau dengan slash (misal "5/5")
        if (/^\d+(\.\d+)?(\/\d+)?$/.test(el.textContent.trim())) {
          // Counter hanya untuk angka tanpa slash
          if (!el.textContent.includes('/')) {
            // Jangan jalan dua kali
            if (!el.dataset.aliveCounter) {
              el.dataset.aliveCounter = '1';
              animateCounter(el);
            }
          }
        }
      });
    });
  }

  /* ─────────────────────────────────────────────
     2. HOVER LIFT – STAT CARDS
     Kartu terangkat & ada shadow saat hover
  ───────────────────────────────────────────── */
  function initCardHover() {
    const cards = document.querySelectorAll(
      '.bg-white.rounded-lg.border, .bg-white.rounded-xl.border, .bg-white.rounded-xl.shadow-sm'
    );
    cards.forEach(card => {
      if (card.dataset.aliveCard) return;
      card.dataset.aliveCard = '1';

      // Tambah transition base
      card.style.transition = 'transform 0.22s cubic-bezier(.34,1.56,.64,1), box-shadow 0.22s ease';
      card.style.willChange = 'transform';

      card.addEventListener('mouseenter', () => {
        card.style.transform = 'translateY(-4px) scale(1.012)';
        card.style.boxShadow = '0 12px 32px rgba(0,43,106,0.13)';
        card.style.zIndex = '2';
      });
      card.addEventListener('mouseleave', () => {
        card.style.transform = '';
        card.style.boxShadow = '';
        card.style.zIndex = '';
      });
    });
  }

  /* ─────────────────────────────────────────────
     3. PROGRESS BAR ANIMASI
     Semua progress bar & bar chart di-animate masuk dari 0
  ───────────────────────────────────────────── */
  function initProgressBars() {
    // target: elemen yang punya inline width: X%
    const bars = document.querySelectorAll('[style*="width:"], [style*="width: "]');
    bars.forEach(bar => {
      if (bar.dataset.aliveBar) return;
      // Hanya h-* (bar tipis) atau elemen progress
      if (!bar.classList.contains('h-2') &&
          !bar.classList.contains('h-1') &&
          !bar.classList.contains('h-3') &&
          !bar.classList.contains('h-4') &&
          !bar.classList.contains('h-5') &&
          !bar.classList.contains('h-6') &&
          !bar.classList.contains('h-full') &&
          !bar.classList.contains('rounded-full')) return;

      bar.dataset.aliveBar = '1';
      const target = bar.style.width;
      bar.style.width = '0%';
      bar.style.transition = 'width 0s';

      // Tunda supaya DOM settle dulu
      setTimeout(() => {
        bar.style.transition = 'width 1.1s cubic-bezier(.22,1,.36,1)';
        bar.style.width = target;
      }, 150);
    });
  }

  /* ─────────────────────────────────────────────
     4. SPOTLIGHT / GLOW CURSOR
     Saat kursor di atas card, ada cahaya mengikuti kursor
  ───────────────────────────────────────────── */
  function initSpotlight() {
    const spotlight = document.createElement('div');
    spotlight.id = 'ams-spotlight';
    Object.assign(spotlight.style, {
      position: 'fixed',
      pointerEvents: 'none',
      zIndex: '9999',
      width: '260px',
      height: '260px',
      borderRadius: '50%',
      background: 'radial-gradient(circle, rgba(0,87,200,0.07) 0%, transparent 70%)',
      transform: 'translate(-50%,-50%)',
      transition: 'opacity 0.3s',
      opacity: '0',
    });
    document.body.appendChild(spotlight);

    let isOverCard = false;

    document.addEventListener('mousemove', e => {
      spotlight.style.left = e.clientX + 'px';
      spotlight.style.top  = e.clientY + 'px';
    });

    document.addEventListener('mouseover', e => {
      const card = e.target.closest(
        '.bg-white.rounded-xl, .bg-white.rounded-lg'
      );
      if (card) {
        spotlight.style.opacity = '1';
        isOverCard = true;
      }
    });

    document.addEventListener('mouseout', e => {
      const card = e.target.closest(
        '.bg-white.rounded-xl, .bg-white.rounded-lg'
      );
      if (card) {
        spotlight.style.opacity = '0';
        isOverCard = false;
      }
    });
  }

  /* ─────────────────────────────────────────────
     5. PULSE RING – ICON CIRCLE di stat cards
     Lingkaran icon berdenyut saat hover card
  ───────────────────────────────────────────── */
  function initPulseRings() {
    // Target: lingkaran icon (w-12 h-12 rounded-full)
    const iconCircles = document.querySelectorAll(
      '.w-12.h-12.rounded-full, .w-10.h-10.rounded-full'
    );
    iconCircles.forEach(circle => {
      if (circle.dataset.alivePulse) return;
      circle.dataset.alivePulse = '1';

      // Buat ring element
      const ring = document.createElement('span');
      Object.assign(ring.style, {
        position: 'absolute',
        inset: '-4px',
        borderRadius: '50%',
        border: '2px solid rgba(0,87,200,0.3)',
        opacity: '0',
        transform: 'scale(1)',
        transition: 'all 0.4s ease',
        pointerEvents: 'none',
      });
      circle.style.position = 'relative';
      circle.appendChild(ring);

      const card = circle.closest('.bg-white');
      if (card) {
        card.addEventListener('mouseenter', () => {
          ring.style.opacity = '1';
          ring.style.transform = 'scale(1.15)';
        });
        card.addEventListener('mouseleave', () => {
          ring.style.opacity = '0';
          ring.style.transform = 'scale(1)';
        });
      }
    });
  }

  /* ─────────────────────────────────────────────
     6. FADE-IN STAGGER – section rows
     Setiap card muncul berurutan saat halaman load
  ───────────────────────────────────────────── */
  function initFadeIn() {
    // Semua row / grid child langsung
    const children = document.querySelectorAll(
      '.grid > div, .space-y-6 > div, .space-y-4 > div'
    );
    children.forEach((el, i) => {
      if (el.dataset.aliveFade) return;
      el.dataset.aliveFade = '1';
      el.style.opacity = '0';
      el.style.transform = 'translateY(16px)';
      el.style.transition = `opacity 0.45s ease ${i * 55}ms, transform 0.45s ease ${i * 55}ms`;

      // Masuk viewport → tampil
      const io = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
            io.disconnect();
          }
        });
      }, { threshold: 0.05 });
      io.observe(el);
    });
  }

  /* ─────────────────────────────────────────────
     7. RIPPLE EFFECT – tombol/link aksi
     Klik tombol ada riak air
  ───────────────────────────────────────────── */
  function initRipple() {
    document.addEventListener('click', e => {
      const btn = e.target.closest('button, a.btn, [class*="bg-[#002b6a]"], [class*="bg-blue"], [class*="bg-green"]');
      if (!btn) return;

      // Jangan double-ripple
      if (btn.querySelector('.ams-ripple-container')) return;

      const container = document.createElement('span');
      container.className = 'ams-ripple-container';
      Object.assign(container.style, {
        position: 'absolute',
        inset: '0',
        overflow: 'hidden',
        borderRadius: 'inherit',
        pointerEvents: 'none',
      });

      // Pastikan btn posisinya relative
      const prevPos = getComputedStyle(btn).position;
      if (prevPos === 'static') btn.style.position = 'relative';

      const rect  = btn.getBoundingClientRect();
      const size  = Math.max(rect.width, rect.height) * 2;
      const x     = e.clientX - rect.left - size / 2;
      const y     = e.clientY - rect.top  - size / 2;

      const ripple = document.createElement('span');
      Object.assign(ripple.style, {
        position: 'absolute',
        width: size + 'px',
        height: size + 'px',
        left: x + 'px',
        top: y + 'px',
        borderRadius: '50%',
        background: 'rgba(255,255,255,0.25)',
        transform: 'scale(0)',
        animation: 'amsRipple 0.55s linear forwards',
        pointerEvents: 'none',
      });

      container.appendChild(ripple);
      btn.appendChild(container);
      setTimeout(() => container.remove(), 650);
    });
  }

  /* ─────────────────────────────────────────────
     8. TABEL ROW HIGHLIGHT
     Baris tabel berubah warna smooth saat hover
  ───────────────────────────────────────────── */
  function initTableRows() {
    document.querySelectorAll('tbody tr').forEach(row => {
      if (row.dataset.aliveRow) return;
      row.dataset.aliveRow = '1';
      row.style.transition = 'background 0.15s ease';
    });
  }

  /* ─────────────────────────────────────────────
     9. FASE BADGE PULSE
     Badge fase aktif (lingkaran nomor biru) berdenyut pelan
  ───────────────────────────────────────────── */
  function initFasePulse() {
    // Target: lingkaran fase (w-10 h-10 bg-blue-600 rounded-full)
    document.querySelectorAll('.bg-blue-600.rounded-full, .bg-blue-500.rounded-full').forEach(el => {
      if (el.dataset.aliveFasePulse) return;
      el.dataset.aliveFasePulse = '1';
      el.style.animation = 'amsFasePulse 2.4s ease-in-out infinite';
    });
  }

  /* ─────────────────────────────────────────────
     10. PODIUM BOUNCE (supervisor dashboard)
     Blok podium muncul dengan bounce
  ───────────────────────────────────────────── */
  function initPodiumBounce() {
    // Podium block biasanya .rounded-t-lg dengan gradient kuning/abu
    document.querySelectorAll('[style*="gradient(to top"]').forEach((el, i) => {
      if (el.dataset.alivePodium) return;
      el.dataset.alivePodium = '1';
      el.style.transformOrigin = 'bottom center';
      el.style.animation = `amsPodiumIn 0.6s cubic-bezier(.34,1.56,.64,1) ${i * 100 + 200}ms both`;
    });
  }

  /* ─────────────────────────────────────────────
     INJECT KEYFRAMES ke <head>
  ───────────────────────────────────────────── */
  function injectStyles() {
    if (document.getElementById('ams-alive-styles')) return;
    const style = document.createElement('style');
    style.id = 'ams-alive-styles';
    style.textContent = `
      @keyframes amsRipple {
        to { transform: scale(1); opacity: 0; }
      }
      @keyframes amsFasePulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(37,99,235,0.5); }
        50%       { box-shadow: 0 0 0 10px rgba(37,99,235,0); }
      }
      @keyframes amsPodiumIn {
        from { transform: scaleY(0.2); opacity: 0; }
        to   { transform: scaleY(1);   opacity: 1; }
      }
      @keyframes amsFloat {
        0%, 100% { transform: translateY(0); }
        50%       { transform: translateY(-5px); }
      }

      /* Medal float di podium */
      [style*="gradient(135deg, #fbbf24"] { animation: amsFloat 3s ease-in-out infinite; }

      /* Stat card icon shake saat hover parent */
      .bg-white:hover .w-12.h-12 svg,
      .bg-white:hover .w-10.h-10 svg {
        transition: transform 0.3s cubic-bezier(.34,1.56,.64,1);
        transform: scale(1.2) rotate(-5deg);
      }

      /* Smooth border glow saat card hover */
      .bg-white.rounded-xl:hover,
      .bg-white.rounded-lg:hover {
        border-color: rgba(0,87,200,0.25) !important;
      }

      /* Checklist item slide-in */
      .space-y-3 > div {
        transition: background 0.2s ease, transform 0.2s ease;
      }
      .space-y-3 > div:hover {
        transform: translateX(4px);
      }

      /* Bobot badge scale hover (supervisor) */
      .grid [class*="rounded-xl"]:hover {
        transform: scale(1.06);
        transition: transform 0.22s cubic-bezier(.34,1.56,.64,1) !important;
      }
    `;
    document.head.appendChild(style);
  }

  /* ─────────────────────────────────────────────
     INIT SEMUA
  ───────────────────────────────────────────── */
  function init() {
    injectStyles();
    initCounters();
    initCardHover();
    initProgressBars();
    initSpotlight();
    initPulseRings();
    initFadeIn();
    initRipple();
    initTableRows();
    initFasePulse();
    initPodiumBounce();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();
