(() => {
  'use strict';

  const STORAGE_KEY = 'edudata_students_v1';
  const AUTH_KEY = 'edudata_admin_session';
  const programs = ['Informatika', 'Sistem Informasi', 'Teknologi Informasi'];
  const years = ['2024/2025', '2025/2026', '2026/2027'];
  const seedStudents = [
    {id:'s-1001',nim:'2024001001',full_name:'Nadia Putri Ramadhan',email:'nadia.ramadhan@kampus.ac.id',gender:'Perempuan',phone:'081234567801',address:'Jl. Melati No. 12, Bandung',program:'Informatika',academic_year:'2024/2025'},
    {id:'s-1002',nim:'2024001002',full_name:'Rizky Pratama',email:'rizky.pratama@kampus.ac.id',gender:'Laki-laki',phone:'081234567802',address:'Jl. Cendana No. 8, Jakarta',program:'Sistem Informasi',academic_year:'2024/2025'},
    {id:'s-1003',nim:'2025001001',full_name:'Alya Maharani',email:'alya.maharani@kampus.ac.id',gender:'Perempuan',phone:'081234567803',address:'Jl. Anggrek No. 5, Yogyakarta',program:'Teknologi Informasi',academic_year:'2025/2026'},
    {id:'s-1004',nim:'2025001002',full_name:'Fajar Aditya Nugraha',email:'fajar.nugraha@kampus.ac.id',gender:'Laki-laki',phone:'081234567804',address:'Jl. Kenanga No. 21, Surabaya',program:'Informatika',academic_year:'2025/2026'},
    {id:'s-1005',nim:'2025001003',full_name:'Dinda Ayu Lestari',email:'dinda.lestari@kampus.ac.id',gender:'Perempuan',phone:'081234567805',address:'Jl. Mawar No. 3, Semarang',program:'Sistem Informasi',academic_year:'2025/2026'},
    {id:'s-1006',nim:'2026001001',full_name:'Bagas Wicaksono',email:'bagas.wicaksono@kampus.ac.id',gender:'Laki-laki',phone:'081234567806',address:'Jl. Pahlawan No. 18, Malang',program:'Teknologi Informasi',academic_year:'2026/2027'},
    {id:'s-1007',nim:'2026001002',full_name:'Salsabila Nurfadila',email:'salsabila.n@kampus.ac.id',gender:'Perempuan',phone:'081234567807',address:'Jl. Diponegoro No. 7, Bogor',program:'Informatika',academic_year:'2026/2027'},
    {id:'s-1008',nim:'2026001003',full_name:'Arif Setiawan',email:'arif.setiawan@kampus.ac.id',gender:'Laki-laki',phone:'081234567808',address:'Jl. Merdeka No. 10, Depok',program:'Sistem Informasi',academic_year:'2026/2027'}
  ];

  const icon = (name) => {
    const paths = {
      grid:'<rect x="3" y="3" width="7" height="7" rx="1.3"/><rect x="14" y="3" width="7" height="7" rx="1.3"/><rect x="3" y="14" width="7" height="7" rx="1.3"/><rect x="14" y="14" width="7" height="7" rx="1.3"/>',
      users:'<path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
      logout:'<path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>'
    };
    return `<svg viewBox="0 0 24 24" aria-hidden="true">${paths[name]}</svg>`;
  };
  const getStudents = () => {
    try { const stored = localStorage.getItem(STORAGE_KEY); if (stored) return JSON.parse(stored); localStorage.setItem(STORAGE_KEY, JSON.stringify(seedStudents)); }
    catch { /* Browser storage may be disabled; the demo still uses its sample data. */ }
    return seedStudents.slice();
  };
  const saveStudents = (students) => { try { localStorage.setItem(STORAGE_KEY, JSON.stringify(students)); } catch { /* Demo data remains in memory for this page. */ } };
  const esc = (value = '') => String(value).replace(/[&<>"']/g, (character) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[character]));
  const initials = (name = '') => name.trim().split(/\s+/).slice(0,2).map((part) => part.charAt(0)).join('').toUpperCase() || 'ED';
  const avatarClass = (name = '') => ['','avatar-green','avatar-violet','avatar-amber'][name.charCodeAt(0) % 4];

  function mountShell(page) {
    const sidebar = document.getElementById('sidebar');
    if (!sidebar) return;
    const current = page === 'student-form' ? 'students' : page;
    sidebar.innerHTML = `
      <a class="brand" href="dashboard.html"><span class="brand-mark">E</span><span>EduData</span></a>
      <div class="nav-caption">MENU UTAMA</div>
      <nav class="side-nav" aria-label="Navigasi utama">
        <a class="side-link ${current === 'dashboard' ? 'active' : ''}" href="dashboard.html"><span class="side-icon">${icon('grid')}</span>Dashboard</a>
        <a class="side-link ${current === 'students' ? 'active' : ''}" href="students.html"><span class="side-icon">${icon('users')}</span>Data mahasiswa</a>
      </nav>
      <div class="sidebar-bottom"><div class="sidebar-help"><span class="help-icon">?</span><strong>Butuh bantuan?</strong><p>Hubungi administrator sistem kampus Anda.</p></div>
        <div class="sidebar-user"><span class="avatar">AD</span><span class="user-meta"><strong>Admin EduData</strong><span>Administrator</span></span><button class="logout-button" type="button" data-logout aria-label="Keluar">${icon('logout')}</button></div>
      </div>`;
    const topbar = document.getElementById('topbar');
    if (topbar) topbar.innerHTML = `<button class="mobile-menu" type="button" aria-label="Buka navigasi" data-menu>☰</button><div class="topbar-left"><span class="breadcrumb-extra">EduData</span><span class="breadcrumb-extra">/</span><strong>${current === 'dashboard' ? 'Dashboard' : page === 'student-form' ? 'Form mahasiswa' : 'Data mahasiswa'}</strong></div><div class="topbar-right"><span class="topbar-date">${new Intl.DateTimeFormat('id-ID',{day:'numeric',month:'long',year:'numeric'}).format(new Date())}</span><span class="topbar-divider"></span><span class="topbar-admin"><span class="avatar">AD</span><span>Admin</span></span></div>`;
  }

  function requireSession() {
    if (document.body.dataset.page !== 'login' && sessionStorage.getItem(AUTH_KEY) !== 'active') location.replace('login.html');
    if (document.body.dataset.page === 'login' && sessionStorage.getItem(AUTH_KEY) === 'active') location.replace('dashboard.html');
  }
  function setupLogin() {
    const form = document.getElementById('login-form');
    if (!form) return;
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const identity = form.elements.identity;
      const password = form.elements.password;
      const valid = identity.value.trim() && password.value.trim();
      form.classList.add('was-validated');
      const alertBox = document.getElementById('login-alert');
      if (!valid) return;
      // Frontend preview only. Replace this local session check with the PHP login endpoint.
      if (identity.value.trim().toLowerCase() === 'admin' && password.value === 'admin123') {
        sessionStorage.setItem(AUTH_KEY, 'active'); location.href = 'dashboard.html';
      } else {
        alertBox.textContent = 'Username atau kata sandi belum cocok. Untuk pratinjau gunakan admin / admin123.';
        alertBox.classList.remove('d-none');
      }
    });
  }
  function setupToggle() {
    document.querySelectorAll('[data-toggle-password]').forEach((button) => button.addEventListener('click', () => {
      const input = document.getElementById(button.dataset.togglePassword);
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
      button.setAttribute('aria-label', input.type === 'password' ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
    }));
  }
  function showToast(message, success = false) {
    const el = document.getElementById('app-toast');
    if (!el) return;
    el.classList.toggle('toast-success', success);
    el.querySelector('.toast-body').textContent = message;
    if (window.bootstrap?.Toast) bootstrap.Toast.getOrCreateInstance(el, {delay:2600}).show();
    else { el.classList.add('show'); setTimeout(() => el.classList.remove('show'), 2600); }
  }
  function renderDashboard() {
    const students = getStudents();
    document.getElementById('stat-students').textContent = students.length;
    document.getElementById('stat-programs').textContent = programs.length;
    document.getElementById('stat-years').textContent = years.length;
    const summary = document.getElementById('program-summary');
    if (summary) summary.innerHTML = programs.map((program) => {
      const count = students.filter((student) => student.program === program).length;
      const percent = students.length ? Math.max(count / students.length * 100, count ? 7 : 0) : 0;
      return `<div class="program-row"><span class="program-name">${esc(program)}</span><div class="program-track"><div class="program-fill" style="width:${percent}%"></div></div><span class="program-value">${count}</span></div>`;
    }).join('');
    const latest = document.getElementById('latest-students');
    if (latest) latest.innerHTML = [...students].slice(-4).reverse().map((student) => `<div class="latest-item"><span class="avatar ${avatarClass(student.full_name)}">${esc(initials(student.full_name))}</span><span class="latest-info"><strong>${esc(student.full_name)}</strong><span>${esc(student.program)}</span></span><span class="latest-nim">${esc(student.nim)}</span></div>`).join('') || '<p class="muted-copy">Belum ada data mahasiswa.</p>';
  }
  function renderStudents(filter = '') {
    const students = getStudents();
    const query = filter.trim().toLowerCase();
    const filtered = students.filter((student) => [student.nim,student.full_name,student.program].some((value) => String(value || '').toLowerCase().includes(query)));
    const rows = document.getElementById('student-rows');
    if (!rows) return;
    rows.innerHTML = filtered.map((student, index) => `<tr><td>${index + 1}</td><td><div class="student-cell"><span class="avatar ${avatarClass(student.full_name)}">${esc(initials(student.full_name))}</span><span><strong>${esc(student.full_name)}</strong><span>${esc(student.gender || '—')}</span></span></div></td><td>${esc(student.nim)}</td><td><span class="program-pill">${esc(student.program)}</span></td><td>${esc(student.academic_year)}</td><td>${esc(student.email)}</td><td><div class="action-group"><a class="icon-button" href="edit.html?id=${encodeURIComponent(student.id)}" aria-label="Edit ${esc(student.full_name)}" title="Edit">↗</a><button class="icon-button delete" type="button" data-delete="${esc(student.id)}" aria-label="Hapus ${esc(student.full_name)}" title="Hapus">×</button></div></td></tr>`).join('');
    document.getElementById('student-count').textContent = `${filtered.length} mahasiswa`;
    document.getElementById('table-summary').textContent = query ? `Menampilkan ${filtered.length} hasil pencarian` : `Menampilkan ${filtered.length} dari ${students.length} mahasiswa`;
    document.getElementById('footer-count').textContent = students.length;
    document.getElementById('empty-state').classList.toggle('d-none', filtered.length > 0);
    rows.closest('.table-responsive').classList.toggle('d-none', filtered.length === 0);
  }
  function setupStudentList() {
    const search = document.getElementById('student-search');
    if (!search) return;
    renderStudents();
    search.addEventListener('input', () => renderStudents(search.value));
    document.getElementById('student-rows').addEventListener('click', (event) => {
      const button = event.target.closest('[data-delete]');
      if (!button) return;
      const student = getStudents().find((row) => row.id === button.dataset.delete);
      if (!student || !window.confirm(`Hapus data ${student.full_name}? Tindakan ini tidak dapat dibatalkan.`)) return;
      saveStudents(getStudents().filter((row) => row.id !== student.id));
      renderStudents(search.value);
      showToast('Data mahasiswa berhasil dihapus.', true);
    });
  }
  function setupStudentForm() {
    const form = document.getElementById('student-form');
    if (!form) return;
    const editing = location.pathname.endsWith('edit.html');
    if (editing) {
      const id = new URLSearchParams(location.search).get('id');
      const student = getStudents().find((row) => row.id === id);
      if (!student) { location.replace('students.html'); return; }
      Object.entries(student).forEach(([key,value]) => { const input = form.elements.namedItem(key); if (input) input.value = value; });
    }
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      form.classList.add('was-validated');
      if (!form.checkValidity()) { form.querySelector(':invalid')?.focus(); return; }
      const data = Object.fromEntries(new FormData(form).entries());
      data.id = editing ? data.id : `s-${Date.now()}`;
      data.nim = data.nim.trim(); data.full_name = data.full_name.trim(); data.email = data.email.trim();
      const students = getStudents();
      const duplicate = students.some((student) => student.nim.toLowerCase() === data.nim.toLowerCase() && student.id !== data.id);
      if (duplicate) {
        const nim = form.elements.nim;
        nim.setCustomValidity('NIM sudah terdaftar.'); nim.reportValidity(); nim.addEventListener('input', () => nim.setCustomValidity(''), {once:true});
        showToast('NIM sudah digunakan oleh mahasiswa lain.'); return;
      }
      const updated = editing ? students.map((student) => student.id === data.id ? data : student) : [...students,data];
      saveStudents(updated);
      location.href = `students.html?notice=${editing ? 'updated' : 'created'}`;
    });
  }
  function setupNavigation() {
    document.querySelectorAll('[data-logout]').forEach((button) => button.addEventListener('click', () => { sessionStorage.removeItem(AUTH_KEY); location.href = 'login.html'; }));
    const menu = document.querySelector('[data-menu]');
    if (menu) menu.addEventListener('click', () => document.getElementById('sidebar')?.classList.toggle('open'));
    const notice = new URLSearchParams(location.search).get('notice');
    if (notice === 'created' || notice === 'updated') showToast(notice === 'created' ? 'Mahasiswa berhasil ditambahkan.' : 'Perubahan berhasil disimpan.', true);
  }

  requireSession();
  const page = document.body.dataset.page;
  if (page !== 'login') mountShell(page);
  setupToggle(); setupLogin(); setupNavigation();
  if (page === 'dashboard') renderDashboard();
  if (page === 'students') setupStudentList();
  if (page === 'student-form') setupStudentForm();
})();
