/* SIPETA Motion & Micro-Interaction Engine (Vanilla ES6, GPU-only, CSP-compliant) */
(() => {
  'use strict';

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 1. Subtle Navbar Scroll Elevation
  const navbar = document.querySelector('.sipeta-navbar');
  if (navbar) {
    const syncNavScroll = () => {
      navbar.classList.toggle('is-scrolled', window.scrollY > 8);
    };
    syncNavScroll();
    window.addEventListener('scroll', syncNavScroll, { passive: true });
  }

  // 2. Staggered Reveal on Enter (capped at 8 items per batch for snappy feel)
  const revealEls = Array.from(document.querySelectorAll('[data-reveal]'));
  if (revealEls.length > 0) {
    if (reducedMotion || typeof IntersectionObserver === 'undefined') {
      revealEls.forEach((el) => el.classList.add('is-visible'));
    } else {
      const io = new IntersectionObserver(
        (entries) => {
          let batchIdx = 0;
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const customDelay = el.getAttribute('data-reveal-delay');
            const delay = customDelay !== null ? Number(customDelay) : Math.min(batchIdx, 7) * 38;
            el.style.setProperty('--reveal-delay', `${delay}ms`);
            el.classList.add('is-visible');
            io.unobserve(el);
            batchIdx++;
          });
        },
        { rootMargin: '0px 0px -24px 0px', threshold: 0.04 }
      );
      revealEls.forEach((el) => io.observe(el));
    }
  }

  // 3. Real Metric Count-Up (Hero / KPI counters with real DB numbers only)
  const countEls = Array.from(document.querySelectorAll('[data-countup]'));
  if (countEls.length > 0 && !reducedMotion) {
    countEls.forEach((el) => {
      const target = Number(el.getAttribute('data-countup'));
      const decimals = Number(el.getAttribute('data-decimals') || '0');
      const suffix = el.getAttribute('data-suffix') || '';
      if (!Number.isFinite(target) || target <= 0) return;

      const duration = 560;
      const start = performance.now();
      const formatVal = (val) => {
        if (decimals > 0) return val.toFixed(decimals).replace('.', ',') + suffix;
        return Math.round(val).toLocaleString('id-ID') + suffix;
      };

      const step = (now) => {
        const t = Math.min(1, (now - start) / duration);
        // Ease-out cubic
        const eased = 1 - Math.pow(1 - t, 3);
        el.textContent = formatVal(target * eased);
        if (t < 1) {
          requestAnimationFrame(step);
        } else {
          el.textContent = formatVal(target);
        }
      };
      requestAnimationFrame(step);
    });
  }

  // 4. SVG Radial Progress Ring & Horizontal Distribution Bars
  document.querySelectorAll('[data-radial-progress]').forEach((circle) => {
    const pct = Math.max(0, Math.min(100, Number(circle.getAttribute('data-radial-progress') || 0)));
    const r = Number(circle.getAttribute('r') || 46);
    const circ = 2 * Math.PI * r;
    circle.style.strokeDasharray = `${circ}`;
    if (reducedMotion) {
      circle.style.strokeDashoffset = `${circ * (1 - pct / 100)}`;
      return;
    }
    circle.style.strokeDashoffset = `${circ}`;
    requestAnimationFrame(() => {
      requestAnimationFrame(() => {
        circle.style.strokeDashoffset = `${circ * (1 - pct / 100)}`;
      });
    });
  });

  function animateBars(scope = document) {
    scope.querySelectorAll('[data-bar-fill]').forEach((bar) => {
      const pct = Math.max(0, Math.min(100, Number(bar.getAttribute('data-bar-fill') || 0)));
      if (reducedMotion) {
        bar.style.width = `${pct}%`;
        return;
      }
      requestAnimationFrame(() => {
        bar.style.width = `${pct}%`;
      });
    });
  }
  animateBars();

  // Re-animate distribution bars when Rating tab is revealed
  const ratingTab = document.getElementById('tab-rating-btn');
  if (ratingTab) {
    ratingTab.addEventListener('shown.bs.tab', () => {
      const pane = document.getElementById('pane-rating');
      if (pane) animateBars(pane);
    });
  }

  // 5. Desktop Admin Sidebar Collapse Toggle (Persisted in localStorage)
  const collapseBtn = document.getElementById('sipeta-sidebar-toggle');
  if (collapseBtn) {
    const STORAGE_KEY = 'sipeta_sidebar_collapsed';
    const applyState = (collapsed) => {
      document.body.classList.toggle('sidebar-collapsed', collapsed);
      collapseBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
      collapseBtn.setAttribute('aria-label', collapsed ? 'Perluas bilah samping' : 'Perkecil bilah samping');
      const icon = collapseBtn.querySelector('i');
      if (icon) {
        icon.className = collapsed ? 'bi bi-layout-sidebar' : 'bi bi-layout-sidebar-inset';
      }
    };

    try {
      applyState(localStorage.getItem(STORAGE_KEY) === '1');
    } catch {
      applyState(false);
    }

    collapseBtn.addEventListener('click', () => {
      const next = !document.body.classList.contains('sidebar-collapsed');
      applyState(next);
      try {
        localStorage.setItem(STORAGE_KEY, next ? '1' : '0');
      } catch {
        // Ignore private browsing storage restrictions
      }
    });
  }

  // 6. Interactive 5-Star Rating Picker
  const starPicker = document.querySelector('[data-star-picker]');
  if (starPicker) {
    const labels = {
      1: '1 / 5 : Sangat Kurang',
      2: '2 / 5 : Kurang',
      3: '3 / 5 : Cukup',
      4: '4 / 5 : Baik',
      5: '5 / 5 : Sangat Baik',
    };
    const radios = Array.from(starPicker.querySelectorAll('input[type="radio"]'));
    const buttons = Array.from(starPicker.querySelectorAll('.sipeta-star-btn'));
    const labelEl = document.getElementById('star-picker-label');

    const getSelected = () => {
      const checked = radios.find((r) => r.checked);
      return checked ? Number(checked.value) : 0;
    };

    const paint = (score, activePick = 0) => {
      buttons.forEach((btn) => {
        const val = Number(btn.getAttribute('data-star-val') || 0);
        const lit = val <= score;
        btn.classList.toggle('is-lit', lit);
        btn.classList.toggle('is-active-pick', activePick > 0 && val === activePick);
        const icon = btn.querySelector('i');
        if (icon) {
          icon.className = lit ? 'bi bi-star-fill' : 'bi bi-star';
        }
      });
      if (labelEl) {
        labelEl.textContent = score > 0 ? (labels[score] || '') : 'Pilih 1 sampai 5 bintang';
      }
    };

    paint(getSelected());

    radios.forEach((radio) => {
      radio.addEventListener('change', () => {
        const val = Number(radio.value);
        paint(val, val);
      });
    });

    buttons.forEach((btn) => {
      btn.addEventListener('mouseenter', () => {
        paint(Number(btn.getAttribute('data-star-val') || 0));
      });
    });

    starPicker.addEventListener('mouseleave', () => {
      paint(getSelected());
    });
  }

  // 7. Monitoring Page Status Filter Chips
  const statusBtns = Array.from(document.querySelectorAll('[data-status-filter]'));
  const monitoringRows = Array.from(document.querySelectorAll('#monitoring-tbody tr[data-row-status]'));
  const monitoringEmptyRow = document.getElementById('monitoring-filter-empty');
  if (statusBtns.length > 0 && monitoringRows.length > 0) {
    statusBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = btn.getAttribute('data-status-filter') || 'all';
        statusBtns.forEach((b) => {
          const active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        let visible = 0;
        monitoringRows.forEach((row) => {
          const match = target === 'all' || row.getAttribute('data-row-status') === target;
          row.classList.toggle('d-none', !match);
          if (match) visible++;
        });
        if (monitoringEmptyRow) {
          monitoringEmptyRow.classList.toggle('d-none', visible > 0);
        }
      });
    });
  }

  // 8. API Docs Quick Filter Search
  const apiSearch = document.getElementById('api-docs-search');
  if (apiSearch) {
    const rows = Array.from(document.querySelectorAll('#api-docs-tbody tr[data-endpoint-row]'));
    const emptyRow = document.getElementById('api-docs-empty');
    apiSearch.addEventListener('input', () => {
      const q = apiSearch.value.trim().toLowerCase();
      let shown = 0;
      rows.forEach((row) => {
        const hay = (row.getAttribute('data-endpoint-row') || '').toLowerCase();
        const ok = q === '' || hay.includes(q);
        row.classList.toggle('d-none', !ok);
        if (ok) shown++;
      });
      if (emptyRow) emptyRow.classList.toggle('d-none', shown > 0);
    });
  }

  // 9. Keyboard "/" Shortcut for Portal Quick Search
  const quickSearch = document.getElementById('portal-quick-search');
  if (quickSearch) {
    document.addEventListener('keydown', (e) => {
      if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) return;
      const tag = (document.activeElement && document.activeElement.tagName || '').toLowerCase();
      if (tag === 'input' || tag === 'textarea' || tag === 'select') return;
      e.preventDefault();
      quickSearch.focus();
    });
  }
})();

