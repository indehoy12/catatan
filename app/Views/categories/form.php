<?php
$isEdit       = !empty($cat);
$catColor     = $cat['color'] ?? '#2452e8';  // ← FIX: ambil dulu ke variabel lokal
$catIcon      = $cat['icon']  ?? 'tag';       //    supaya null-safe di semua baris
$catName      = $cat['name']  ?? '';
$catType      = $cat['type']  ?? old('type') ?? '';
$catDesc      = $cat['description'] ?? '';

$icons = [
  'briefcase','gift','shopping-bag','trending-up','code','plus-circle',
  'coffee','truck','shopping-cart','zap','heart','music','book','minus-circle',
  'home','star','award','camera','globe','phone','mail','map-pin','clock','users',
  'package','layers','box','archive','bar-chart-2','pie-chart','dollar-sign','tag',
];
?>

<div class="max-w-lg mx-auto">

  <div class="flex items-center gap-3 mb-5">
    <a href="<?= base_url('categories') ?>" class="p-2 rounded-xl bg-white shadow-card text-slate-500 hover:text-brand-600 transition-colors">
      <i data-feather="arrow-left" class="w-4 h-4"></i>
    </a>
    <div>
      <h1 class="text-base font-bold text-slate-800"><?= $isEdit ? 'Edit Kategori' : 'Tambah Kategori' ?></h1>
      <p class="text-xs text-slate-400"><?= $isEdit ? esc($catName) : 'Buat kategori baru' ?></p>
    </div>
  </div>

  <?php if ($isEdit && isset($is_global) && $is_global): ?>
    <div class="mb-4 px-4 py-3 bg-blue-50 border border-blue-200 text-blue-700 text-sm rounded-xl flex items-start gap-2">
      <i data-feather="info" class="w-4 h-4 flex-shrink-0 mt-0.5"></i>
      <div>
        <p class="font-semibold">Kategori Global</p>
        <p class="text-xs mt-0.5">Perubahan ini hanya akan berlaku untuk akunmu. Kategori global asli tetap ada untuk pengguna lain. Sebuah salinan pribadi akan dibuat otomatis.</p>
      </div>
    </div>
  <?php endif; ?>

  <?php if (session('errors')): ?>
    <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl space-y-1">
      <?php foreach (session('errors') as $err): ?>
        <p class="flex items-center gap-1.5"><i data-feather="alert-circle" class="w-3.5 h-3.5"></i> <?= esc($err) ?></p>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form action="<?= $isEdit ? base_url('categories/update/'.$cat['id']) : base_url('categories/store') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="bg-white rounded-2xl shadow-card p-6 space-y-5">

      <!-- Preview -->
      <div class="flex items-center justify-center py-3">
        <div id="iconPreview" class="w-16 h-16 rounded-2xl flex items-center justify-center" style="background:<?= esc($catColor) ?>1a">
          <i data-feather="<?= esc($catIcon) ?>" class="w-7 h-7" style="stroke:<?= esc($catColor) ?>"></i>
        </div>
      </div>

      <!-- Nama -->
      <div>
        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Nama Kategori *</label>
        <input type="text" name="name"
               value="<?= esc($isEdit ? $catName : old('name')) ?>"
               placeholder="Contoh: Makanan, Gaji..."
               required class="form-input">
      </div>

      <!-- Tipe -->
      <div>
        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Tipe *</label>
        <div class="grid grid-cols-2 gap-3">
          <label class="type-label flex items-center gap-2 sm:gap-3 p-3 sm:p-3.5 rounded-xl border-2 border-slate-100 cursor-pointer transition-all hover:border-slate-200">
            <input type="radio" name="type" value="income" class="sr-only type-radio"
                   <?= $catType === 'income' ? 'checked' : '' ?>>
            <div class="w-8 h-8 bg-income-light rounded-lg flex items-center justify-center flex-shrink-0">
              <i data-feather="trending-up" class="w-4 h-4 text-income-dark"></i>
            </div>
            <div class="min-w-0"><p class="text-sm font-bold text-slate-700 truncate">Pemasukan</p><p class="text-xs text-slate-400">Income</p></div>
          </label>
          <label class="type-label flex items-center gap-2 sm:gap-3 p-3 sm:p-3.5 rounded-xl border-2 border-slate-100 cursor-pointer transition-all hover:border-slate-200">
            <input type="radio" name="type" value="expense" class="sr-only type-radio"
                   <?= $catType === 'expense' ? 'checked' : '' ?>>
            <div class="w-8 h-8 bg-expense-light rounded-lg flex items-center justify-center flex-shrink-0">
              <i data-feather="trending-down" class="w-4 h-4 text-expense-dark"></i>
            </div>
            <div class="min-w-0"><p class="text-sm font-bold text-slate-700 truncate">Pengeluaran</p><p class="text-xs text-slate-400">Expense</p></div>
          </label>
        </div>
      </div>

      <!-- Warna -->
      <div>
        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Warna</label>
        <div class="flex items-center gap-2 flex-wrap">
          <?php foreach (['#16a34a','#dc2626','#2452e8','#d97706','#3b82f6','#db2777','#0891b2','#9333ea','#ea580c','#65a30d','#0284c7','#6b7280'] as $color): ?>
          <button type="button"
                  class="color-btn w-7 h-7 rounded-full transition-all hover:scale-110 active:scale-95 border-2 border-transparent"
                  style="background:<?= $color ?>;<?= $catColor === $color ? 'border-color:'.$color.';box-shadow:0 0 0 3px '.$color.'44' : '' ?>"
                  data-color="<?= $color ?>"></button>
          <?php endforeach; ?>
          <input type="color" id="customColor" class="w-7 h-7 rounded-full cursor-pointer border-2 border-slate-200" title="Warna custom" value="<?= esc($catColor) ?>">
        </div>
        <input type="hidden" name="color" id="colorInput" value="<?= esc($catColor) ?>">
      </div>

      <!-- Icon -->
      <div>
        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Ikon</label>
        <div class="grid grid-cols-6 sm:grid-cols-8 gap-1.5">
          <?php foreach ($icons as $icon): ?>
          <button type="button"
                  class="icon-btn w-10 h-10 sm:w-9 sm:h-9 rounded-xl flex items-center justify-center border-2 transition-all active:scale-95 <?= $catIcon === $icon ? 'border-brand-500 bg-brand-50' : 'border-slate-100 hover:border-brand-200 hover:bg-brand-50' ?>"
                  data-icon="<?= $icon ?>">
            <i data-feather="<?= esc($icon) ?>" class="w-4 h-4 text-slate-500 pointer-events-none"></i>
          </button>
          <?php endforeach; ?>
        </div>
        <input type="hidden" name="icon" id="iconInput" value="<?= esc($catIcon) ?>">
      </div>

      <!-- Deskripsi -->
      <div>
        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Deskripsi (opsional)</label>
        <textarea name="description" rows="2" placeholder="Deskripsi kategori..." class="form-input resize-none"><?= esc($isEdit ? $catDesc : old('description')) ?></textarea>
      </div>

      <button type="submit" class="w-full py-3.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm rounded-xl transition-colors shadow-sm flex items-center justify-center gap-2">
        <i data-feather="save" class="w-4 h-4"></i>
        <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Kategori' ?>
      </button>

    </div>
  </form>
