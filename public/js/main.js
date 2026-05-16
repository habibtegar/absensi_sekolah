/**
 * File: public/js/main.js
 * Fungsi: Script global — sidebar toggle, flash message, konfirmasi hapus
 */

document.addEventListener('DOMContentLoaded', () => {

  // --------------------------------------------------------
  // 1. SIDEBAR TOGGLE (desktop collapse + mobile overlay)
  // --------------------------------------------------------
  const sb      = document.getElementById('sb');
  const togBtn  = document.getElementById('togBtn');
  const main    = document.getElementById('main');
  const tb      = document.getElementById('tb');
  const overlays = document.querySelectorAll('#overlay');

  // Anti double-trigger (biar hamburger ga perlu ditekan berkali-kali)
  let lastToggleAt = 0;
  const TOGGLE_LOCK_MS = 250;

  // Catatan:
  // Jangan pasang handler langsung ke #togBtn (click/touch/pointer) karena bisa memicu toggle ganda
  // di beberapa device. Kita pakai 1 jalur saja: delegated handler di document.



  function setOverlay(show) {
    overlays.forEach(o => {
      if (!o) return;
      o.classList.toggle('show', !!show);
    });
  }

  // Safety: pastikan overlay & sidebar tidak "nyangkut" saat pertama load
  // (ini bisa membuat hamburger terlihat tapi tidak bisa di-tap karena tertutup overlay).
  setOverlay(false);
  sb?.classList.remove('open');

  const openSidebar = () => {
    if (!sb) return;
    sb.classList.add('open');
    setOverlay(true);
  };

  const closeSidebar = () => {
    if (!sb) return;
    sb.classList.remove('open');
    setOverlay(false);
  };

  // Delegated pointer handler (lebih stabil untuk mobile/touch)
  document.addEventListener('pointerup', (e) => {
    if (!togBtn) return;

    const btn = e.target && e.target.closest ? e.target.closest('#togBtn') : null;
    if (!btn) return;

    // lock supaya 1 gesture cuma 1 toggle
    const now = Date.now();
    if (now - lastToggleAt < TOGGLE_LOCK_MS) return;
    lastToggleAt = now;

    e.preventDefault();
    e.stopPropagation();

    if (window.innerWidth > 991.98) {
      document.body.classList.toggle('collapsed');
      return;
    }

    const isOpen = !!sb?.classList.contains('open');
    if (isOpen) closeSidebar();
    else openSidebar();
  });




  overlays.forEach(o => {
    o?.addEventListener('click', () => {
      sb?.classList.remove('open');
      setOverlay(false);
    });
  });


  // --------------------------------------------------------
  // 2. KONFIRMASI HAPUS
  // Tambahkan data-confirm="Pesan konfirmasi" di tombol/link
  // --------------------------------------------------------
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
      const msg = el.getAttribute('data-confirm') || 'Yakin ingin menghapus data ini?';
      if (!confirm(msg)) e.preventDefault();
    });
  });

  // --------------------------------------------------------
  // 3. AUTO-HIDE FLASH MESSAGE setelah 4 detik
  // --------------------------------------------------------
  document.querySelectorAll('.flash-msg').forEach(el => {
    setTimeout(() => {
      el.style.transition = 'opacity .4s, transform .4s';
      el.style.opacity    = '0';
      el.style.transform  = 'translateY(-8px)';
      setTimeout(() => el.remove(), 400);
    }, 4000);
  });

  // --------------------------------------------------------
  // 4. AKTIFKAN TOOLTIP Bootstrap
  // --------------------------------------------------------
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
    new bootstrap.Tooltip(el, { trigger: 'hover' });
  });

  // --------------------------------------------------------
  // 5. HIGHLIGHT baris tabel yang dipilih
  // --------------------------------------------------------
  document.querySelectorAll('.table tbody tr').forEach(row => {
    row.addEventListener('click', function () {
      document.querySelectorAll('.table tbody tr').forEach(r => r.classList.remove('table-active'));
      this.classList.add('table-active');
    });
  });

});
