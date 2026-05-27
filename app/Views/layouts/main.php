<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= esc($title ?? 'CATAT') ?> — CATAT</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            brand: {
              50: '#f0f4ff', 100: '#e0e9ff', 200: '#c2d3ff',
              300: '#93b4fd', 400: '#6091fa', 500: '#3b6ef6',
              600: '#2452e8', 700: '#1c3fd1', 800: '#1d35aa', 900: '#1e3185',
            },
            income:  { light: '#dcfce7', DEFAULT: '#16a34a', dark: '#15803d' },
            expense: { light: '#fee2e2', DEFAULT: '#dc2626', dark: '#b91c1c' },
          },
          fontFamily: {
            sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui'],
            mono: ['JetBrains Mono', 'monospace'],
          },
          boxShadow: {
            card: '0 1px 3px 0 rgba(0,0,0,.06), 0 1px 2px -1px rgba(0,0,0,.04)',
            'card-md': '0 4px 12px -2px rgba(0,0,0,.08), 0 2px 6px -2px rgba(0,0,0,.05)',
            'card-lg': '0 10px 30px -5px rgba(0,0,0,.12), 0 4px 10px -4px rgba(0,0,0,.06)',
          }
        }
      }
    }
  </script>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet" />
  <script src="https://unpkg.com/feather-icons@4.29.1/dist/feather.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script src="https://npmcdn.to/flatpickr/dist/l10n/id.js"></script>

  <style>
    *, body { font-family: 'Plus Jakarta Sans', sans-serif; }

    ::-webkit-scrollbar { width: 5px; height: 5px; }
    ::-webkit-scrollbar-track { background: #f8fafc; }
    ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }

    /* ── Sidebar ── */
    .sidebar-link {
      display: flex; align-items: center; gap: 10px;
      padding: 9px 14px; border-radius: 10px;
      color: #64748b; font-weight: 600; font-size: 13.5px;
      transition: all .18s ease;
    }
    .sidebar-link:hover { background: #f1f5f9; color: #1e293b; }
    .sidebar-link.active { background: #2452e8; color: #fff; box-shadow: 0 4px 12px rgba(36,82,232,.28); }
    .sidebar-link.active svg { stroke: #fff; }

    /* ── Amounts ── */
    .amount-display {
      font-family: 'JetBrains Mono', monospace;
      font-size: clamp(1.8rem, 5vw, 2.6rem);
      font-weight: 700;
      letter-spacing: -1px;
    }

    /* ── Preset buttons ── */
    .preset-btn {
      padding: 8px 6px; font-size: 11.5px; font-weight: 600; border-radius: 10px;
      border: 1.5px solid #e2e8f0; color: #475569; background: #fff;
      transition: all .15s; cursor: pointer; user-select: none;
    }
    .preset-btn:hover { border-color: #93b4fd; color: #2452e8; background: #f0f4ff; }
    .preset-btn.selected { border-color: #2452e8; background: #2452e8; color: #fff; }

    /* ── Stat cards ── */
    .stat-card {
      background: #fff; border-radius: 16px; padding: 20px;
      box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
      transition: box-shadow .2s, transform .2s;
    }
    .stat-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,.09); transform: translateY(-1px); }

    /* ── Badges ── */
    .badge-income  { display:inline-flex; align-items:center; gap:4px; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; background:#dcfce7; color:#15803d; }
    .badge-expense { display:inline-flex; align-items:center; gap:4px; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; background:#fee2e2; color:#b91c1c; }

    /* ── Sidebar overlay ── */
    .sidebar-overlay { position:fixed; inset:0; background:rgba(0,0,0,.45); z-index:30; display:none; backdrop-filter:blur(3px); }
    .sidebar-overlay.show { display:block; }

    /* ── Page animation ── */
    .page-content { animation: pageIn .22s ease; }
    @keyframes pageIn { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }

    /* ── Toast ── */
    .toast-wrap { position:fixed; bottom:24px; right:24px; z-index:9999; display:flex; flex-direction:column; gap:10px; }
    .toast-item {
      display:flex; align-items:center; gap:12px; padding:14px 18px;
      border-radius:14px; font-size:13.5px; font-weight:600;
      box-shadow: 0 8px 24px rgba(0,0,0,.15);
      animation: toastIn .3s cubic-bezier(.34,1.4,.64,1);
      min-width: 260px; max-width: 360px;
    }
    .toast-item.success { background:#16a34a; color:#fff; }
    .toast-item.error   { background:#dc2626; color:#fff; }
    .toast-item .toast-icon { width:20px; height:20px; flex-shrink:0; }
    @keyframes toastIn { from { transform:translateX(110%); opacity:0; } to { transform:translateX(0); opacity:1; } }
    @keyframes toastOut { from { transform:translateX(0); opacity:1; } to { transform:translateX(110%); opacity:0; } }
    .toast-exit { animation: toastOut .3s ease forwards; }

    /* ── Modal ── */
    .modal-backdrop {
      position:fixed; inset:0; background:rgba(15,23,42,.5); z-index:1000;
      display:flex; align-items:center; justify-content:center; padding:16px;
      backdrop-filter:blur(4px);
      opacity:0; pointer-events:none; transition:opacity .2s;
    }
    .modal-backdrop.open { opacity:1; pointer-events:auto; }
    .modal-box {
      background:#fff; border-radius:20px; width:100%; max-width:400px;
      box-shadow: 0 20px 60px rgba(0,0,0,.2);
      transform:scale(.93) translateY(12px); transition:transform .25s cubic-bezier(.34,1.3,.64,1), opacity .2s;
      opacity:0;
    }
    .modal-backdrop.open .modal-box { transform:scale(1) translateY(0); opacity:1; }
    .modal-icon { width:60px; height:60px; border-radius:16px; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; }
    .modal-icon.danger  { background:#fee2e2; }
    .modal-icon.danger svg  { stroke:#dc2626; width:28px; height:28px; }
    .modal-icon.warning { background:#fef3c7; }
    .modal-icon.warning svg { stroke:#d97706; width:28px; height:28px; }
    .modal-icon.info    { background:#e0e9ff; }
    .modal-icon.info svg    { stroke:#2452e8; width:28px; height:28px; }

    /* ── Numpad ── */
    .numpad-key {
      padding: 14px; background:#f8fafc; border-radius:12px;
      font-size:17px; font-weight:600; color:#334155;
      transition:all .1s; cursor:pointer; user-select:none; border:none;
    }
    .numpad-key:hover { background:#e0e9ff; color:#2452e8; }
    .numpad-key:active { transform:scale(.93); background:#c2d3ff; }

    /* ── Form inputs ── */
    .form-input {
      width:100%; padding: 10px 14px; font-size:13.5px; border-radius:10px;
      border: 1.5px solid #e2e8f0; outline:none; transition:border-color .15s, box-shadow .15s;
      background:#fff; color:#1e293b;
    }
    .form-input:focus { border-color:#3b6ef6; box-shadow:0 0 0 3px rgba(59,110,246,.12); }

    /* ── Table hover ── */
    tbody tr { transition:background .12s; }
    tbody tr:hover { background:#f8fafc; }

    /* ── User dropdown ── */
    .user-dropdown {
      position: absolute; top: calc(100% + 8px); right: 0;
      background: #fff; border-radius: 14px; min-width: 200px;
      box-shadow: 0 12px 40px rgba(0,0,0,.15), 0 2px 6px rgba(0,0,0,.06);
      border: 1px solid #f1f5f9; overflow: hidden;
      opacity: 0; pointer-events: none; transform: translateY(-6px);
      transition: opacity .18s, transform .18s;
      z-index: 100;
    }
    .user-dropdown.open { opacity: 1; pointer-events: auto; transform: translateY(0); }

    /* ── Loading overlay ── */
    .page-loading {
      position: fixed; inset: 0; background: rgba(255,255,255,.75);
      backdrop-filter: blur(4px); z-index: 9999;
      display: flex; align-items: center; justify-content: center;
      opacity: 0; pointer-events: none; transition: opacity .2s;
    }
    .page-loading.show { opacity: 1; pointer-events: auto; }
    .loader-ring {
      width: 44px; height: 44px;
      border: 4px solid #e2e8f0; border-top-color: #2452e8;
      border-radius: 50%; animation: spin .7s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    @media (max-width: 640px) {
      .toast-wrap { bottom:16px; right:16px; left:16px; }
      .toast-item { min-width:0; }
    }
  </style>

  <?= $this->renderSection('head') ?>
</head>

<body class="h-full bg-slate-50 text-slate-800 antialiased">

<!-- Page Loading Overlay -->
<div id="pageLoading" class="page-loading">
  <div class="text-center">
    <div class="loader-ring mx-auto mb-3"></div>
    <p class="text-sm font-semibold text-slate-600">Memuat…</p>
  </div>
</div>

<!-- Global Confirm Modal -->
<div class="modal-backdrop" id="confirmModal">
  <div class="modal-box">
    <div class="p-6 text-center">
      <div class="modal-icon danger" id="confirmModalIcon">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
        </svg>
      </div>
      <h3 class="text-base font-bold text-slate-800 mb-1" id="confirmModalTitle">Hapus Data</h3>
      <p class="text-sm text-slate-500 mb-6" id="confirmModalMsg">Yakin ingin menghapus ini? Tindakan ini tidak bisa dibatalkan.</p>
      <div class="flex gap-3">
        <button onclick="closeConfirmModal()" class="flex-1 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-sm hover:bg-slate-50 transition-colors">Batal</button>
        <form id="confirmModalForm" method="POST" action="#" class="flex-1">
          <?= csrf_field() ?>
          <button type="submit"
             class="w-full py-2.5 rounded-xl bg-red-600 text-white font-semibold text-sm hover:bg-red-700 transition-colors flex items-center justify-center gap-1.5">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px">
              <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
            </svg>
            Hapus
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Validation / Info Modal -->
<div class="modal-backdrop" id="validationModal">
  <div class="modal-box">
    <div class="p-6 text-center">
      <div class="modal-icon" id="validationModalIcon" style="background:#fef3c7">
        <svg viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:28px;height:28px">
          <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
        </svg>
      </div>
      <h3 class="text-base font-bold text-slate-800 mb-1" id="validationModalTitle">Perhatian</h3>
      <p class="text-sm text-slate-500 mb-5" id="validationModalMsg">Mohon lengkapi semua field yang diperlukan.</p>
      <button onclick="closeValidationModal()"
              class="w-full py-2.5 rounded-xl bg-brand-600 text-white font-semibold text-sm hover:bg-brand-700 transition-colors">
        Mengerti
      </button>
    </div>
  </div>
</div>

<!-- Logout Confirm Modal -->
<div class="modal-backdrop" id="logoutModal">
  <div class="modal-box">
    <div class="p-6 text-center">
      <div class="modal-icon" style="background:#fee2e2">
        <svg viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:28px;height:28px">
          <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
      </div>
      <h3 class="text-base font-bold text-slate-800 mb-1">Keluar dari CATAT?</h3>
      <p class="text-sm text-slate-500 mb-6">Kamu akan keluar dari sesi ini. Data tersimpan aman.</p>
      <div class="flex gap-3">
        <button onclick="document.getElementById('logoutModal').classList.remove('open')"
                class="flex-1 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-sm hover:bg-slate-50 transition-colors">Batal</button>
      <form action="<?= base_url('auth/logout') ?>" method="post" class="flex-1">
  <?= csrf_field() ?>
  <button type="submit"
          class="w-full py-2.5 rounded-xl bg-red-600 text-white font-semibold text-sm hover:bg-red-700 transition-colors">
    Ya, Keluar
  </button>
</form>
      </div>
    </div>
  </div>
</div>

<!-- Toast Container -->
<div class="toast-wrap" id="toastContainer"></div>

<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<div class="flex h-full">

  <!-- ═══ SIDEBAR ═══════════════════════════════════════════════════════════ -->
  <aside id="sidebar"
         class="fixed inset-y-0 left-0 z-40 w-60 bg-white border-r border-slate-100 flex flex-col
                transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">

    <!-- Logo -->
    <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100">
      <div class="w-8 h-8 bg-gradient-to-br from-brand-600 to-brand-500 rounded-xl flex items-center justify-center shadow-sm">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
        </svg>
      </div>
      <div>
        <p class="text-sm font-extrabold text-slate-800 leading-tight tracking-tight">CATAT</p>
        <p class="text-xs text-slate-400">Pencatatan Keuangan</p>
      </div>
    </div>

    <!-- Nav -->
    <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
      <p class="px-3 pb-1.5 pt-1 text-xs font-semibold text-slate-400 uppercase tracking-wider">Menu</p>

      <a href="<?= base_url('/') ?>" class="sidebar-link <?= (current_url() == base_url('/') || strpos(current_url(), 'dashboard') !== false) ? 'active' : '' ?>">
        <i data-feather="home" class="w-4 h-4 flex-shrink-0"></i>
        <span>Dashboard</span>
      </a>
      <a href="<?= base_url('transactions') ?>" class="sidebar-link <?= strpos(current_url(), 'transactions') !== false ? 'active' : '' ?>">
        <i data-feather="list" class="w-4 h-4 flex-shrink-0"></i>
        <span>Riwayat Transaksi</span>
      </a>
      <a href="<?= base_url('reports') ?>" class="sidebar-link <?= strpos(current_url(), 'reports') !== false ? 'active' : '' ?>">
        <i data-feather="bar-chart-2" class="w-4 h-4 flex-shrink-0"></i>
        <span>Laporan</span>
      </a>

      <p class="px-3 pb-1.5 pt-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Catat</p>

      <a href="<?= base_url('transactions/new/income') ?>"
         class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-[10px] text-sm font-semibold text-income-dark bg-income-light/60 transition-all hover:bg-income-light hover:shadow-sm">
        <i data-feather="trending-up" class="w-4 h-4 flex-shrink-0"></i>
        <span>Catat Pemasukan</span>
      </a>
      <a href="<?= base_url('transactions/new/expense') ?>"
         class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-[10px] text-sm font-semibold text-expense-dark bg-expense-light/60 transition-all hover:bg-expense-light hover:shadow-sm">
        <i data-feather="trending-down" class="w-4 h-4 flex-shrink-0"></i>
        <span>Catat Pengeluaran</span>
      </a>

      <p class="px-3 pb-1.5 pt-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Pengaturan</p>

      <a href="<?= base_url('categories') ?>" class="sidebar-link <?= strpos(current_url(), 'categories') !== false ? 'active' : '' ?>">
        <i data-feather="tag" class="w-4 h-4 flex-shrink-0"></i>
        <span>Kelola Kategori</span>
      </a>

      <!-- Logout di sidebar (mobile friendly) -->
      <div class="pt-2">
        <button onclick="document.getElementById('logoutModal').classList.add('open')"
                class="sidebar-link w-full text-left text-red-500 hover:bg-red-50 hover:text-red-600">
          <i data-feather="log-out" class="w-4 h-4 flex-shrink-0"></i>
          <span>Keluar</span>
        </button>
      </div>
    </nav>

    <!-- Bottom user info -->
    <div class="px-3 py-3 border-t border-slate-100">
      <div class="bg-slate-50 rounded-xl px-3 py-2.5">
        <p class="text-xs text-slate-400 truncate">Halo, <span class="font-semibold text-slate-600"><?= esc(session()->get('user_name') ?? 'Pengguna') ?></span></p>
        <p class="text-[11px] text-slate-400 truncate"><?= esc(session()->get('user_email') ?? '') ?></p>
      </div>
    </div>
  </aside>

  <!-- ═══ MAIN AREA ═══════════════════════════════════════════════════════════ -->
  <div class="flex-1 flex flex-col min-h-screen lg:pl-60">

    <!-- Topbar -->
    <header class="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-100">
      <div class="flex items-center justify-between px-4 sm:px-6 h-14">
        <div class="flex items-center gap-3">
          <button onclick="toggleSidebar()" class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
            <i data-feather="menu" class="w-5 h-5"></i>
          </button>
          <h1 class="text-sm font-bold text-slate-800 truncate max-w-[180px] sm:max-w-xs md:max-w-none"><?= esc($title ?? 'Dashboard') ?></h1>
        </div>

        <div class="flex items-center gap-2">
          <!-- Quick action buttons — tampil di semua ukuran layar, ikon saja di mobile -->
          <a href="<?= base_url('transactions/new/income') ?>"
             class="flex items-center gap-1 sm:gap-1.5 px-2 sm:px-3 py-1.5 text-xs font-semibold rounded-lg text-income-dark bg-income-light hover:bg-income hover:text-white transition-all"
             title="Catat Pemasukan">
            <i data-feather="plus" class="w-3 h-3 flex-shrink-0"></i>
            <span class="hidden sm:inline">Pemasukan</span>
          </a>
          <a href="<?= base_url('transactions/new/expense') ?>"
             class="flex items-center gap-1 sm:gap-1.5 px-2 sm:px-3 py-1.5 text-xs font-semibold rounded-lg text-expense-dark bg-expense-light hover:bg-expense hover:text-white transition-all"
             title="Catat Pengeluaran">
            <i data-feather="minus" class="w-3 h-3 flex-shrink-0"></i>
            <span class="hidden sm:inline">Pengeluaran</span>
          </a>

          <!-- Realtime Clock -->
          <div class="hidden md:flex items-center gap-2 px-3 py-1.5 bg-slate-50 rounded-lg border border-slate-100">
            <i data-feather="clock" class="w-3 h-3 text-brand-500 flex-shrink-0"></i>
            <div class="text-right leading-tight">
              <div id="jkt-time" class="text-xs font-bold text-slate-800 font-mono tabular-nums tracking-wide">--:--:--</div>
              <div id="jkt-date" class="text-[10px] text-slate-400 font-medium">-- --- ----</div>
            </div>
          </div>

          <!-- User menu -->
          <div class="relative" id="userMenuWrap">
            <button onclick="toggleUserMenu()" class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-xl hover:bg-slate-100 transition-colors">
              <div class="w-7 h-7 rounded-lg bg-brand-600 flex items-center justify-center text-white text-xs font-bold">
                <?= strtoupper(substr(session()->get('user_name') ?? 'U', 0, 1)) ?>
              </div>
              <span class="hidden sm:block text-xs font-semibold text-slate-700 max-w-[100px] truncate"><?= esc(session()->get('user_name') ?? 'Pengguna') ?></span>
              <i data-feather="chevron-down" class="w-3 h-3 text-slate-400 hidden sm:block"></i>
            </button>

            <!-- Dropdown -->
            <div id="userDropdown" class="user-dropdown">
              <div class="px-4 py-3 border-b border-slate-100">
                <p class="text-xs font-bold text-slate-800 truncate"><?= esc(session()->get('user_name') ?? '') ?></p>
                <p class="text-xs text-slate-400 truncate"><?= esc(session()->get('user_email') ?? '') ?></p>
              </div>
              <div class="p-1.5">
                <button onclick="document.getElementById('logoutModal').classList.add('open'); closeUserMenu();"
                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm text-red-600 font-semibold hover:bg-red-50 transition-colors">
                  <i data-feather="log-out" class="w-4 h-4"></i>
                  Keluar dari CATAT
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- Flash messages -->
    <main class="flex-1 px-4 sm:px-6 xl:px-8 py-5 page-content">
      <div class="max-w-screen-2xl mx-auto">

      <?php if (session()->getFlashdata('success')): ?>
        <script>document.addEventListener('DOMContentLoaded',()=>showToast('success','<?= addslashes(session()->getFlashdata('success')) ?>'))</script>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')): ?>
        <script>document.addEventListener('DOMContentLoaded',()=>showToast('error','<?= addslashes(session()->getFlashdata('error')) ?>'))</script>
      <?php endif; ?>
      <?php if (session()->getFlashdata('errors')): ?>
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl text-sm">
          <p class="font-semibold text-red-700 mb-1.5 flex items-center gap-1.5">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Terjadi kesalahan:
          </p>
          <ul class="space-y-0.5 text-red-600">
            <?php foreach ((array)session()->getFlashdata('errors') as $err): ?>
              <li class="flex items-center gap-1.5"><span class="w-1 h-1 bg-red-400 rounded-full inline-block"></span><?= esc($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?= view($page, $this->data ?? get_defined_vars()) ?>
      </div><!-- /max-w-screen-2xl -->
    </main>

    <footer class="px-6 py-3 border-t border-slate-100 text-center text-xs text-slate-400">
      CATAT &copy; <?= date('Y') ?> — Pencatatan Keuangan Sederhana
    </footer>
  </div>
</div>

<script>
feather.replace({ 'stroke-width': 1.75, width: 16, height: 16 });

// ── Realtime Jakarta Clock ──────────────────────────────────────────────────
(function jktClock() {
  const DAYS   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
  const MONTHS = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
  function pad(n) { return String(n).padStart(2, '0'); }
  function tick() {
    const now = new Date();
    const wib = new Date(now.getTime() + (7 * 60 - now.getTimezoneOffset()) * 60000);
    const h = pad(wib.getHours()), m = pad(wib.getMinutes()), s = pad(wib.getSeconds());
    const el1 = document.getElementById('jkt-time');
    const el2 = document.getElementById('jkt-date');
    if (el1) el1.textContent = `${h}:${m}:${s} WIB`;
    if (el2) el2.textContent = `${DAYS[wib.getDay()]}, ${pad(wib.getDate())} ${MONTHS[wib.getMonth()]} ${wib.getFullYear()}`;
  }
  tick(); setInterval(tick, 1000);
})();

// ── Sidebar ─────────────────────────────────────────────────────────────────
function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('-translate-x-full');
  document.getElementById('sidebarOverlay').classList.toggle('show');
}
function closeSidebar() {
  document.getElementById('sidebar').classList.add('-translate-x-full');
  document.getElementById('sidebarOverlay').classList.remove('show');
}

// ── User dropdown ───────────────────────────────────────────────────────────
function toggleUserMenu() {
  document.getElementById('userDropdown').classList.toggle('open');
}
function closeUserMenu() {
  document.getElementById('userDropdown').classList.remove('open');
}
document.addEventListener('click', function(e) {
  const wrap = document.getElementById('userMenuWrap');
  if (wrap && !wrap.contains(e.target)) closeUserMenu();
});

// ── Toast ────────────────────────────────────────────────────────────────────
function showToast(type, msg) {
  const container = document.getElementById('toastContainer');
  const el = document.createElement('div');
  el.className = 'toast-item ' + type;
  const svgCheck = `<svg class="toast-icon" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>`;
  const svgX     = `<svg class="toast-icon" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>`;
  el.innerHTML = (type === 'success' ? svgCheck : svgX) + `<span>${msg}</span>`;
  container.appendChild(el);
  setTimeout(() => { el.classList.add('toast-exit'); setTimeout(() => el.remove(), 320); }, 3800);
}

// ── Confirm Modal ────────────────────────────────────────────────────────────
function openConfirmModal(action, title='Hapus Data', msg='Yakin ingin menghapus ini? Tindakan ini tidak bisa dibatalkan.') {
  document.getElementById('confirmModalTitle').textContent = title;
  document.getElementById('confirmModalMsg').textContent   = msg;
  document.getElementById('confirmModalForm').action = action;
  document.getElementById('confirmModal').classList.add('open');
}
function closeConfirmModal() {
  document.getElementById('confirmModal').classList.remove('open');
}
document.getElementById('confirmModal').addEventListener('click', function(e) {
  if (e.target === this) closeConfirmModal();
});

// ── Validation / Info Modal ───────────────────────────────────────────────
function openValidationModal(msg, title='Perhatian', type='warning') {
  document.getElementById('validationModalTitle').textContent = title;
  document.getElementById('validationModalMsg').textContent   = msg;
  document.getElementById('validationModal').classList.add('open');
}
function closeValidationModal() {
  document.getElementById('validationModal').classList.remove('open');
}
document.getElementById('validationModal').addEventListener('click', function(e) {
  if (e.target === this) closeValidationModal();
});
document.getElementById('logoutModal').addEventListener('click', function(e) {
  if (e.target === this) this.classList.remove('open');
});

// ── Page loading ─────────────────────────────────────────────────────────────
function showPageLoading() { document.getElementById('pageLoading').classList.add('show'); }
function hidePageLoading() { document.getElementById('pageLoading').classList.remove('show'); }

// ── Helpers ───────────────────────────────────────────────────────────────────
function formatRupiah(n) {
  return new Intl.NumberFormat('id-ID').format(n);
}
</script>

<?= $this->renderSection('scripts') ?>
</body>
</html>
