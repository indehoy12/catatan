<?php
function rupiah($n) { return 'Rp ' . number_format($n, 0, ',', '.'); }
$paymentLabels = ['cash'=>'Tunai','transfer'=>'Transfer','debit'=>'Kartu Debit','credit'=>'Kartu Kredit','ewallet'=>'E-Wallet'];
$isIncome = $trx['type'] === 'income';
?>

<div class="max-w-md mx-auto">

  <div class="flex items-center gap-3 mb-5">
    <a href="<?= base_url('transactions') ?>" class="p-2 rounded-xl bg-white shadow-card text-slate-500 hover:text-brand-600 transition-colors">
      <i data-feather="arrow-left" class="w-4 h-4"></i>
    </a>
    <h1 class="text-base font-bold text-slate-800">Detail Transaksi</h1>
  </div>

  <!-- Receipt -->
  <div class="bg-white rounded-2xl shadow-card overflow-hidden">

    <!-- Header -->
    <div class="px-6 pt-6 pb-5 text-center"
         style="background:<?= $isIncome ? 'linear-gradient(135deg,#dcfce7,#f0fdf4)' : 'linear-gradient(135deg,#fee2e2,#fff5f5)' ?>">
      <div class="w-14 h-14 rounded-2xl mx-auto mb-3 flex items-center justify-center"
           style="background:<?= esc($trx['category_color']) ?>22">
        <i data-feather="<?= esc($trx['category_icon']) ?>" class="w-6 h-6" style="stroke:<?= esc($trx['category_color']) ?>"></i>
      </div>
      <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold mb-2"
           style="background:<?= $isIncome?'#16a34a':'#dc2626' ?>;color:#fff">
        <?= $isIncome ? 'Pemasukan' : 'Pengeluaran' ?>
      </div>
      <p class="font-mono text-3xl font-bold <?= $isIncome?'text-income-dark':'text-expense-dark' ?>">
        <?= $isIncome?'+':'-' ?><?= rupiah($trx['amount']) ?>
      </p>
      <p class="text-sm text-slate-500 mt-1"><?= esc($trx['description'] ?: $trx['category_name']) ?></p>
    </div>

    <!-- Body -->
    <div class="px-6 py-5 space-y-3.5">
      <div class="flex items-center justify-between">
        <span class="text-xs text-slate-400 font-medium">Kode Transaksi</span>
        <code class="text-xs bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg font-mono font-semibold"><?= esc($trx['transaction_code']) ?></code>
      </div>
      <div class="flex items-center justify-between">
        <span class="text-xs text-slate-400 font-medium">Tanggal</span>
        <span class="text-sm font-semibold text-slate-700"><?= date('d F Y', strtotime($trx['transaction_date'])) ?></span>
      </div>
      <div class="flex items-center justify-between">
        <span class="text-xs text-slate-400 font-medium">Kategori</span>
        <span class="text-sm font-semibold text-slate-700"><?= esc($trx['category_name']) ?></span>
      </div>
      <div class="flex items-center justify-between">
        <span class="text-xs text-slate-400 font-medium">Metode Pembayaran</span>
        <span class="text-sm font-semibold text-slate-700"><?= $paymentLabels[$trx['payment_method']] ?? $trx['payment_method'] ?></span>
      </div>
      <?php if ($trx['notes']): ?>
      <div class="pt-2 border-t border-slate-100">
        <p class="text-xs text-slate-400 font-medium mb-1">Catatan</p>
        <p class="text-sm text-slate-600"><?= esc($trx['notes']) ?></p>
      </div>
      <?php endif; ?>
      <div class="pt-2 border-t border-slate-100">
        <p class="text-xs text-slate-300">Dicatat: <?= date('d M Y, H:i', strtotime($trx['created_at'])) ?></p>
      </div>
    </div>

    <!-- Divider -->
    <div class="flex gap-1 px-3">
      <?php for ($i=0;$i<32;$i++): ?><div class="h-1.5 w-1.5 rounded-full bg-slate-100 flex-shrink-0"></div><?php endfor; ?>
    </div>

    <!-- Actions -->
    <div class="px-6 py-4 flex gap-3">
      <a href="<?= base_url('transactions/edit/'.$trx['id']) ?>"
         class="flex-1 flex items-center justify-center gap-2 py-2.5 bg-amber-50 text-amber-700 font-semibold text-sm rounded-xl hover:bg-amber-100 transition-colors">
        <i data-feather="edit-2" class="w-3.5 h-3.5"></i> Edit
      </a>
      <button onclick="openConfirmModal('<?= base_url('transactions/delete/'.$trx['id']) ?>','Hapus Transaksi','Yakin ingin menghapus transaksi ini? Tindakan ini tidak bisa dibatalkan.')"
         class="flex-1 flex items-center justify-center gap-2 py-2.5 bg-expense-light text-expense-dark font-semibold text-sm rounded-xl hover:bg-expense hover:text-white transition-colors">
        <i data-feather="trash-2" class="w-3.5 h-3.5"></i> Hapus
      </button>
    </div>
  </div>

  <!-- Add Another -->
  <div class="flex gap-3 mt-4">
    <a href="<?= base_url('transactions/new/income') ?>"
       class="flex-1 flex items-center justify-center gap-1.5 py-2.5 border-2 border-income text-income-dark font-semibold text-sm rounded-xl hover:bg-income-light transition-colors">
      <i data-feather="plus" class="w-3.5 h-3.5"></i> Pemasukan Baru
    </a>
    <a href="<?= base_url('transactions/new/expense') ?>"
       class="flex-1 flex items-center justify-center gap-1.5 py-2.5 border-2 border-expense text-expense-dark font-semibold text-sm rounded-xl hover:bg-expense-light transition-colors">
      <i data-feather="minus" class="w-3.5 h-3.5"></i> Pengeluaran Baru
    </a>
  </div>

</div>
