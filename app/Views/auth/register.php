<?php echo view('auth/_header', ['title' => $title ?? 'Daftar — CATAT']); ?>

    <div class="auth-logo">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
      </svg>
    </div>
    <h1 class="text-2xl font-extrabold text-slate-900 mb-1">Buat Akun Baru</h1>
    <p class="text-sm text-slate-500 mb-7">Daftar dan mulai catat keuanganmu bersama <span class="font-bold text-blue-600">CATAT</span></p>

    <form id="registerForm">
      <div class="form-group">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-input" placeholder="Nama kamu" required autocomplete="name"/>
      </div>

      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-input" placeholder="email@kamu.com" required autocomplete="email"/>
      </div>

      <div class="form-group">
        <label class="form-label">Password <span class="text-slate-400 font-normal">(min. 6 karakter)</span></label>
        <div class="input-wrap">
          <input type="password" id="regPwd" name="password" class="form-input" placeholder="••••••••" required style="padding-right:44px" autocomplete="new-password"/>
          <span class="input-icon" onclick="togglePassword('regPwd', this)" title="Tampilkan/sembunyikan">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </span>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Konfirmasi Password</label>
        <div class="input-wrap">
          <input type="password" id="regConfirm" name="confirm_password" class="form-input" placeholder="••••••••" required style="padding-right:44px" autocomplete="new-password"/>
          <span class="input-icon" onclick="togglePassword('regConfirm', this)" title="Tampilkan/sembunyikan">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </span>
        </div>
      </div>

      <!-- Password strength indicator -->
      <div id="strengthBar" class="mb-4 hidden">
        <div class="flex gap-1 mb-1">
          <div id="s1" class="h-1 flex-1 rounded-full bg-slate-200 transition-colors"></div>
          <div id="s2" class="h-1 flex-1 rounded-full bg-slate-200 transition-colors"></div>
          <div id="s3" class="h-1 flex-1 rounded-full bg-slate-200 transition-colors"></div>
        </div>
        <p id="strengthLabel" class="text-xs text-slate-400"></p>
      </div>

      <button type="submit" class="btn-primary">Daftar Sekarang</button>
    </form>

    <div class="divider">atau</div>

    <p class="text-center text-sm text-slate-500">
      Sudah punya akun?
      <a href="<?= base_url('auth/login') ?>" class="link">Masuk di sini</a>
    </p>

    <p class="text-center text-xs text-slate-400 mt-5">
      © <?= date('Y') ?> CATAT — Pencatatan Keuangan
    </p>

<?php echo view('auth/_footer'); ?>
<script>
submitAuthForm('registerForm', '<?= base_url('auth/register') ?>', 'Membuat akun…');

// Password strength
const pwdInput = document.getElementById('regPwd');
pwdInput.addEventListener('input', function () {
  const val = this.value;
  const bar = document.getElementById('strengthBar');
  if (!val) { bar.classList.add('hidden'); return; }
  bar.classList.remove('hidden');

  let score = 0;
  if (val.length >= 6) score++;
  if (val.length >= 10) score++;
  if (/[0-9]/.test(val) && /[a-zA-Z]/.test(val)) score++;

  const colors  = ['bg-red-400', 'bg-yellow-400', 'bg-green-500'];
  const labels  = ['Lemah', 'Sedang', 'Kuat'];
  const txtCols = ['text-red-500', 'text-yellow-500', 'text-green-600'];

  for (let i = 1; i <= 3; i++) {
    const el = document.getElementById('s' + i);
    el.className = 'h-1 flex-1 rounded-full transition-colors ' + (i <= score ? colors[score - 1] : 'bg-slate-200');
  }
  const lbl = document.getElementById('strengthLabel');
  lbl.textContent = 'Password ' + (labels[score - 1] || 'Lemah');
  lbl.className = 'text-xs ' + (txtCols[score - 1] || 'text-red-500');
});
</script>
