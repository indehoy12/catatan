<?php
function rupiah($n)
{
    return 'Rp ' . number_format($n, 0, ',', '.');
}
$paymentLabels = ['cash' => 'Tunai','transfer' => 'Transfer','debit' => 'Debit','credit' => 'Kredit','ewallet' => 'E-Wallet'];
?>

<!-- Filters -->
<div class="bg-white rounded-2xl shadow-card p-4 mb-4">
  <form method="GET" action="<?= base_url('transactions') ?>" class="grid grid-cols-2 sm:grid-cols-3 lg:flex lg:flex-wrap gap-3 items-end">
    <div class="col-span-2 sm:col-span-3 lg:flex-1 lg:min-w-[130px]">
      <label class="block text-xs font-semibold text-slate-400 mb-1">Cari</label>
      <div class="relative">
        <i data-feather="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400"></i>
        <input type="text" name="search" value="<?= esc($filters['search']) ?>" placeholder="Keterangan..."
               class="form-input pl-8">
      </div>
    </div>
    <div>
      <label class="block text-xs font-semibold text-slate-400 mb-1">Tipe</label>
      <select name="type" class="form-input">
        <option value="">Semua</option>
        <option value="income"  <?= $filters['type'] === 'income' ? 'selected' : '' ?>>Pemasukan</option>
        <option value="expense" <?= $filters['type'] === 'expense' ? 'selected' : '' ?>>Pengeluaran</option>
      </select>
    </div>
    <div>
      <label class="block text-xs font-semibold text-slate-400 mb-1">Dari</label>
      <input type="text" id="dateFrom" name="date_from" value="<?= esc($filters['date_from']) ?>" class="form-input cursor-pointer w-full" readonly>
    </div>
    <div>
      <label class="block text-xs font-semibold text-slate-400 mb-1">Sampai</label>
      <input type="text" id="dateTo" name="date_to" value="<?= esc($filters['date_to']) ?>" class="form-input cursor-pointer w-full" readonly>
    </div>
    <div class="flex gap-2 col-span-2 sm:col-span-1">
      <button type="submit" class="flex-1 sm:flex-none px-4 py-2 bg-brand-600 text-white text-sm font-semibold rounded-xl hover:bg-brand-700 transition-colors flex items-center justify-center gap-1.5">
        <i data-feather="filter" class="w-3.5 h-3.5"></i> Filter
      </button>
      <a href="<?= base_url('transactions') ?>" class="flex-1 sm:flex-none px-4 py-2 bg-slate-100 text-slate-600 text-sm font-semibold rounded-xl hover:bg-slate-200 transition-colors text-center">Reset</a>
    </div>
  </form>
</div>

