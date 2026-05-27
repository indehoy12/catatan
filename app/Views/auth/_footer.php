  </div><!-- /auth-card -->
</div><!-- /auth-bg -->

<script>
// ── Loading overlay ──────────────────────────────────────────────────────────
function showLoading(text = 'Memproses…') {
  document.getElementById('loadingText').textContent = text;
  document.getElementById('loadingOverlay').classList.add('show');
}
function hideLoading() {
  document.getElementById('loadingOverlay').classList.remove('show');
}

// ── Alert modal ──────────────────────────────────────────────────────────────
const iconSvg = {
  error: `<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>`,
  success: `<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>`,
  info: `<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#2452e8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`,
};

let _alertCallback = null;

function showAlert(type, title, msg, callback) {
  const iconEl = document.getElementById('alertIcon');
  iconEl.className = 'modal-icon ' + type;
  iconEl.innerHTML = iconSvg[type] || iconSvg.info;
  document.getElementById('alertTitle').textContent = title;
  document.getElementById('alertMsg').textContent   = msg;

  const btn = document.getElementById('alertBtn');
  btn.className = 'w-full py-2.5 rounded-xl font-semibold text-sm text-white transition-colors ';
  btn.className += (type === 'error') ? 'bg-red-600 hover:bg-red-700' : (type === 'success') ? 'bg-green-600 hover:bg-green-700' : 'bg-blue-600 hover:bg-blue-700';

  _alertCallback = callback || null;
  document.getElementById('alertModal').classList.add('open');
}

function closeAlert() {
  document.getElementById('alertModal').classList.remove('open');
  if (_alertCallback) { _alertCallback(); _alertCallback = null; }
}

// ── Toggle password visibility ───────────────────────────────────────────────
function togglePassword(inputId, iconEl) {
  const inp = document.getElementById(inputId);
  if (!inp) return;
  const isHidden = inp.type === 'password';
  inp.type = isHidden ? 'text' : 'password';
  iconEl.innerHTML = isHidden
    ? `<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>`
    : `<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`;
}

// ── Generic AJAX form submit ─────────────────────────────────────────────────
function submitAuthForm(formId, url, loadingText, onSuccess) {
  const form = document.getElementById(formId);
  if (!form) return;

  form.addEventListener('submit', async function(e) {
    e.preventDefault();
    showLoading(loadingText || 'Memproses…');

    try {
      const data = new FormData(form);
      const csrfMeta  = document.querySelector('meta[name="csrf-token"]');
      const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
      const res  = await fetch(url, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken },
        body: data
      });
      // Perbarui CSRF token dari response header untuk request berikutnya
      const newCsrf = res.headers.get('X-CSRF-TOKEN');
      if (newCsrf && csrfMeta) csrfMeta.setAttribute('content', newCsrf);
      const json = await res.json();

      hideLoading();

      if (json.success) {
        if (json.redirect) {
          showAlert('success', 'Berhasil!', json.message || 'Memuat halaman…', () => {
            showLoading('Mengalihkan…');
            window.location.href = json.redirect;
          });
        } else {
          onSuccess && onSuccess(json);
        }
      } else {
        showAlert('error', 'Terjadi Kesalahan', json.message || 'Terjadi kesalahan. Coba lagi.');
      }
    } catch (err) {
      hideLoading();
      showAlert('error', 'Koneksi Gagal', 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda.');
    }
  });
}
</script>
</body>
</html>
