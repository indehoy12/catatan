<?php echo view('auth/_header', ['title' => $title ?? 'Masuk — CATAT']); ?>

    <!-- Logo & Heading -->
    <div class="auth-logo">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
      </svg>
    </div>
    <h1 class="text-2xl font-extrabold text-slate-900 mb-1">Selamat Datang</h1>
    <p class="text-sm text-slate-500 mb-7">Masuk ke akun <span class="font-bold text-blue-600">CATAT</span> kamu</p>

    <form id="loginForm">
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-input" placeholder="email@kamu.com" required autocomplete="email"/>
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <div class="input-wrap">
          <input type="password" id="loginPwd" name="password" class="form-input" placeholder="••••••••" required style="padding-right:44px" autocomplete="current-password"/>
          <span class="input-icon" onclick="togglePassword('loginPwd', this)" title="Tampilkan/sembunyikan">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </span>
        </div>
      </div>

      <div class="flex justify-end mb-5">
        <a href="<?= base_url('auth/forgot') ?>" class="link text-xs">Lupa password?</a>
      </div>

      <button type="submit" class="btn-primary">Masuk</button>
    </form>

    <div class="divider">atau</div>

    <p class="text-center text-sm text-slate-500">
      Belum punya akun?
      <a href="<?= base_url('auth/register') ?>" class="link">Daftar sekarang</a>
    </p>

    <p class="text-center text-xs text-slate-400 mt-5">
      © <?= date('Y') ?> CATAT — Pencatatan Keuangan
    </p>

<?php echo view('auth/_footer'); ?>
<script>
submitAuthForm('loginForm', '<?= base_url('auth/login') ?>', 'Memeriksa kredensial…');
</script>
