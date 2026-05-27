<?php
function rupiah($n)
{
    return 'Rp ' . number_format($n, 0, ',', '.');
}
$userId = session()->get('user_id');
$incomeCategories  = array_filter($categories, fn ($c) => $c['type'] === 'income');
$expenseCategories = array_filter($categories, fn ($c) => $c['type'] === 'expense');
?>

<div class="flex items-center justify-between mb-5">
  <div>
    <h1 class="text-base font-bold text-slate-800">Kelola Kategori</h1>
    <p class="text-xs text-slate-400">Atur kategori pemasukan & pengeluaran</p>
  </div>
  <a href="<?= base_url('categories/create') ?>"
     class="flex items-center gap-1.5 px-4 py-2 bg-brand-600 text-white text-sm font-semibold rounded-xl hover:bg-brand-700 transition-colors shadow-sm">
    <i data-feather="plus" class="w-3.5 h-3.5"></i>
    <span class="hidden sm:inline">Tambah Kategori</span>
    <span class="sm:hidden">Tambah</span>
  </a>
</div>

<?php if (session('success')): ?>
  <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl flex items-center gap-2">
    <i data-feather="check-circle" class="w-4 h-4 flex-shrink-0"></i>
    <?= session('success') ?>
  </div>
<?php endif; ?>
<?php if (session('error')): ?>
  <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl flex items-center gap-2">
    <i data-feather="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
    <?= session('error') ?>
  </div>
<?php endif; ?>