</div>

<script>
let selectedColor = '<?= esc($catColor) ?>';
let selectedIcon  = '<?= esc($catIcon) ?>';

function updatePreview() {
  const preview = document.getElementById('iconPreview');
  preview.style.background = selectedColor + '1a';
  // Buat ulang SVG preview langsung, tanpa feather.replace() agar ikon grid tidak berubah
  const svgMap = {
    'briefcase': '<path d="M20 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"></path><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>',
    'gift': '<polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path>',
    'shopping-bag': '<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path>',
    'trending-up': '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline>',
    'trending-down': '<polyline points="23 18 13.5 8.5 8.5 13.5 1 6"></polyline><polyline points="17 18 23 18 23 12"></polyline>',
    'code': '<polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline>',
    'plus-circle': '<circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line>',
    'coffee': '<path d="M18 8h1a4 4 0 0 1 0 8h-1"></path><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"></path><line x1="6" y1="1" x2="6" y2="4"></line><line x1="10" y1="1" x2="10" y2="4"></line><line x1="14" y1="1" x2="14" y2="4"></line>',
    'truck': '<rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle>',
    'shopping-cart': '<circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>',
    'zap': '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>',
    'heart': '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>',
    'music': '<path d="M9 18V5l12-2v13"></path><circle cx="6" cy="18" r="3"></circle><circle cx="18" cy="16" r="3"></circle>',
    'book': '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>',
    'minus-circle': '<circle cx="12" cy="12" r="10"></circle><line x1="8" y1="12" x2="16" y2="12"></line>',
    'home': '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline>',
    'star': '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>',
    'award': '<circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>',
    'camera': '<path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle>',
    'globe': '<circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>',
    'phone': '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.77 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"></path>',
    'mail': '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline>',
    'map-pin': '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle>',
    'clock': '<circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline>',
    'users': '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>',
    'package': '<line x1="16.5" y1="9.4" x2="7.5" y2="4.21"></line><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line>',
    'layers': '<polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline>',
    'box': '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>',
    'archive': '<polyline points="21 8 21 21 3 21 3 8"></polyline><rect x="1" y="3" width="22" height="5"></rect><line x1="10" y1="12" x2="14" y2="12"></line>',
    'bar-chart-2': '<line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line>',
    'pie-chart': '<path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path><path d="M22 12A10 10 0 0 0 12 2v10z"></path>',
    'dollar-sign': '<line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>',
    'tag': '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line>',
  };
  const paths = svgMap[selectedIcon] || svgMap['tag'];
  preview.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="${selectedColor}" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">${paths}</svg>`;
}

