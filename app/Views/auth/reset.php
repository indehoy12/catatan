<?php echo view('auth/_header', ['title' => $title ?? 'Reset Password — CATAT']); ?>

    <div class="auth-logo" style="background: linear-gradient(135deg,#10b981,#34d399);">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/>
      </svg>
    </div>
    <h1 class="text-2xl font-extrabold text-slate-900 mb-1">Buat Password Baru</h1>
    <p class="text-sm text-slate-500 mb-1">Akun: <span class="font-semibold text-slate-700"><?= esc($email ?? '') ?></span></p>
    <p class="text-xs text-slate-400 mb-7">Masukkan password baru yang aman untuk akun kamu.</p>

    <form id="resetForm">
      <input type="hidden" name="email" value="<?= esc($email ?? '') ?>"/>

      <div class="form-group">
        <label class="form-label">Password Baru <span class="text-slate-400 font-normal">(min. 6 karakter)</span></label>
        <div class="input-wrap">
          <input type="password" id="newPwd" name="password" class="form-input" placeholder="••••••••" required style="padding-right:44px" autocomplete="new-password"/>
          <span class="input-icon" onclick="togglePassword('newPwd', this)" title="Tampilkan/sembunyikan">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </span>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Konfirmasi Password Baru</label>
        <div class="input-wrap">
          <input type="password" id="confirmPwd" name="confirm_password" class="form-input" placeholder="••••••••" required style="padding-right:44px" autocomplete="new-password"/>
          <span class="input-icon" onclick="togglePassword('confirmPwd', this)" title="Tampilkan/sembunyikan">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </span>
        </div>
      </div>

      <!-- Match indicator -->
      <div id="matchHint" class="mb-4 text-xs hidden"></div>

      <button type="submit" class="btn-primary" style="background:linear-gradient(135deg,#10b981,#34d399);box-shadow:0 4px 14px rgba(16,185,129,.3);">
        Simpan Password Baru
      </button>
    </form>

    <div class="divider">atau</div>

    <p class="text-center text-sm text-slate-500">
      <a href="<?= base_url('auth/login') ?>" class="link">← Kembali ke halaman masuk</a>
    </p>

    <p class="text-center text-xs text-slate-400 mt-5">
      © <?= date('Y') ?> CATAT — Pencatatan Keuangan
    </p>

<?php echo view('auth/_footer'); ?>
<script>
submitAuthForm('resetForm', '<?= base_url('auth/reset') ?>', 'Menyimpan password baru…');

// Match indicator
const p1 = document.getElementById('newPwd');
const p2 = document.getElementById('confirmPwd');
const hint = document.getElementById('matchHint');

function checkMatch() {
  if (!p2.value) { hint.classList.add('hidden'); return; }
  hint.classList.remove('hidden');
  if (p1.value === p2.value) {
    hint.textContent = '✓ Password cocok';
    hint.className = 'mb-4 text-xs text-green-600 font-semibold';
  } else {
    hint.textContent = '✗ Password tidak cocok';
    hint.className = 'mb-4 text-xs text-red-500 font-semibold';
  }
}
p1.addEventListener('input', checkMatch);
p2.addEventListener('input', checkMatch);
</script>
