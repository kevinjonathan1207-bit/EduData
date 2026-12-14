/**
 * EduData – interaksi UI.
 * Data, login, dan CRUD sekarang diproses PHP + MySQL,
 * jadi file ini hanya menangani hal di sisi browser.
 */
(() => {
  'use strict';

  // ---------- Toast notifikasi ----------
  function showToast(message, success = false) {
    const el = document.getElementById('app-toast');
    if (!el || !message) return;
    el.classList.toggle('toast-success', success);
    el.querySelector('.toast-body').textContent = message;
    if (window.bootstrap?.Toast) bootstrap.Toast.getOrCreateInstance(el, { delay: 2600 }).show();
    else { el.classList.add('show'); setTimeout(() => el.classList.remove('show'), 2600); }
  }

  // Pesan dari PHP (setFlash) dibaca dari atribut data-flash-* di footer.php
  function setupFlash() {
    const el = document.getElementById('app-toast');
    if (el?.dataset.flashMessage) showToast(el.dataset.flashMessage, el.dataset.flashType === 'success');
  }

  // ---------- Tampilkan / sembunyikan kata sandi ----------
  function setupToggle() {
    document.querySelectorAll('[data-toggle-password]').forEach((button) => button.addEventListener('click', () => {
      const input = document.getElementById(button.dataset.togglePassword);
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
      button.setAttribute('aria-label', input.type === 'password' ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
    }));
  }

  // ---------- Validasi form (login & form mahasiswa) ----------
  // Form dengan atribut novalidate dicek dulu di browser; jika valid baru dikirim ke PHP.
  function setupValidation() {
    document.querySelectorAll('form[novalidate]').forEach((form) => {
      form.addEventListener('submit', (event) => {
        form.querySelectorAll('input:not([type="password"]):not([type="hidden"]), textarea')
          .forEach((field) => { field.value = field.value.trim(); });

        form.classList.add('was-validated');
        if (!form.checkValidity()) {
          event.preventDefault();
          form.querySelector(':invalid')?.focus();
          return;
        }
        // Cegah klik ganda saat data sedang dikirim
        const submit = form.querySelector('[type="submit"]');
        if (submit) submit.disabled = true;
      });

      // Hapus tanda error dari PHP (class is-invalid) begitu field diperbaiki
      form.querySelectorAll('.is-invalid').forEach((field) => {
        const clear = () => field.classList.remove('is-invalid');
        field.addEventListener('input', clear);
        field.addEventListener('change', clear);
      });
    });

    // NIM hanya menerima angka
    document.querySelectorAll('[data-digits-only]').forEach((input) => {
      input.addEventListener('input', () => { input.value = input.value.replace(/\D/g, ''); });
    });
  }

  // ---------- Konfirmasi hapus ----------
  // <form ... data-confirm-delete="Nama Mahasiswa"> di students/index.php
  function setupDeleteConfirm() {
    document.querySelectorAll('form[data-confirm-delete]').forEach((form) => {
      form.addEventListener('submit', (event) => {
        const name = form.dataset.confirmDelete;
        if (!window.confirm(`Hapus data ${name}? Tindakan ini tidak dapat dibatalkan.`)) event.preventDefault();
      });
    });
  }

  // ---------- Menu sidebar di mobile ----------
  function setupNavigation() {
    const sidebar = document.getElementById('sidebar');
    const menu = document.querySelector('[data-menu]');
    if (!sidebar || !menu) return;
    menu.addEventListener('click', (event) => {
      event.stopPropagation();
      sidebar.classList.toggle('open');
    });
    // Tutup sidebar saat klik di luar sidebar
    document.addEventListener('click', (event) => {
      if (sidebar.classList.contains('open') && !sidebar.contains(event.target)) sidebar.classList.remove('open');
    });
  }

  // ---------- Pencarian ----------
  // Saat kolom cari dikosongkan (ikon ×), langsung tampilkan semua data lagi
  function setupSearch() {
    const search = document.getElementById('student-search');
    if (!search) return;
    search.addEventListener('search', () => {
      if (search.value === '' && new URLSearchParams(location.search).has('q')) search.form?.submit();
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    setupFlash();
    setupToggle();
    setupValidation();
    setupDeleteConfirm();
    setupNavigation();
    setupSearch();
  });
})();