document.querySelectorAll('.color-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    selectedColor = btn.dataset.color;
    document.getElementById('colorInput').value = selectedColor;
    document.querySelectorAll('.color-btn').forEach(b => { b.style.borderColor=''; b.style.boxShadow=''; });
    btn.style.borderColor = selectedColor;
    btn.style.boxShadow = `0 0 0 3px ${selectedColor}44`;
    updatePreview();
  });
});

document.getElementById('customColor').addEventListener('input', e => {
  selectedColor = e.target.value;
  document.getElementById('colorInput').value = selectedColor;
  document.querySelectorAll('.color-btn').forEach(b => { b.style.borderColor=''; b.style.boxShadow=''; });
  updatePreview();
});

document.querySelectorAll('.icon-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    selectedIcon = btn.dataset.icon;
    document.getElementById('iconInput').value = selectedIcon;
    document.querySelectorAll('.icon-btn').forEach(b => { b.classList.remove('border-brand-500','bg-brand-50'); b.classList.add('border-slate-100'); });
    btn.classList.add('border-brand-500','bg-brand-50');
    btn.classList.remove('border-slate-100');
    updatePreview();
  });
});

function updateTypeStyle() {
  document.querySelectorAll('.type-label').forEach(l => {
    const r = l.querySelector('.type-radio');
    const color = r.value === 'income' ? '#16a34a' : '#dc2626';
    l.style.borderColor = r.checked ? color : '';
    l.style.background  = r.checked ? color + '0d' : '';
  });
}
document.querySelectorAll('.type-radio').forEach(r => r.addEventListener('change', updateTypeStyle));
updateTypeStyle();

feather.replace({'stroke-width':1.75, width:16, height:16});
// Render preview awal setelah feather.replace selesai
updatePreview();
</script>