<!-- Summary Strip -->
<div class="flex flex-col gap-2 mb-4">
  <div class="bg-white rounded-xl shadow-card px-4 py-3 flex items-center gap-3">
    <div class="w-8 h-8 bg-income-light rounded-xl flex items-center justify-center flex-shrink-0">
      <i data-feather="trending-up" class="w-4 h-4 text-income-dark"></i>
    </div>
    <div class="flex items-center justify-between flex-1 min-w-0">
      <p class="text-xs font-semibold text-slate-400">Masuk</p>
      <p class="text-sm font-bold text-income-dark font-mono"><?= rupiah($summary['income']) ?></p>
    </div>
  </div>
  <div class="bg-white rounded-xl shadow-card px-4 py-3 flex items-center gap-3">
    <div class="w-8 h-8 bg-expense-light rounded-xl flex items-center justify-center flex-shrink-0">
      <i data-feather="trending-down" class="w-4 h-4 text-expense-dark"></i>
    </div>
    <div class="flex items-center justify-between flex-1 min-w-0">
      <p class="text-xs font-semibold text-slate-400">Keluar</p>
      <p class="text-sm font-bold text-expense-dark font-mono"><?= rupiah($summary['expense']) ?></p>
    </div>
  </div>
  <div class="bg-white rounded-xl shadow-card px-4 py-3 flex items-center gap-3">
    <div class="w-8 h-8 bg-brand-100 rounded-xl flex items-center justify-center flex-shrink-0">
      <i data-feather="credit-card" class="w-4 h-4 text-brand-600"></i>
    </div>
    <div class="flex items-center justify-between flex-1 min-w-0">
      <p class="text-xs font-semibold text-slate-400">Saldo</p>
      <p class="text-sm font-bold font-mono <?= $summary['balance'] >= 0 ? 'text-income-dark' : 'text-expense-dark' ?>"><?= rupiah($summary['balance']) ?></p>
    </div>
  </div>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl shadow-card overflow-hidden">
  <div class="flex items-center justify-between px-4 sm:px-5 py-3.5 border-b border-slate-100">
    <p class="text-sm font-bold text-slate-800"><?= number_format($total) ?> Transaksi</p>
    <div class="flex items-center gap-2">
      <a href="<?= base_url('transactions/new/income') ?>" class="flex items-center gap-1 px-3 py-1.5 text-xs font-semibold rounded-lg text-income-dark bg-income-light hover:bg-income hover:text-white transition-all">
        <i data-feather="plus" class="w-3 h-3"></i> Pemasukan
      </a>
      <a href="<?= base_url('transactions/new/expense') ?>" class="flex items-center gap-1 px-3 py-1.5 text-xs font-semibold rounded-lg text-expense-dark bg-expense-light hover:bg-expense hover:text-white transition-all">
        <i data-feather="minus" class="w-3 h-3"></i> Pengeluaran
      </a>
    </div>
  </div>

  <?php if (empty($transactions)): ?>
    <div class="flex flex-col items-center justify-center py-16 text-slate-300">
      <i data-feather="inbox" class="w-12 h-12 mb-2"></i>
      <p class="text-sm text-slate-400">Tidak ada transaksi</p>
    </div>
  <?php else: ?>

    <!-- Desktop Table -->
    <div class="hidden md:block overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-left">
            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider text-center w-10">No</th>
            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode</th>
            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal</th>
            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Keterangan</th>
            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Kategori</th>
            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Metode</th>
            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Nominal</th>
            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
          <?php foreach ($transactions as $loopIdx => $t): ?>
          <tr class="hover:bg-slate-50/60 transition-colors">
            <td class="px-4 py-3 text-center text-xs text-slate-400 font-mono tabular-nums"><?= ($offset ?? 0) + $loopIdx + 1 ?></td>
            <td class="px-4 py-3">
              <code class="text-xs text-slate-500 bg-slate-100 px-2 py-0.5 rounded-lg"><?= esc($t['transaction_code']) ?></code>
            </td>
            <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap"><?= date('d M Y', strtotime($t['transaction_date'])) ?></td>
            <td class="px-4 py-3 max-w-[180px]">
              <p class="font-medium text-slate-700 truncate"><?= esc($t['description'] ?: '-') ?></p>
            </td>
            <td class="px-4 py-3">
              <div class="flex items-center gap-1.5">
                <span class="w-5 h-5 rounded-lg flex items-center justify-center flex-shrink-0" style="background:<?= esc($t['category_color']) ?>1a">
                  <i data-feather="<?= esc($t['category_icon']) ?>" style="width:10px;height:10px;stroke:<?= esc($t['category_color']) ?>"></i>
                </span>
                <span class="text-xs text-slate-600"><?= esc($t['category_name']) ?></span>
              </div>
            </td>
            <td class="px-4 py-3 text-xs text-slate-500"><?= $paymentLabels[$t['payment_method']] ?? $t['payment_method'] ?></td>
            <td class="px-4 py-3 text-right font-mono font-bold text-sm <?= $t['type'] === 'income' ? 'text-income-dark' : 'text-expense-dark' ?>">
              <?= $t['type'] === 'income' ? '+' : '-' ?><?= rupiah($t['amount']) ?>
            </td>
            <td class="px-4 py-3">
              <div class="flex items-center justify-center gap-1">
                <a href="<?= base_url('transactions/'.$t['id']) ?>" class="p-1.5 rounded-lg text-slate-400 hover:text-brand-600 hover:bg-brand-50 transition-colors" title="Detail">
                  <i data-feather="eye" style="width:13px;height:13px"></i>
                </a>
                <a href="<?= base_url('transactions/edit/'.$t['id']) ?>" class="p-1.5 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors" title="Edit">
                  <i data-feather="edit-2" style="width:13px;height:13px"></i>
                </a>
                <button onclick="openConfirmModal('<?= base_url('transactions/delete/'.$t['id']) ?>','Hapus Transaksi','Yakin ingin menghapus transaksi ini? Tindakan ini tidak bisa dibatalkan.')"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-expense hover:bg-expense-light transition-colors" title="Hapus">
                  <i data-feather="trash-2" style="width:13px;height:13px"></i>
                </button>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Mobile Cards -->
    <div class="md:hidden divide-y divide-slate-50">
      <?php foreach ($transactions as $t): ?>
      <div class="px-4 py-3.5">
        <div class="flex items-start gap-3">
          <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5" style="background:<?= esc($t['category_color']) ?>1a">
            <i data-feather="<?= esc($t['category_icon']) ?>" class="w-3.5 h-3.5" style="stroke:<?= esc($t['category_color']) ?>"></i>
          </div>
          <div class="flex-1 min-w-0">
            <div class="flex items-start justify-between gap-2">
              <div class="min-w-0">
                <p class="text-sm font-semibold text-slate-800 truncate"><?= esc($t['description'] ?: $t['category_name']) ?></p>
                <p class="text-xs text-slate-400"><?= date('d M Y', strtotime($t['transaction_date'])) ?> · <?= esc($t['category_name']) ?></p>
              </div>
              <p class="text-sm font-bold font-mono flex-shrink-0 <?= $t['type'] === 'income' ? 'text-income-dark' : 'text-expense-dark' ?>">
                <?= $t['type'] === 'income' ? '+' : '-' ?><?= rupiah($t['amount']) ?>
              </p>
            </div>
            <div class="flex items-center gap-2 mt-2">
              <code class="text-xs text-slate-400 bg-slate-100 px-2 py-0.5 rounded"><?= esc($t['transaction_code']) ?></code>
              <div class="flex items-center gap-1 ml-auto">
                <a href="<?= base_url('transactions/'.$t['id']) ?>" class="p-1.5 rounded-lg text-slate-400 hover:text-brand-600 hover:bg-brand-50">
                  <i data-feather="eye" style="width:13px;height:13px"></i>
                </a>
                <a href="<?= base_url('transactions/edit/'.$t['id']) ?>" class="p-1.5 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50">
                  <i data-feather="edit-2" style="width:13px;height:13px"></i>
                </a>
                <button onclick="openConfirmModal('<?= base_url('transactions/delete/'.$t['id']) ?>','Hapus Transaksi','Yakin ingin menghapus transaksi ini?')"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-expense hover:bg-expense-light">
                  <i data-feather="trash-2" style="width:13px;height:13px"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="flex items-center justify-between px-5 py-3.5 border-t border-slate-100">
      <p class="text-xs text-slate-500">Halaman <?= $currentPage ?> / <?= $totalPages ?></p>
      <div class="flex items-center gap-1">
        <?php if ($currentPage > 1): ?>
          <a href="?<?= http_build_query(array_merge($filters, ['page' => $currentPage - 1])) ?>"
             class="px-3 py-1.5 text-xs font-semibold rounded-lg text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">← Prev</a>
        <?php endif; ?>
        <?php for ($p = max(1, $currentPage - 2);$p <= min($totalPages, $currentPage + 2);$p++): ?>
          <a href="?<?= http_build_query(array_merge($filters, ['page' => $p])) ?>"
             class="w-7 h-7 text-xs font-semibold rounded-lg flex items-center justify-center transition-colors <?= $p === $currentPage ? 'bg-brand-600 text-white' : 'text-slate-600 bg-slate-100 hover:bg-slate-200' ?>">
            <?= $p ?>
          </a>
        <?php endfor; ?>
        <?php if ($currentPage < $totalPages): ?>
          <a href="?<?= http_build_query(array_merge($filters, ['page' => $currentPage + 1])) ?>"
             class="px-3 py-1.5 text-xs font-semibold rounded-lg text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">Next →</a>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

  <?php endif; ?>
</div>

<script>
flatpickr('#dateFrom', { locale:'id', dateFormat:'Y-m-d', altInput:true, altFormat:'d M Y', defaultDate:'<?= $filters['date_from'] ?>' });
flatpickr('#dateTo',   { locale:'id', dateFormat:'Y-m-d', altInput:true, altFormat:'d M Y', defaultDate:'<?= $filters['date_to'] ?>' });
</script>
