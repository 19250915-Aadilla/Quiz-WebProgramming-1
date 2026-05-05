<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Data Mahasiswa</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg: #e8f0f0;
      --surface: #b9c1c3;
      --surface2: #288596;
      --border: rgb(242, 236, 236);
      --border2: rgba(255,255,255,0.14);
      --accent: #254e56e4;
      --accent-dim: rgb(75, 142, 142);
      --text: #18a2904d;
      --muted: #09189b84;
      --laki: #0b5ec3;
      --laki-bg: rgba(96, 150, 250, 0.84);
      --perempuan: #f472b6;
      --perempuan-bg: rgba(244,114,182,0.12);
    }

    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      min-height: 100vh;
      padding: 2.5rem 1.5rem;
    }

    header {
      max-width: 760px;
      margin: 0 auto 2.5rem;
      border-bottom: 1px solid var(--border);
      padding-bottom: 1.5rem;
    }

    header h1 {
      font-family: 'Syne', sans-serif;
      font-size: clamp(2rem, 5vw, 3rem);
      font-weight: 800;
      letter-spacing: -0.03em;
      line-height: 1;
    }

    header h1 span { color: var(--accent); }

    header p {
      margin-top: 8px;
      font-size: 14px;
      color: var(--muted);
      font-weight: 300;
    }

    .main { max-width: 760px; margin: 0 auto; display: flex; flex-direction: column; gap: 2rem; }

    /* FORM CARD */
    .card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 1.75rem;
    }

    .card-title {
      font-family: 'Syne', sans-serif;
      font-size: 13px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.12em;
      color: var(--accent);
      margin-bottom: 1.25rem;
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    @media (max-width: 520px) {
      .form-grid { grid-template-columns: 1fr; }
    }

    .field { display: flex; flex-direction: column; gap: 6px; }

    .field label {
      font-size: 12px;
      font-weight: 500;
      color: var(--muted);
      text-transform: uppercase;
      letter-spacing: 0.08em;
    }

    .field input,
    .field select {
      background: var(--bg);
      border: 1px solid var(--border2);
      border-radius: 10px;
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      padding: 11px 14px;
      transition: border-color 0.2s, box-shadow 0.2s;
      appearance: none;
      -webkit-appearance: none;
      width: 100%;
    }

    .field input::placeholder { color: #444; }

    .field input:focus,
    .field select:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(200,240,74,0.1);
    }

    .field select {
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath d='M2 4l4 4 4-4' stroke='%23888' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 14px center;
      padding-right: 36px;
    }

    .field select option { background: #1a1a1f; color: var(--text); }

    .error-msg {
      font-size: 11px;
      color: #f87171;
      display: none;
    }

    .field.has-error input,
    .field.has-error select { border-color: #f87171; }
    .field.has-error .error-msg { display: block; }

    .form-actions {
      display: flex;
      gap: 10px;
      margin-top: 1.25rem;
    }

    .btn-primary {
      background: var(--accent);
      color: #0d0d0f;
      border: none;
      border-radius: 10px;
      font-family: 'Syne', sans-serif;
      font-size: 14px;
      font-weight: 700;
      padding: 11px 24px;
      cursor: pointer;
      transition: opacity 0.15s, transform 0.1s;
      letter-spacing: 0.03em;
    }

    .btn-primary:hover { opacity: 0.88; }
    .btn-primary:active { transform: scale(0.97); }

    .btn-secondary {
      background: transparent;
      color: var(--muted);
      border: 1px solid var(--border2);
      border-radius: 10px;
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      padding: 11px 18px;
      cursor: pointer;
      transition: border-color 0.15s, color 0.15s;
    }

    .btn-secondary:hover { color: var(--text); border-color: rgba(255,255,255,0.25); }

    /* STATS */
    .stats-row {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 12px;
    }

    .stat {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 1rem 1.25rem;
    }

    .stat-label {
      font-size: 11px;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: var(--muted);
    }

    .stat-value {
      font-family: 'Syne', sans-serif;
      font-size: 28px;
      font-weight: 800;
      margin-top: 4px;
      letter-spacing: -0.03em;
    }

    .stat-value.total { color: var(--accent); }
    .stat-value.laki { color: var(--laki); }
    .stat-value.perempuan { color: var(--perempuan); }

    /* TABLE */
    .table-wrapper { overflow-x: auto; }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13.5px;
      table-layout: fixed;
    }

    th {
      background: var(--surface2);
      color: var(--muted);
      font-size: 11px;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      padding: 10px 14px;
      text-align: left;
      border-bottom: 1px solid var(--border);
    }

    td {
      padding: 12px 14px;
      border-bottom: 1px solid var(--border);
      color: var(--text);
      vertical-align: middle;
    }

    tr:last-child td { border-bottom: none; }
    tr:hover td { background: rgba(255,255,255,0.02); }

    .badge {
      display: inline-block;
      padding: 4px 11px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 0.04em;
    }

    .badge-l { background: var(--laki-bg); color: var(--laki); }
    .badge-p { background: var(--perempuan-bg); color: var(--perempuan); }

    .nim-cell { font-family: 'DM Mono', 'Courier New', monospace; font-size: 12px; color: var(--muted); }

    .btn-del {
      background: none;
      border: none;
      cursor: pointer;
      color: #444;
      font-size: 16px;
      padding: 2px 6px;
      border-radius: 6px;
      transition: color 0.15s, background 0.15s;
    }

    .btn-del:hover { color: #f87171; background: rgba(248,113,113,0.1); }

    .empty-row td {
      text-align: center;
      color: var(--muted);
      padding: 2.5rem;
      font-size: 13px;
    }

    /* Toast */
    #toast {
      position: fixed;
      bottom: 24px;
      right: 24px;
      background: var(--accent);
      color: #0d0d0f;
      font-family: 'Syne', sans-serif;
      font-size: 13px;
      font-weight: 700;
      padding: 10px 20px;
      border-radius: 10px;
      opacity: 0;
      transform: translateY(10px);
      transition: opacity 0.3s, transform 0.3s;
      pointer-events: none;
    }

    #toast.show { opacity: 1; transform: translateY(0); }
  </style>
</head>
<body>

<header>
  <h1>Data <span>Mahasiswa</span></h1>
  <p>Formulir input nama, NIM, kelas, dan jenis kelamin</p>
</header>

<main class="main">

  <!-- FORM -->
  <div class="card">
    <p class="card-title">Tambah Data</p>
    <div class="form-grid">
      <div class="field" id="field-nama">
        <label for="inp-nama">Nama Lengkap</label>
        <input type="text" id="inp-nama" placeholder="Contoh: Budi Santoso" />
        <span class="error-msg">Nama wajib diisi</span>
      </div>
      <div class="field" id="field-nim">
        <label for="inp-nim">NIM</label>
        <input type="text" id="inp-nim" placeholder="Contoh: 2024001" />
        <span class="error-msg">NIM wajib diisi</span>
      </div>
      <div class="field" id="field-kelas">
        <label for="inp-kelas">Kelas</label>
        <input type="text" id="inp-kelas" placeholder="Contoh: TI-3A" />
        <span class="error-msg">Kelas wajib diisi</span>
      </div>
      <div class="field" id="field-jk">
        <label for="inp-jk">Jenis Kelamin</label>
        <select id="inp-jk">
          <option value="">-- Pilih --</option>
          <option value="Laki-laki">Laki-laki</option>
          <option value="Perempuan">Perempuan</option>
        </select>
        <span class="error-msg">Pilih jenis kelamin</span>
      </div>
    </div>
    <div class="form-actions">
      <button class="btn-primary" onclick="tambahData()">+ Tambah Data</button>
      <button class="btn-secondary" onclick="resetForm()">Reset</button>
    </div>
  </div>

  <!-- STATS -->
  <div class="stats-row">
    <div class="stat">
      <div class="stat-label">Total</div>
      <div class="stat-value total" id="stat-total">0</div>
    </div>
    <div class="stat">
      <div class="stat-label">Laki-laki</div>
      <div class="stat-value laki" id="stat-laki">0</div>
    </div>
    <div class="stat">
      <div class="stat-label">Perempuan</div>
      <div class="stat-value perempuan" id="stat-perempuan">0</div>
    </div>
  </div>

  <!-- TABLE -->
  <div class="card">
    <p class="card-title">Daftar Mahasiswa</p>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th style="width:40px;">No</th>
            <th style="width:28%;">Nama</th>
            <th>NIM</th>
            <th>Kelas</th>
            <th>Jenis Kelamin</th>
            <th style="width:40px;"></th>
          </tr>
        </thead>
        <tbody id="tbl-body">
          <tr class="empty-row">
            <td colspan="6">Belum ada data mahasiswa.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

</main>

<div id="toast">Data berhasil ditambahkan!</div>

<script>
  let data = [];

  function tambahData() {
    const nama  = document.getElementById('inp-nama').value.trim();
    const nim   = document.getElementById('inp-nim').value.trim();
    const kelas = document.getElementById('inp-kelas').value.trim();
    const jk    = document.getElementById('inp-jk').value;

    const fields = { nama, nim, kelas, jk };
    let valid = true;

    Object.keys(fields).forEach(key => {
      const el = document.getElementById('field-' + key);
      if (!fields[key]) {
        el.classList.add('has-error');
        valid = false;
      } else {
        el.classList.remove('has-error');
      }
    });

    if (!valid) return;

    data.push({ nama, nim, kelas, jk });
    renderTable();
    updateStats();
    resetForm();
    showToast();
  }

  function hapus(i) {
    data.splice(i, 1);
    renderTable();
    updateStats();
  }

  function renderTable() {
    const tbody = document.getElementById('tbl-body');
    if (data.length === 0) {
      tbody.innerHTML = '<tr class="empty-row"><td colspan="6">Belum ada data mahasiswa.</td></tr>';
      return;
    }
    tbody.innerHTML = data.map((d, i) => `
      <tr>
        <td style="color:#555;text-align:center;">${i + 1}</td>
        <td style="font-weight:500;">${d.nama}</td>
        <td class="nim-cell">${d.nim}</td>
        <td>${d.kelas}</td>
        <td><span class="badge ${d.jk === 'Perempuan' ? 'badge-p' : 'badge-l'}">${d.jk}</span></td>
        <td><button class="btn-del" onclick="hapus(${i})" title="Hapus">×</button></td>
      </tr>
    `).join('');
  }

  function updateStats() {
    const l = data.filter(d => d.jk === 'Laki-laki').length;
    const p = data.filter(d => d.jk === 'Perempuan').length;
    document.getElementById('stat-total').textContent = data.length;
    document.getElementById('stat-laki').textContent = l;
    document.getElementById('stat-perempuan').textContent = p;
  }

  function resetForm() {
    ['inp-nama','inp-nim','inp-kelas'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('inp-jk').value = '';
    ['nama','nim','kelas','jk'].forEach(k => {
      document.getElementById('field-' + k).classList.remove('has-error');
    });
  }

  function showToast() {
    const t = document.getElementById('toast');
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2200);
  }
</script>

</body>
</html>