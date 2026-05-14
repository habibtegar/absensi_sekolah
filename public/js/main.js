/**
 * File: public/js/main.js
 * Fungsi: Script global — sidebar toggle, flash message, konfirmasi hapus
 */

document.addEventListener('DOMContentLoaded', () => {

  // --------------------------------------------------------
  // 1. SIDEBAR TOGGLE (desktop collapse + mobile overlay)
  // --------------------------------------------------------
  // 1. SIDEBAR TOGGLE (mobile)
  const sb      = document.getElementById('sb');
  const togBtn  = document.getElementById('togBtn');
  const main    = document.getElementById('main');
  const tb      = document.getElementById('tb');
  const overlay = document.getElementById('overlay');

  togBtn?.addEventListener('click', () => {
    if (window.innerWidth > 768) {
      // Desktop: Toggle collapse
      document.body.classList.toggle('collapsed');
    } else {
      // Mobile: Toggle slide-in
      sb?.classList.toggle('open');
      overlay?.classList.toggle('show');
    }
  });

  overlay?.addEventListener('click', () => {
    sb?.classList.remove('open');
    overlay?.classList.remove('show');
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
