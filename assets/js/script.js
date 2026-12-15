// Interaksi browser untuk formulir, navigasi, pencarian, dan notifikasi.
(() => {
  'use strict';

  function showToast(message, success = false) {
    const el = document.getElementById('app-toast');
    if (!el || !message) return;
    el.classList.toggle('toast-success', success);
    el.querySelector('.toast-body').textContent = message;
    if (window.bootstrap?.Toast) bootstrap.Toast.getOrCreateInstance(el, { delay: 2600 }).show();
    else { el.classList.add('show'); setTimeout(() => el.classList.remove('show'), 2600); }
  }

  function setupFlash() {
    const el = document.getElementById('app-toast');
    if (el?.dataset.flashMessage) showToast(el.dataset.flashMessage, el.dataset.flashType === 'success');
  }

  function setupToggle() {
    document.querySelectorAll('[data-toggle-password]').forEach((button) => button.addEventListener('click', () => {
      const input = document.getElementById(button.dataset.togglePassword);
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
      button.setAttribute('aria-label', input.type === 'password' ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
    }));
  }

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
        const submit = form.querySelector('[type="submit"]');
        if (submit) submit.disabled = true;
      });

      form.querySelectorAll('.is-invalid').forEach((field) => {
        const clear = () => field.classList.remove('is-invalid');
        field.addEventListener('input', clear);
        field.addEventListener('change', clear);
      });
    });

    document.querySelectorAll('[data-digits-only]').forEach((input) => {
      input.addEventListener('input', () => { input.value = input.value.replace(/\D/g, ''); });
    });
  }

  function setupDeleteConfirm() {
    document.querySelectorAll('form[data-confirm-delete]').forEach((form) => {
      form.addEventListener('submit', (event) => {
        const name = form.dataset.confirmDelete;
        if (!window.confirm(`Hapus data ${name}? Tindakan ini tidak dapat dibatalkan.`)) event.preventDefault();
      });
    });
  }

  function setupNavigation() {
    const sidebar = document.getElementById('sidebar');
    const menu = document.querySelector('[data-menu]');
    if (!sidebar || !menu) return;
    menu.addEventListener('click', (event) => {
      event.stopPropagation();
      sidebar.classList.toggle('open');
    });
    document.addEventListener('click', (event) => {
      if (sidebar.classList.contains('open') && !sidebar.contains(event.target)) sidebar.classList.remove('open');
    });
  }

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
