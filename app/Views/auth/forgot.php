<?php echo view('auth/_header', ['title' => $title ?? 'Lupa Password — CATAT']); ?>

    <div class="auth-logo" style="background: linear-gradient(135deg,#f59e0b,#fbbf24);">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
      </svg>
    </div>
    <h1 class="text-2xl font-extrabold text-slate-900 mb-1">Lupa Password?</h1>
    <p class="text-sm text-slate-500 mb-7">Masukkan email yang terdaftar. Kami akan memverifikasi akun kamu.</p>

    <form id="forgotForm">
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-input" placeholder="email@kamu.com" required autocomplete="email"/>
      </div>

      <button type="submit" class="btn-primary" style="background:linear-gradient(135deg,#f59e0b,#fbbf24);box-shadow:0 4px 14px rgba(245,158,11,.3);">
        Verifikasi Email
      </button>
    </form>

    <div class="divider">atau</div>

    <p class="text-center text-sm text-slate-500">
      Ingat password?
      <a href="<?= base_url('auth/login') ?>" class="link">Kembali masuk</a>
    </p>

    <p class="text-center text-xs text-slate-400 mt-5">
      © <?= date('Y') ?> CATAT — Pencatatan Keuangan
    </p>

<?php echo view('auth/_footer'); ?>
<script>
submitAuthForm('forgotForm', '<?= base_url('auth/forgot') ?>', 'Memverifikasi email…');
</script>