<!-- Keterangan badge -->
<div class="mb-4 flex flex-wrap items-center gap-3 text-xs text-slate-400">
  <span class="flex items-center gap-1.5">
    <span class="inline-block w-2 h-2 rounded-full bg-slate-300"></span>
    Kategori global (bisa diedit/dihapus — hanya berpengaruh ke akunmu)
  </span>
  <span class="flex items-center gap-1.5">
    <span class="inline-block w-2 h-2 rounded-full bg-brand-400"></span>
    Kategori milikmu
  </span>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-4">

  <!-- Pemasukan -->
  <div class="bg-white rounded-2xl shadow-card overflow-hidden">
    <div class="flex items-center gap-3 px-5 py-3.5 border-b border-slate-100" style="background:linear-gradient(135deg,#dcfce7,#f0fdf4)">
      <div class="w-8 h-8 bg-income rounded-xl flex items-center justify-center">
        <i data-feather="trending-up" class="w-4 h-4 text-white"></i>
      </div>
      <div>
        <h2 class="text-sm font-bold text-income-dark">Kategori Pemasukan</h2>
        <p class="text-xs text-income-dark/60"><?= count($incomeCategories) ?> kategori</p>
      </div>
    </div>
    <?php if (empty($incomeCategories)): ?>
      <div class="py-10 text-center text-slate-300 text-sm">Belum ada kategori pemasukan</div>
    <?php else: ?>
    <div class="divide-y divide-slate-50">
      <?php foreach ($incomeCategories as $cat): ?>
      <?php
        $isOwned  = !empty($cat['user_id']) && (int)$cat['user_id'] === (int)$userId;
        $isGlobal = empty($cat['user_id']);
        $canEdit  = $isOwned || $isGlobal;
      ?>
      <div class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50/60 transition-colors">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:<?= esc($cat['color']) ?>1a">
          <i data-feather="<?= esc($cat['icon']) ?>" class="w-3.5 h-3.5" style="stroke:<?= esc($cat['color']) ?>"></i>
        </div>
        <div class="flex-1 min-w-0">
          <div class="flex items-center gap-1.5">
            <p class="text-sm font-semibold text-slate-800"><?= esc($cat['name']) ?></p>
            <?php if ($isGlobal): ?>
              <span class="text-[10px] px-1.5 py-0.5 bg-blue-50 text-blue-400 rounded-md">Global</span>
            <?php endif; ?>
          </div>
          <p class="text-xs text-slate-400"><?= number_format($cat['transaction_count']) ?> transaksi &middot; <?= rupiah($cat['total_amount']) ?></p>
        </div>
        <div class="flex items-center gap-1">
          <?php if ($canEdit): ?>
            <a href="<?= base_url('categories/edit/'.$cat['id']) ?>"
               class="p-1.5 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors"
               title="<?= $isGlobal ? 'Edit (akan disalin ke kategori pribadimu)' : 'Edit' ?>">
              <i data-feather="edit-2" style="width:13px;height:13px"></i>
            </a>
            <?php if ($isGlobal): ?>
              <!-- Kategori global: hapus = sembunyikan dari daftar user ini -->
              <button onclick="openConfirmModal(
                  '<?= base_url('categories/delete/'.$cat['id']) ?>',
                  'Sembunyikan Kategori Global',
                  'Kategori &quot;<?= esc($cat['name']) ?>&quot; akan disembunyikan dari daftarmu. Pengguna lain tidak terpengaruh. Lanjutkan?'
                )"
                class="p-1.5 rounded-lg text-slate-400 hover:text-expense hover:bg-expense-light transition-colors"
                title="Sembunyikan dari daftarmu">
                <i data-feather="eye-off" style="width:13px;height:13px"></i>
              </button>
            <?php elseif ($cat['transaction_count'] == 0): ?>
              <button onclick="openConfirmModal('<?= base_url('categories/delete/'.$cat['id']) ?>','Hapus Kategori','Yakin ingin menghapus kategori &quot;<?= esc($cat['name']) ?>&quot;?')"
                      class="p-1.5 rounded-lg text-slate-400 hover:text-expense hover:bg-expense-light transition-colors" title="Hapus">
                <i data-feather="trash-2" style="width:13px;height:13px"></i>
              </button>
            <?php else: ?>
              <span class="p-1.5 rounded-lg text-slate-200 cursor-not-allowed" title="Tidak bisa dihapus — ada transaksi">
                <i data-feather="trash-2" style="width:13px;height:13px"></i>
              </span>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Pengeluaran -->
  <div class="bg-white rounded-2xl shadow-card overflow-hidden">
    <div class="flex items-center gap-3 px-5 py-3.5 border-b border-slate-100" style="background:linear-gradient(135deg,#fee2e2,#fff5f5)">
      <div class="w-8 h-8 bg-expense rounded-xl flex items-center justify-center">
        <i data-feather="trending-down" class="w-4 h-4 text-white"></i>
      </div>
      <div>
        <h2 class="text-sm font-bold text-expense-dark">Kategori Pengeluaran</h2>
        <p class="text-xs text-expense-dark/60"><?= count($expenseCategories) ?> kategori</p>
      </div>
    </div>
    <?php if (empty($expenseCategories)): ?>
      <div class="py-10 text-center text-slate-300 text-sm">Belum ada kategori pengeluaran</div>
    <?php else: ?>
    <div class="divide-y divide-slate-50">
      <?php foreach ($expenseCategories as $cat): ?>
      <?php
        $isOwned  = !empty($cat['user_id']) && (int)$cat['user_id'] === (int)$userId;
        $isGlobal = empty($cat['user_id']);
        $canEdit  = $isOwned || $isGlobal;
      ?>
      <div class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50/60 transition-colors">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:<?= esc($cat['color']) ?>1a">
          <i data-feather="<?= esc($cat['icon']) ?>" class="w-3.5 h-3.5" style="stroke:<?= esc($cat['color']) ?>"></i>
        </div>
        <div class="flex-1 min-w-0">
          <div class="flex items-center gap-1.5">
            <p class="text-sm font-semibold text-slate-800"><?= esc($cat['name']) ?></p>
            <?php if ($isGlobal): ?>
              <span class="text-[10px] px-1.5 py-0.5 bg-blue-50 text-blue-400 rounded-md">Global</span>
            <?php endif; ?>
          </div>
          <p class="text-xs text-slate-400"><?= number_format($cat['transaction_count']) ?> transaksi &middot; <?= rupiah($cat['total_amount']) ?></p>
        </div>
        <div class="flex items-center gap-1">
          <?php if ($canEdit): ?>
            <a href="<?= base_url('categories/edit/'.$cat['id']) ?>"
               class="p-1.5 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors"
               title="<?= $isGlobal ? 'Edit (akan disalin ke kategori pribadimu)' : 'Edit' ?>">
              <i data-feather="edit-2" style="width:13px;height:13px"></i>
            </a>
            <?php if ($isGlobal): ?>
              <button onclick="openConfirmModal(
                  '<?= base_url('categories/delete/'.$cat['id']) ?>',
                  'Sembunyikan Kategori Global',
                  'Kategori &quot;<?= esc($cat['name']) ?>&quot; akan disembunyikan dari daftarmu. Pengguna lain tidak terpengaruh. Lanjutkan?'
                )"
                class="p-1.5 rounded-lg text-slate-400 hover:text-expense hover:bg-expense-light transition-colors"
                title="Sembunyikan dari daftarmu">
                <i data-feather="eye-off" style="width:13px;height:13px"></i>
              </button>
            <?php elseif ($cat['transaction_count'] == 0): ?>
              <button onclick="openConfirmModal('<?= base_url('categories/delete/'.$cat['id']) ?>','Hapus Kategori','Yakin ingin menghapus kategori &quot;<?= esc($cat['name']) ?>&quot;?')"
                      class="p-1.5 rounded-lg text-slate-400 hover:text-expense hover:bg-expense-light transition-colors" title="Hapus">
                <i data-feather="trash-2" style="width:13px;height:13px"></i>
              </button>
            <?php else: ?>
              <span class="p-1.5 rounded-lg text-slate-200 cursor-not-allowed" title="Tidak bisa dihapus — ada transaksi">
                <i data-feather="trash-2" style="width:13px;height:13px"></i>
              </span>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

</div>
