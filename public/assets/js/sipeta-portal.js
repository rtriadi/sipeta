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
  const reportCards = Array.from(document.querySelectorAll('.sipeta-report-card'));
  const categoryBtns = Array.from(document.querySelectorAll('[data-category-filter]'));

  let activeAbort = null;
  let yearsAbort = null;
  let chartLoaded = false;

  const periodMap = {};
  if (selectLaporan) {
    Array.from(selectLaporan.options).forEach((opt) => {
      if (opt.value) {
        periodMap[opt.value] = opt.dataset.period || 'year';
      }
    });
  }

  function togglePeriodFields(slug) {
    const type = periodMap[slug] || 'year';
    if (wrapBulan) wrapBulan.classList.toggle('d-none', type !== 'year_month');
    if (wrapSemester) wrapSemester.classList.toggle('d-none', type !== 'year_semester');
  }

  function highlightCard(slug) {
    reportCards.forEach((btn) => {
      const selected = btn.dataset.slug === slug;
      btn.classList.toggle('is-selected', selected);
      btn.setAttribute('aria-pressed', selected ? 'true' : 'false');
    });
  }

  function renderLoading(label) {
    if (!resultContainer) return;
    resultContainer.innerHTML =
      '<div class="sipeta-card p-4 text-center" role="status" aria-live="polite">' +
      '<div class="spinner-border text-primary mb-2" aria-hidden="true"></div>' +
      '<p class="mb-0 text-secondary-readable fw-semibold">' + label + '</p>' +
      '</div>';
  }

  function renderError(message) {
    if (!resultContainer) return;
    resultContainer.innerHTML = '';
    const box = document.createElement('div');
    box.className = 'alert alert-sipeta-danger d-flex flex-wrap justify-content-between align-items-center gap-3 p-3';
    box.setAttribute('role', 'alert');

    const msg = document.createElement('div');
    msg.textContent = message;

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
      btn.addEventListener('click', () => {
        if (inputTahun) inputTahun.value = String(yr);
        renderYearPills(years, yr);
        loadReport();
      });
      yearPillsWrap.appendChild(btn);
    });
  }

  async function loadYearsAndReport(slug, preserveYear = false) {
    if (!slug) return;
    highlightCard(slug);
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
        'Pilih salah satu jenis laporan di atas untuk menampilkan dokumen transparansi.' +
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
      resultContainer.innerHTML = html;

      // Bind quick year suggestion buttons inside empty state
      resultContainer.querySelectorAll('[data-pick-year]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const picked = btn.getAttribute('data-pick-year');
          if (picked && inputTahun) {
            inputTahun.value = picked;
            loadReport();
          }
        });
      });
    } catch (err) {
      if (err.name === 'AbortError') return;
      renderError('Gagal memuat data laporan. Periksa koneksi jaringan Anda lalu coba lagi.');
    }
  }

  // Category filter buttons
  categoryBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const cat = btn.getAttribute('data-category-filter');
      categoryBtns.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('btn-primary', active);
        b.classList.toggle('btn-outline-primary', !active);
        b.setAttribute('aria-pressed', active ? 'true' : 'false');
      });
      document.querySelectorAll('[data-report-group]').forEach((grp) => {
        const show = cat === 'all' || grp.getAttribute('data-report-group') === cat;
        grp.classList.toggle('d-none', !show);
      });
    });
  });

  // Report catalog cards
  reportCards.forEach((card) => {
    card.addEventListener('click', () => {
      const slug = card.dataset.slug;
      if (!slug || !selectLaporan) return;
      selectLaporan.value = slug;
      if (selectBulan) selectBulan.value = '';
      if (selectSemester) selectSemester.value = '';
      loadYearsAndReport(slug, false);
      const filterEl = document.getElementById('filter-panel');
      if (filterEl) filterEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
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
          labels: ['1 (Sangat Kurang)', '2 (Kurang)', '3 (Cukup)', '4 (Baik)', '5 (Sangat Baik)'],
          datasets: [{
            label: 'Jumlah Responden',
            data: [counts[1] || 0, counts[2] || 0, counts[3] || 0, counts[4] || 0, counts[5] || 0],
            backgroundColor: ['#B91C1C', '#B45309', '#475569', '#0369A1', '#0F5132'],
            borderRadius: 6,
          }],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
          },
          scales: {
            y: { beginAtZero: true, ticks: { precision: 0 } },
          },
        },
      });
    } catch {
      // Summary table below chart still presents full accessible data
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
