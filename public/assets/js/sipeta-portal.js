/* SIPETA Guest Transparency Portal & Embeddable Widget Script (Vanilla ES6, CSP-compliant) */
(() => {
  'use strict';

  const portalRoot = document.getElementById('sipeta-portal');
  if (!portalRoot) return;

  const baseUrl = (portalRoot.dataset.baseUrl || '').replace(/\/+$/, '');
  const selectLaporan = document.getElementById('filter-laporan');
  const inputTahun = document.getElementById('filter-tahun');
  const selectBulan = document.getElementById('filter-bulan');
  const selectSemester = document.getElementById('filter-semester');
  const wrapBulan = document.getElementById('wrap-bulan');
  const wrapSemester = document.getElementById('wrap-semester');
  const yearPillsWrap = document.getElementById('year-pills');
  const resultContainer = document.getElementById('report-result-container');
  const btnCari = document.getElementById('btn-cari-laporan');
  const dirItems = Array.from(document.querySelectorAll('.sipeta-dir-item'));
  const categoryBtns = Array.from(document.querySelectorAll('[data-category-filter]'));

  // Active workspace header elements (Master-Detail Portal)
  const activeTitleEl = document.getElementById('active-report-title');
  const activeCatEl = document.getElementById('active-report-category');
  const activeDescEl = document.getElementById('active-report-desc');
  const activeApiLink = document.getElementById('active-report-api-link');

  // Instant quick search elements
  const quickSearchInput = document.getElementById('portal-quick-search');
  const quickSearchClear = document.getElementById('portal-quick-search-clear');
  const quickSearchKbd = document.getElementById('portal-quick-search-kbd');
  const searchEmptyBox = document.getElementById('portal-search-empty');
  const searchResetBtn = document.getElementById('portal-search-reset');
  const directoryAside = document.getElementById('portal-directory-aside');

  let activeAbort = null;
  let yearsAbort = null;
  let chartLoaded = false;
  let activeCategory = 'all';

  const periodMap = {};
  const metaMap = {};

  if (selectLaporan) {
    Array.from(selectLaporan.options).forEach((opt) => {
      if (opt.value) {
        periodMap[opt.value] = opt.dataset.period || 'year';
        metaMap[opt.value] = {
          title: opt.dataset.fullTitle || opt.textContent.trim(),
          category: opt.dataset.categoryLabel || '',
          description: opt.dataset.description || '',
        };
      }
    });
  }

  dirItems.forEach((btn) => {
    const slug = btn.dataset.slug;
    if (!slug) return;
    if (!periodMap[slug] && btn.dataset.period) {
      periodMap[slug] = btn.dataset.period;
    }
    metaMap[slug] = {
      title: btn.dataset.fullTitle || metaMap[slug]?.title || slug,
      category: btn.dataset.categoryLabel || metaMap[slug]?.category || '',
      description: btn.dataset.description || metaMap[slug]?.description || '',
    };
  });

  function togglePeriodFields(slug) {
    const type = periodMap[slug] || 'year';
    if (wrapBulan) wrapBulan.classList.toggle('d-none', type !== 'year_month');
    if (wrapSemester) wrapSemester.classList.toggle('d-none', type !== 'year_semester');
  }

  function updateWorkspaceHeader(slug) {
    const info = metaMap[slug];
    if (!info) return;
    if (activeTitleEl) activeTitleEl.textContent = info.title;
    if (activeCatEl) activeCatEl.textContent = info.category;
    if (activeDescEl) activeDescEl.textContent = info.description;
    if (activeApiLink) {
      const yr = inputTahun && inputTahun.value.trim() ? `?tahun=${encodeURIComponent(inputTahun.value.trim())}` : '';
      activeApiLink.setAttribute('href', `${baseUrl}/api/v1/${encodeURIComponent(slug)}${yr}`);
    }
  }

  function highlightDirItem(slug) {
    dirItems.forEach((btn) => {
      const selected = btn.dataset.slug === slug;
      btn.classList.toggle('is-selected', selected);
      btn.setAttribute('aria-pressed', selected ? 'true' : 'false');
    });
    updateWorkspaceHeader(slug);
  }

  function renderLoading(label) {
    if (!resultContainer) return;
    resultContainer.innerHTML =
      '<div class="sipeta-skeleton-card" role="status" aria-live="polite">' +
      '<span class="visually-hidden">' + label + '</span>' +
      '<div class="d-flex justify-content-between align-items-center mb-4">' +
      '  <div class="w-50">' +
      '    <div class="sipeta-skeleton-line mb-2" style="width: 72%; height: 18px;"></div>' +
      '    <div class="sipeta-skeleton-line" style="width: 44%; height: 12px;"></div>' +
      '  </div>' +
      '  <div class="sipeta-skeleton-line" style="width: 110px; height: 34px;"></div>' +
      '</div>' +
      '<div class="d-grid gap-3">' +
      '  <div class="sipeta-skeleton-line" style="width: 100%; height: 42px;"></div>' +
      '  <div class="sipeta-skeleton-line" style="width: 100%; height: 42px;"></div>' +
      '  <div class="sipeta-skeleton-line" style="width: 100%; height: 42px;"></div>' +
      '  <div class="sipeta-skeleton-line" style="width: 88%; height: 42px;"></div>' +
      '</div>' +
      '</div>';
  }

  function renderError(message) {
    if (!resultContainer) return;
    resultContainer.innerHTML = '';
    const box = document.createElement('div');
    box.className = 'alert alert-sipeta-danger d-flex flex-wrap justify-content-between align-items-center gap-3 p-3 sipeta-panel-enter';
    box.setAttribute('role', 'alert');

    const msg = document.createElement('div');
    msg.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>';
    msg.append(document.createTextNode(message));

    const retry = document.createElement('button');
    retry.type = 'button';
    retry.className = 'btn btn-sm btn-danger';
    retry.textContent = 'Coba Lagi';
    retry.addEventListener('click', () => loadReport());

    box.append(msg, retry);
    resultContainer.appendChild(box);
  }

  function renderYearPills(years, selectedYear) {
    if (!yearPillsWrap) return;
    yearPillsWrap.innerHTML = '';
    if (!Array.isArray(years) || years.length === 0) {
      const note = document.createElement('span');
      note.className = 'small text-secondary-readable';
      note.textContent = 'Belum ada arsip tahun untuk kategori ini.';
      yearPillsWrap.appendChild(note);
      return;
    }

    years.forEach((yr) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'year-pill' + (String(yr) === String(selectedYear) ? ' active' : '');
      btn.textContent = String(yr);
      btn.setAttribute('aria-pressed', String(yr) === String(selectedYear) ? 'true' : 'false');
      btn.addEventListener('click', () => {
        if (inputTahun) inputTahun.value = String(yr);
        renderYearPills(years, yr);
        if (selectLaporan) updateWorkspaceHeader(selectLaporan.value);
        loadReport();
      });
      yearPillsWrap.appendChild(btn);
    });
  }

  async function loadYearsAndReport(slug, preserveYear = false) {
    if (!slug) return;
    highlightDirItem(slug);
    togglePeriodFields(slug);

    if (yearsAbort) yearsAbort.abort();
    yearsAbort = new AbortController();

    try {
      const res = await fetch(`${baseUrl}/home/years/${encodeURIComponent(slug)}`, {
        headers: { Accept: 'application/json' },
        signal: yearsAbort.signal,
      });
      if (res.ok) {
        const json = await res.json();
        const years = Array.isArray(json.years) ? json.years : [];
        if (!preserveYear && inputTahun && years.length > 0) {
          inputTahun.value = String(years[0]);
        }
        renderYearPills(years, inputTahun ? inputTahun.value : '');
        updateWorkspaceHeader(slug);
      }
    } catch (err) {
      if (err.name === 'AbortError') return;
    }

    await loadReport();
  }

  async function loadReport() {
    if (!selectLaporan || !resultContainer) return;
    const slug = selectLaporan.value;
    if (!slug) {
      resultContainer.innerHTML =
        '<div class="sipeta-card p-4 text-center text-secondary-readable">' +
        'Pilih salah satu jenis laporan di samping untuk menampilkan dokumen transparansi.' +
        '</div>';
      return;
    }

    if (activeAbort) activeAbort.abort();
    activeAbort = new AbortController();

    const params = new URLSearchParams();
    params.set('laporan', slug);
    if (inputTahun && inputTahun.value.trim() !== '') {
      params.set('tahun', inputTahun.value.trim());
    }
    const type = periodMap[slug] || 'year';
    if (type === 'year_month' && selectBulan && selectBulan.value !== '') {
      params.set('bulan', selectBulan.value);
    }
    if (type === 'year_semester' && selectSemester && selectSemester.value !== '') {
      params.set('semester', selectSemester.value);
    }

    updateWorkspaceHeader(slug);
    renderLoading('Memuat dokumen laporan...');

    try {
      const res = await fetch(`${baseUrl}/home/cariData?${params.toString()}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        signal: activeAbort.signal,
      });
      if (!res.ok) {
        throw new Error(`Server mengembalikan status ${res.status}`);
      }
      const html = await res.text();
      resultContainer.innerHTML = '<div class="sipeta-panel-enter">' + html + '</div>';

      // Bind quick year suggestion buttons inside empty state
      resultContainer.querySelectorAll('[data-pick-year]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const picked = btn.getAttribute('data-pick-year');
          if (picked && inputTahun) {
            inputTahun.value = picked;
            loadYearsAndReport(slug, true);
          }
        });
      });
    } catch (err) {
      if (err.name === 'AbortError') return;
      renderError('Gagal memuat data laporan. Periksa koneksi jaringan Anda lalu coba lagi.');
    }
  }

  // Combined Category Filter + Hero Quick Search
  function applyDirectoryFilter() {
    const q = quickSearchInput ? quickSearchInput.value.trim().toLowerCase() : '';
    if (quickSearchClear) quickSearchClear.classList.toggle('d-none', q === '');
    if (quickSearchKbd) quickSearchKbd.classList.toggle('d-none', q !== '');
    if (directoryAside) {
      directoryAside.classList.toggle('d-none', q === '');
    }

    let totalVisible = 0;
    document.querySelectorAll('[data-report-group]').forEach((grp) => {
      const grpKey = grp.getAttribute('data-report-group');
      const groupAllowed = activeCategory === 'all' || grpKey === activeCategory;
      let groupMatches = 0;

      grp.querySelectorAll('.sipeta-dir-item').forEach((item) => {
        const hay = (item.dataset.searchText || item.textContent || '').toLowerCase();
        const match = groupAllowed && (q === '' || hay.includes(q));
        item.classList.toggle('d-none', !match);
        if (match) {
          groupMatches++;
          totalVisible++;
        }
      });

      grp.classList.toggle('d-none', groupMatches === 0);
    });

    if (searchEmptyBox) {
      searchEmptyBox.classList.toggle('d-none', totalVisible > 0);
    }
  }

  categoryBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      activeCategory = btn.getAttribute('data-category-filter') || 'all';
      categoryBtns.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-pressed', active ? 'true' : 'false');
      });
      applyDirectoryFilter();
    });
  });

  if (quickSearchInput) {
    quickSearchInput.addEventListener('input', () => {
      // Ensure Dokumen Transparansi tab is active when searching from Hero
      const laporanTab = document.getElementById('tab-laporan-btn');
      if (laporanTab && !laporanTab.classList.contains('active') && typeof window.bootstrap !== 'undefined') {
        window.bootstrap.Tab.getOrCreateInstance(laporanTab).show();
      }
      applyDirectoryFilter();
    });

    quickSearchInput.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        quickSearchInput.value = '';
        applyDirectoryFilter();
      } else if (e.key === 'Enter') {
        e.preventDefault();
        const firstVisible = dirItems.find((item) => !item.classList.contains('d-none'));
        if (firstVisible) {
          firstVisible.click();
          const ws = document.getElementById('portal-workspace');
          if (ws) ws.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      }
    });
  }

  const resetSearch = () => {
    if (quickSearchInput) quickSearchInput.value = '';
    activeCategory = 'all';
    categoryBtns.forEach((b) => {
      const isAll = b.getAttribute('data-category-filter') === 'all';
      b.classList.toggle('is-active', isAll);
      b.setAttribute('aria-pressed', isAll ? 'true' : 'false');
    });
    applyDirectoryFilter();
    if (quickSearchInput) quickSearchInput.focus();
  };

  if (quickSearchClear) quickSearchClear.addEventListener('click', resetSearch);
  if (searchResetBtn) searchResetBtn.addEventListener('click', resetSearch);

  // Directory Item clicks
  dirItems.forEach((item) => {
    item.addEventListener('click', () => {
      const slug = item.dataset.slug;
      if (!slug || !selectLaporan) return;
      selectLaporan.value = slug;
      if (selectBulan) selectBulan.value = '';
      if (selectSemester) selectSemester.value = '';
      loadYearsAndReport(slug, false);
      if (window.innerWidth < 992) {
        const ws = document.getElementById('portal-workspace');
        if (ws) ws.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  if (selectLaporan) {
    selectLaporan.addEventListener('change', () => {
      if (selectBulan) selectBulan.value = '';
      if (selectSemester) selectSemester.value = '';
      loadYearsAndReport(selectLaporan.value, false);
    });
  }

  if (selectBulan) selectBulan.addEventListener('change', () => loadReport());
  if (selectSemester) selectSemester.addEventListener('change', () => loadReport());
  if (btnCari) btnCari.addEventListener('click', () => loadReport());

  if (inputTahun) {
    let debounceTimer = null;
    inputTahun.addEventListener('input', () => {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(() => {
        if (inputTahun.value.trim().length === 4) loadReport();
      }, 300);
    });
  }

  // Lazy-load Rating Chart only when Rating tab becomes visible
  async function initRatingChart() {
    if (chartLoaded) return;
    const canvas = document.getElementById('rating-chart-canvas');
    if (!canvas || typeof window.Chart === 'undefined') return;
    chartLoaded = true;

    try {
      const res = await fetch(`${baseUrl}/home/getRating`, { headers: { Accept: 'application/json' } });
      if (!res.ok) return;
      const data = await res.json();
      const counts = data.counts || {};
      new window.Chart(canvas.getContext('2d'), {
        type: 'bar',
        data: {
          labels: ['1 Bintang', '2 Bintang', '3 Bintang', '4 Bintang', '5 Bintang'],
          datasets: [{
            label: 'Responden',
            data: [counts[1] || 0, counts[2] || 0, counts[3] || 0, counts[4] || 0, counts[5] || 0],
            backgroundColor: ['#B42318', '#9A5B08', '#6B7872', '#0F6E4A', '#0A3D29'],
            borderRadius: 8,
            maxBarThickness: 42,
          }],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
          },
          scales: {
            x: { grid: { display: false } },
            y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#E8ECE7' } },
          },
        },
      });
    } catch {
      // Distribution bars & table remain accessible even if chart CDN fails
    }
  }

  const ratingTabBtn = document.getElementById('tab-rating-btn');
  if (ratingTabBtn) {
    ratingTabBtn.addEventListener('shown.bs.tab', () => initRatingChart());
    if (ratingTabBtn.classList.contains('active')) {
      initRatingChart();
    }
  }

  // Initial auto-load for default or preselected report
  if (selectLaporan && selectLaporan.value) {
    loadYearsAndReport(selectLaporan.value, Boolean(portalRoot.dataset.preserveYear));
  }
})();
