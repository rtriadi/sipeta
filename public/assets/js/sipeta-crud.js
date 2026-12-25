/* SIPETA Unified Admin CRUD & Table Controller (Vanilla ES6, CSRF-safe, CSP-compliant) */
(() => {
  'use strict';

  function getCsrfMeta() {
    const nameMeta = document.querySelector('meta[name="csrf-name"]');
    const hashMeta = document.querySelector('meta[name="csrf-token"]');
    return {
      name: nameMeta ? nameMeta.getAttribute('content') : 'csrf_sipeta',
      hash: hashMeta ? hashMeta.getAttribute('content') : '',
    };
  }

  function updateCsrf(json) {
    if (!json || !json.csrf_hash) return;
    const hashMeta = document.querySelector('meta[name="csrf-token"]');
    if (hashMeta) hashMeta.setAttribute('content', json.csrf_hash);
    document.querySelectorAll('input[name="' + (json.csrf_name || getCsrfMeta().name) + '"]').forEach((el) => {
      el.value = json.csrf_hash;
    });
  }

  function showToast(message, variant = 'success') {
    const host = document.getElementById('sipeta-live-alerts');
    if (!host) return;
    const cls = variant === 'danger' ? 'alert-sipeta-danger' : 'alert-sipeta-success';
    const wrapper = document.createElement('div');
    wrapper.className = `alert ${cls} alert-dismissible fade show d-flex align-items-center justify-content-between`;
    wrapper.setAttribute('role', variant === 'danger' ? 'alert' : 'status');

    const text = document.createElement('span');
    text.textContent = message;

    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'btn-close';
    close.setAttribute('data-bs-dismiss', 'alert');
    close.setAttribute('aria-label', 'Tutup pemberitahuan');

    wrapper.append(text, close);
    host.prepend(wrapper);
  }

  // Generic reusable confirmation modal for POST forms across all views (delete, key rotation, etc.)
  const confirmModalEl = document.getElementById('sipeta-confirm-modal');
  const confirmForm = document.getElementById('sipeta-confirm-form');
  const confirmTitleEl = document.getElementById('sipeta-confirm-title');
  const confirmMsgEl = document.getElementById('sipeta-confirm-message');
  const confirmSubmitBtn = document.getElementById('sipeta-confirm-submit');
  let confirmCallback = null;

  if (confirmModalEl && typeof window.bootstrap !== 'undefined') {
    const confirmModal = new window.bootstrap.Modal(confirmModalEl);

    document.addEventListener('click', (e) => {
      const trigger = e.target.closest('[data-confirm-action]');
      if (!trigger) return;
      e.preventDefault();
      confirmCallback = null;
      if (confirmForm) {
        confirmForm.setAttribute('action', trigger.getAttribute('data-confirm-action') || '#');
      }
      if (confirmTitleEl) {
        confirmTitleEl.textContent = trigger.getAttribute('data-confirm-title') || 'Konfirmasi Penghapusan';
      }
      if (confirmMsgEl) {
        confirmMsgEl.textContent = trigger.getAttribute('data-confirm-message') || 'Apakah Anda yakin ingin menghapus data ini?';
      }
      if (confirmSubmitBtn) {
        confirmSubmitBtn.textContent = trigger.getAttribute('data-confirm-label') || 'Ya, Hapus Data';
        confirmSubmitBtn.className = 'btn ' + (trigger.getAttribute('data-confirm-variant') || 'btn-danger');
      }
      confirmModal.show();
    });

    if (confirmForm) {
      confirmForm.addEventListener('submit', (e) => {
        if (typeof confirmCallback === 'function') {
          e.preventDefault();
          const cb = confirmCallback;
          confirmCallback = null;
          confirmModal.hide();
          cb();
        }
      });
    }

    window.sipetaAskConfirm = (message, onConfirm) => {
      confirmCallback = onConfirm;
      if (confirmTitleEl) confirmTitleEl.textContent = 'Konfirmasi Penghapusan';
      if (confirmMsgEl) confirmMsgEl.textContent = message;
      if (confirmSubmitBtn) {
        confirmSubmitBtn.textContent = 'Ya, Hapus Data';
        confirmSubmitBtn.className = 'btn btn-danger';
      }
      confirmModal.show();
    };
  }

  // One-click clipboard copy buttons (e.g., new API key reveal)
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-copy-target]');
    if (!btn) return;
    const targetId = btn.getAttribute('data-copy-target');
    const target = targetId ? document.getElementById(targetId) : null;
    if (!target) return;

    const value = 'value' in target ? target.value : (target.textContent || '');
    try {
      if (navigator.clipboard && navigator.clipboard.writeText) {
        await navigator.clipboard.writeText(value);
      } else if ('select' in target) {
        target.select();
        document.execCommand('copy');
      }
      const prevHtml = btn.innerHTML;
      btn.innerHTML = '<i class="bi bi-check-lg" aria-hidden="true"></i> Tersalin';
      setTimeout(() => { btn.innerHTML = prevHtml; }, 2200);
    } catch {
      showToast('Gagal menyalin otomatis. Silakan salin manual dari kotak teks.', 'danger');
    }
  });

  // Generic Edit Modal Hydrator for detail/master tables (replaces O(N^2) per-row modals)
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-edit-modal]');
    if (!btn) return;
    const modalId = btn.getAttribute('data-edit-modal');
    const modalEl = document.getElementById(modalId);
    if (!modalEl) return;

    const form = modalEl.querySelector('form');
    if (form && btn.dataset.action) {
      form.setAttribute('action', btn.dataset.action);
    }
    const titleEl = modalEl.querySelector('.modal-title');
    if (titleEl && btn.dataset.modalTitle) {
      titleEl.textContent = btn.dataset.modalTitle;
    }
    try {
      const payload = JSON.parse(btn.dataset.record || '{}');
      Object.entries(payload).forEach(([key, val]) => {
        const input = modalEl.querySelector(`[name="${key}"]`);
        if (input) input.value = val ?? '';
      });
    } catch {
      // Ignore malformed data attribute
    }
    if (typeof window.bootstrap !== 'undefined') {
      window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
  });

  // Password show/hide toggle buttons
  document.addEventListener('click', (e) => {
    const toggle = e.target.closest('[data-toggle-password]');
    if (!toggle) return;
    const targetId = toggle.getAttribute('data-toggle-password');
    const input = document.getElementById(targetId);
    if (!input) return;
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    toggle.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
    toggle.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
    const icon = toggle.querySelector('i');
    if (icon) {
      icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
    }
  });

  // Safe image preview without crash when user cancels file picker
  document.addEventListener('change', (e) => {
    const input = e.target.closest('[data-preview-img]');
    if (!input || !input.files || !input.files[0]) return;
    const img = document.getElementById(input.getAttribute('data-preview-img'));
    if (!img) return;
    const reader = new FileReader();
    reader.onload = (ev) => {
      if (ev.target && typeof ev.target.result === 'string') {
        img.src = ev.target.result;
      }
    };
    reader.readAsDataURL(input.files[0]);
  });

  // AJAX Server-Side Table & Single-Modal CRUD Engine
  const crudRoot = document.getElementById('sipeta-crud-app');
  if (!crudRoot) return;

  const endpoint = (crudRoot.dataset.endpoint || '').replace(/\/+$/, '');
  const mode = crudRoot.dataset.mode || 'yearly_link';
  const detailUrlBase = crudRoot.dataset.detailUrl || '';
  const tbody = document.getElementById('crud-tbody');
  const searchInput = document.getElementById('crud-search');
  const pageInfo = document.getElementById('crud-page-info');
  const btnPrev = document.getElementById('crud-prev');
  const btnNext = document.getElementById('crud-next');
  const btnAdd = document.getElementById('crud-add-btn');
  const modalEl = document.getElementById('crud-modal');
  const formEl = document.getElementById('crud-form');
  const modalTitle = document.getElementById('crud-modal-title');
  const formErrors = document.getElementById('crud-form-errors');
  const submitBtn = document.getElementById('crud-submit-btn');

  const modal = modalEl && typeof window.bootstrap !== 'undefined'
    ? new window.bootstrap.Modal(modalEl)
    : null;

  let state = { start: 0, length: 20, total: 0, query: '', editingId: null };

  function clearFormErrors() {
    if (formErrors) {
      formErrors.classList.add('d-none');
      formErrors.innerHTML = '';
    }
    if (formEl) {
      formEl.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
      formEl.querySelectorAll('.invalid-feedback').forEach((el) => { el.textContent = ''; });
    }
  }

  function showFormErrors(message, errors) {
    if (formErrors) {
      formErrors.textContent = message || 'Periksa kembali isian formulir.';
      formErrors.classList.remove('d-none');
    }
    if (errors && typeof errors === 'object' && formEl) {
      Object.entries(errors).forEach(([field, msg]) => {
        const input = formEl.querySelector(`[name="${field}"]`);
        if (input) {
          input.classList.add('is-invalid');
          const fb = input.parentElement ? input.parentElement.querySelector('.invalid-feedback') : null;
          if (fb) fb.textContent = String(msg);
        }
      });
    }
  }

  function createActionCell(row) {
    const td = document.createElement('td');
    td.className = 'text-end text-nowrap';
    const wrap = document.createElement('div');
    wrap.className = 'd-inline-flex gap-1';

    if (detailUrlBase) {
      const a = document.createElement('a');
      a.href = `${detailUrlBase}/${row.id}`;
      a.className = 'btn btn-sm btn-primary';
      a.innerHTML = '<i class="bi bi-folder2-open" aria-hidden="true"></i> Kelola Dokumen';
      wrap.appendChild(a);
    }

    const editBtn = document.createElement('button');
    editBtn.type = 'button';
    editBtn.className = 'btn btn-sm btn-outline-primary';
    editBtn.innerHTML = '<i class="bi bi-pencil-square" aria-hidden="true"></i> Ubah';
    editBtn.addEventListener('click', () => openEdit(row.id));

    const delBtn = document.createElement('button');
    delBtn.type = 'button';
    delBtn.className = 'btn btn-sm btn-danger';
    delBtn.innerHTML = '<i class="bi bi-trash" aria-hidden="true"></i> Hapus';
    delBtn.addEventListener('click', () => requestDelete(row.id));

    wrap.append(editBtn, delBtn);
    td.appendChild(wrap);
    return td;
  }

  function createLinkCell(url, label) {
    const td = document.createElement('td');
    if (url && /^https?:\/\//i.test(url)) {
      const a = document.createElement('a');
      a.href = url;
      a.target = '_blank';
      a.rel = 'noopener noreferrer';
      a.className = 'btn btn-sm btn-outline-primary';
      a.innerHTML = '<i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> ';
      a.append(document.createTextNode(label || 'Buka dokumen'));
      td.appendChild(a);
    } else {
      td.textContent = '-';
    }
    return td;
  }

  function renderRows(rows) {
    if (!tbody) return;
    const colCount = tbody.closest('table').querySelectorAll('thead th').length;
    tbody.innerHTML = '';

    if (!Array.isArray(rows) || rows.length === 0) {
      const tr = document.createElement('tr');
      const td = document.createElement('td');
      td.colSpan = colCount;
      td.className = 'text-center py-4 text-secondary-readable';
      td.textContent = state.query
        ? `Tidak ada data yang cocok dengan pencarian "${state.query}".`
        : 'Belum ada data tersimpan. Klik tombol Tambah Data untuk mulai mengisi.';
      tr.appendChild(td);
      tbody.appendChild(tr);
      return;
    }

    rows.forEach((row, idx) => {
      const tr = document.createElement('tr');
      const noTd = document.createElement('td');
      noTd.textContent = String(state.start + idx + 1);
      tr.appendChild(noTd);

      if (mode === 'yearly_link') {
        const t1 = document.createElement('td'); t1.className = 'fw-semibold'; t1.textContent = String(row.tahun ?? '');
        const t2 = document.createElement('td'); t2.textContent = String(row.nama ?? '');
        tr.append(t1, t2, createLinkCell(row.laporan, `Buka dokumen ${row.tahun ?? ''}`), createActionCell(row));
      } else if (mode === 'yearly_parent') {
        const t1 = document.createElement('td'); t1.className = 'fw-bold tabular-nums'; t1.textContent = String(row.tahun ?? '');
        const tCount = document.createElement('td');
        const cnt = Number(row.doc_count ?? 0);
        const badge = document.createElement('span');
        badge.className = cnt > 0 ? 'badge badge-sipeta-ok tabular-nums' : 'badge badge-sipeta-warn tabular-nums';
        badge.textContent = cnt > 0 ? `${cnt} dokumen` : 'Belum ada dokumen';
        tCount.appendChild(badge);
        const t2 = document.createElement('td'); t2.className = 'small text-secondary-readable'; t2.textContent = String(row.updated_at || row.created_at || '-');
        tr.append(t1, tCount, t2, createActionCell(row));
      } else if (mode === 'keuangan') {
        const t1 = document.createElement('td'); t1.textContent = String(row.semester ?? '');
        const t2 = document.createElement('td'); t2.className = 'fw-semibold'; t2.textContent = String(row.tahun ?? '');
        tr.append(t1, t2, createLinkCell(row.laporan, `Buka ${row.semester ?? ''} ${row.tahun ?? ''}`), createActionCell(row));
      } else if (mode === 'pengaduan') {
        ['bulan', 'tahun', 'jumlah_pengaduan', 'jumlah_tindak_lanjut', 'hakim', 'non_hakim', 'ket'].forEach((k) => {
          const td = document.createElement('td');
          if (['jumlah_pengaduan', 'jumlah_tindak_lanjut', 'hakim', 'non_hakim'].includes(k)) td.className = 'num-col';
          td.textContent = String(row[k] ?? '');
          tr.appendChild(td);
        });
        tr.appendChild(createActionCell(row));
      } else if (mode === 'realisasi_anggaran') {
        ['bulan', 'tahun', 'satuan_kerja', 'k_l', 'unit_organisasi'].forEach((k) => {
          const td = document.createElement('td');
          if (k === 'tahun') td.className = 'fw-semibold';
          td.textContent = String(row[k] ?? '');
          tr.appendChild(td);
        });
        tr.appendChild(createActionCell(row));
      } else if (mode === 'realisasi_pnbp') {
        const t1 = document.createElement('td'); t1.textContent = String(row.semester ?? '');
        const t2 = document.createElement('td'); t2.className = 'fw-semibold'; t2.textContent = String(row.tahun ?? '');
        tr.append(t1, t2, createActionCell(row));
      }

      tbody.appendChild(tr);
    });
  }

  async function loadTable() {
    if (!tbody) return;
    const colCount = tbody.closest('table').querySelectorAll('thead th').length;
    tbody.innerHTML =
      `<tr><td colspan="${colCount}" class="text-center py-4 text-secondary-readable" role="status">` +
      '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Memuat data...</td></tr>';

    const params = new URLSearchParams({
      draw: '1',
      start: String(state.start),
      length: String(state.length),
      q: state.query,
    });

    try {
      const res = await fetch(`${endpoint}/show?${params.toString()}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
      });
      if (res.status === 401) {
        showToast('Sesi login Anda telah berakhir. Silakan masuk kembali.', 'danger');
        return;
      }
      if (!res.ok) throw new Error('Gagal memuat tabel.');
      const json = await res.json();
      updateCsrf(json);
      state.total = Number(json.recordsFiltered || 0);
      renderRows(json.data || []);

      const from = state.total === 0 ? 0 : state.start + 1;
      const to = Math.min(state.start + state.length, state.total);
      if (pageInfo) pageInfo.textContent = `Menampilkan ${from}-${to} dari ${state.total} data`;
      if (btnPrev) btnPrev.disabled = state.start <= 0;
      if (btnNext) btnNext.disabled = state.start + state.length >= state.total;
    } catch {
      tbody.innerHTML =
        `<tr><td colspan="${colCount}" class="text-center py-4 text-danger">` +
        'Gagal memuat data dari server. Muat ulang halaman atau coba lagi.</td></tr>';
    }
  }

  function openAdd() {
    if (!formEl || !modal) return;
    state.editingId = null;
    formEl.reset();
    clearFormErrors();
    const idField = formEl.querySelector('[name="id"]');
    if (idField) idField.value = '';
    if (modalTitle) modalTitle.textContent = 'Tambah Data Baru';
    modal.show();
  }

  async function openEdit(id) {
    if (!formEl || !modal) return;
    state.editingId = id;
    formEl.reset();
    clearFormErrors();
    if (modalTitle) modalTitle.textContent = 'Ubah Data';

    try {
      const res = await fetch(`${endpoint}/edit?id=${encodeURIComponent(String(id))}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
      });
      const json = await res.json();
      updateCsrf(json);
      if (!res.ok || !json.sukses) {
        showToast(json.pesan || 'Gagal mengambil data.', 'danger');
        return;
      }
      const data = json.data || {};
      Object.entries(data).forEach(([k, v]) => {
        const field = formEl.querySelector(`[name="${k}"]`);
        if (field) field.value = v ?? '';
      });
      modal.show();
    } catch {
      showToast('Gagal memuat detail data untuk diubah.', 'danger');
    }
  }

  function requestDelete(id) {
    const exec = async () => {
      const csrf = getCsrfMeta();
      const body = new URLSearchParams({ id: String(id) });
      body.set(csrf.name, csrf.hash);

      try {
        const res = await fetch(`${endpoint}/destroy`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrf.hash,
            Accept: 'application/json',
          },
          body: body.toString(),
        });
        const json = await res.json();
        updateCsrf(json);
        if (!res.ok || !json.sukses) {
          showToast(json.pesan || 'Gagal menghapus data.', 'danger');
          return;
        }
        showToast(json.pesan || 'Data berhasil dihapus.', 'success');
        loadTable();
      } catch {
        showToast('Terjadi kesalahan jaringan saat menghapus data.', 'danger');
      }
    };

    if (typeof window.sipetaAskConfirm === 'function') {
      window.sipetaAskConfirm('Apakah Anda yakin ingin menghapus data ini beserta seluruh detail terkait?', exec);
    } else if (window.confirm('Hapus data ini?')) {
      exec();
    }
  }

  if (btnAdd) btnAdd.addEventListener('click', openAdd);
  if (btnPrev) btnPrev.addEventListener('click', () => { state.start = Math.max(0, state.start - state.length); loadTable(); });
  if (btnNext) btnNext.addEventListener('click', () => { state.start += state.length; loadTable(); });

  if (searchInput) {
    let timer = null;
    searchInput.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(() => {
        state.query = searchInput.value.trim();
        state.start = 0;
        loadTable();
      }, 280);
    });
  }

  if (formEl) {
    formEl.addEventListener('submit', async (e) => {
      e.preventDefault();
      clearFormErrors();

      const csrf = getCsrfMeta();
      const formData = new FormData(formEl);
      formData.set(csrf.name, csrf.hash);

      const url = state.editingId ? `${endpoint}/update` : `${endpoint}/store`;
      const prevLabel = submitBtn ? submitBtn.innerHTML : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Menyimpan...';
      }

      try {
        const res = await fetch(url, {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrf.hash,
            Accept: 'application/json',
          },
          body: formData,
        });
        const json = await res.json();
        updateCsrf(json);

        if (!res.ok || !json.sukses) {
          showFormErrors(json.pesan || 'Gagal menyimpan data.', json.errors || {});
          return;
        }

        if (modal) modal.hide();
        showToast(json.pesan || 'Data berhasil disimpan.', 'success');
        loadTable();
      } catch {
        showFormErrors('Terjadi gangguan koneksi ke server. Silakan coba kembali.', {});
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = prevLabel;
        }
      }
    });
  }

  loadTable();
})();
