<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= esc($title ?? 'CATAT') ?></title>
  <meta name="csrf-token" content="<?= csrf_hash() ?>"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    *, body { font-family: 'Plus Jakarta Sans', sans-serif; }

    /* Background mesh */
    .auth-bg {
      min-height: 100vh;
      background: #f0f4ff;
      background-image:
        radial-gradient(ellipse 80% 60% at 20% 10%, rgba(59,110,246,.13) 0%, transparent 70%),
        radial-gradient(ellipse 60% 50% at 80% 80%, rgba(99,102,241,.10) 0%, transparent 65%);
      display: flex; align-items: center; justify-content: center;
      padding: 16px;
    }

    .auth-card {
      background: #fff;
      border-radius: 24px;
      box-shadow: 0 8px 40px rgba(36,82,232,.10), 0 2px 8px rgba(0,0,0,.04);
      width: 100%; max-width: 420px;
      padding: 36px 32px;
      animation: cardIn .35s cubic-bezier(.34,1.3,.64,1);
    }
    @keyframes cardIn { from { opacity:0; transform:translateY(18px) scale(.97); } to { opacity:1; transform:none; } }

    .auth-logo {
      width: 44px; height: 44px; border-radius: 14px;
      background: linear-gradient(135deg, #2452e8, #6091fa);
      display: flex; align-items: center; justify-content: center;
      box-shadow: 0 4px 14px rgba(36,82,232,.35);
      margin-bottom: 20px;
    }

    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }

    .form-input {
      width: 100%; padding: 11px 14px; font-size: 14px;
      border-radius: 12px; border: 1.5px solid #e5e7eb;
      outline: none; transition: border-color .15s, box-shadow .15s;
      color: #111827; background: #fafafa;
      box-sizing: border-box;
    }
    .form-input:focus { border-color: #3b6ef6; box-shadow: 0 0 0 3px rgba(59,110,246,.13); background:#fff; }
    .form-input.error { border-color: #ef4444; box-shadow: 0 0 0 3px rgba(239,68,68,.10); }

    .input-wrap { position: relative; }
    .input-icon { position:absolute; right:13px; top:50%; transform:translateY(-50%); cursor:pointer; color:#9ca3af; }
    .input-icon:hover { color: #6b7280; }

    .btn-primary {
      width: 100%; padding: 12px; font-size: 14.5px; font-weight: 700;
      border-radius: 12px; border: none; cursor: pointer;
      background: linear-gradient(135deg, #2452e8 0%, #3b6ef6 100%);
      color: #fff;
      box-shadow: 0 4px 14px rgba(36,82,232,.28);
      transition: all .18s; position: relative; overflow: hidden;
    }
    .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(36,82,232,.38); }
    .btn-primary:active { transform: translateY(0); }
    .btn-primary:disabled { opacity:.65; cursor:not-allowed; transform:none; }

    /* Loading spinner inside button */
    .btn-spinner {
      display: inline-block; width: 16px; height: 16px;
      border: 2px solid rgba(255,255,255,.4);
      border-top-color: #fff;
      border-radius: 50%;
      animation: spin .7s linear infinite;
      vertical-align: middle; margin-right: 6px;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* Loading overlay */
    .loading-overlay {
      position: fixed; inset: 0; background: rgba(15,23,42,.35);
      backdrop-filter: blur(3px); z-index: 9000;
      display: flex; align-items: center; justify-content: center;
      opacity: 0; pointer-events: none; transition: opacity .2s;
    }
    .loading-overlay.show { opacity: 1; pointer-events: auto; }
    .loading-card {
      background: #fff; border-radius: 20px; padding: 28px 32px;
      text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,.2);
    }
    .loader-ring {
      width: 48px; height: 48px; margin: 0 auto 14px;
      border: 4px solid #e5e7eb; border-top-color: #2452e8;
      border-radius: 50%; animation: spin .75s linear infinite;
    }

    /* Modal */
    .modal-backdrop {
      position: fixed; inset: 0; background: rgba(15,23,42,.45);
      z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 16px;
      backdrop-filter: blur(4px);
      opacity: 0; pointer-events: none; transition: opacity .2s;
    }
    .modal-backdrop.open { opacity: 1; pointer-events: auto; }
    .modal-box {
      background: #fff; border-radius: 20px; width: 100%; max-width: 360px;
      box-shadow: 0 20px 60px rgba(0,0,0,.2);
      transform: scale(.93) translateY(12px);
      transition: transform .25s cubic-bezier(.34,1.3,.64,1), opacity .2s;
      opacity: 0;
    }
    .modal-backdrop.open .modal-box { transform: scale(1) translateY(0); opacity: 1; }
    .modal-icon {
      width: 56px; height: 56px; border-radius: 16px;
      display: flex; align-items: center; justify-content: center; margin: 0 auto 14px;
    }
    .modal-icon.error { background: #fee2e2; }
    .modal-icon.success { background: #dcfce7; }
    .modal-icon.info { background: #e0e9ff; }

    .divider { display:flex; align-items:center; gap:10px; margin:18px 0; color:#9ca3af; font-size:12px; }
    .divider::before, .divider::after { content:''; flex:1; height:1px; background:#f0f0f0; }

    a.link { color: #2452e8; font-weight: 600; text-decoration: none; }
    a.link:hover { text-decoration: underline; }

    @media (max-width: 440px) {
      .auth-card { padding: 28px 20px; border-radius: 20px; }
    }
  </style>
</head>
<body>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="loading-overlay">
  <div class="loading-card">
    <div class="loader-ring"></div>
    <p id="loadingText" class="text-sm font-semibold text-slate-700">Memproses…</p>
    <p class="text-xs text-slate-400 mt-1">Mohon tunggu sebentar</p>
  </div>
</div>

<!-- Alert Modal -->
<div id="alertModal" class="modal-backdrop">
  <div class="modal-box">
    <div class="p-6 text-center">
      <div class="modal-icon" id="alertIcon">
        <!-- icon injected by JS -->
      </div>
      <h3 class="text-base font-bold text-slate-800 mb-1" id="alertTitle">Perhatian</h3>
      <p class="text-sm text-slate-500 mb-5" id="alertMsg"></p>
      <button onclick="closeAlert()" id="alertBtn"
              class="w-full py-2.5 rounded-xl bg-blue-600 text-white font-semibold text-sm hover:bg-blue-700 transition-colors">
        Mengerti
      </button>
    </div>
  </div>
</div>

<div class="auth-bg">
  <div class="auth-card">
