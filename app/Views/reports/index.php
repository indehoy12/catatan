<?php
$monthLabels = [1 => 'Januari',2 => 'Februari',3 => 'Maret',4 => 'April',5 => 'Mei',6 => 'Juni',7 => 'Juli',8 => 'Agustus',9 => 'September',10 => 'Oktober',11 => 'November',12 => 'Desember'];
?>

<section class="space-y-5">

  <!-- Header -->
  <div class="flex flex-col gap-3">
    <div class="flex items-start justify-between gap-3">
      <div class="min-w-0">
        <h2 class="text-base font-bold text-slate-900 leading-tight">Laporan Keuangan <?= (int)$year ?></h2>
        <p class="text-xs text-slate-400 mt-0.5">Ringkasan pemasukan & pengeluaran tahunan</p>
      </div>
      <form method="get" action="<?= base_url('reports') ?>" class="flex items-center gap-2 flex-shrink-0">
        <label class="text-xs font-semibold text-slate-500 whitespace-nowrap">Tahun</label>
        <select name="year" class="form-input !w-auto !min-w-[80px] !pr-7" onchange="this.form.submit()">
          <?php foreach (($years ?? []) as $y): ?>
            <option value="<?= (int)$y ?>" <?= ((int)$year === (int)$y) ? 'selected' : '' ?>><?= (int)$y ?></option>
          <?php endforeach; ?>
        </select>
      </form>
    </div>
  </div>

  <!-- Summary Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
    <div class="stat-card">
      <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Pemasukan</p>
      <p class="mt-2 text-lg sm:text-xl font-bold text-income-dark font-mono break-all leading-tight">Rp <?= number_format((float)($yearlyIncome ?? 0), 0, ',', '.') ?></p>
    </div>
    <div class="stat-card">
      <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Pengeluaran</p>
      <p class="mt-2 text-lg sm:text-xl font-bold text-expense-dark font-mono break-all leading-tight">Rp <?= number_format((float)($yearlyExpense ?? 0), 0, ',', '.') ?></p>
    </div>
    <div class="stat-card">
      <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Saldo Bersih</p>
      <p class="mt-2 text-lg sm:text-xl font-bold text-slate-800 font-mono break-all leading-tight">Rp <?= number_format((float)($yearlyBalance ?? 0), 0, ',', '.') ?></p>
    </div>
  </div>

  <!-- Monthly Table -->
  <div class="bg-white rounded-2xl shadow-card overflow-hidden">
    <div class="px-5 py-3.5 border-b border-slate-100">
      <h3 class="text-sm font-bold text-slate-800">Rekap Per Bulan</h3>
    </div>

    <!-- Desktop / Tablet: table -->
    <div class="hidden sm:block overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-left">
            <th class="px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Bulan</th>
            <th class="px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Pemasukan</th>
            <th class="px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Pengeluaran</th>
            <th class="px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Saldo</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (($monthly ?? []) as $m):
              $bal = (float)($m['balance'] ?? 0);
              ?>
          <tr class="border-t border-slate-50 hover:bg-slate-50/60">
            <td class="px-5 py-3 font-semibold text-slate-700"><?= $monthLabels[(int)($m['month'] ?? 0)] ?? $m['month'] ?></td>
            <td class="px-5 py-3 font-bold text-income-dark font-mono">Rp <?= number_format((float)($m['income'] ?? 0), 0, ',', '.') ?></td>
            <td class="px-5 py-3 font-bold text-expense-dark font-mono">Rp <?= number_format((float)($m['expense'] ?? 0), 0, ',', '.') ?></td>
            <td class="px-5 py-3 font-bold font-mono text-right <?= $bal >= 0 ? 'text-income-dark' : 'text-expense-dark' ?>">
              <?= $bal >= 0 ? '' : '- ' ?>Rp <?= number_format(abs($bal), 0, ',', '.') ?>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($monthly ?? [])): ?>
          <tr><td colspan="4" class="px-5 py-10 text-center text-slate-400 text-sm">Belum ada data untuk tahun ini</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Mobile: card list -->
    <div class="sm:hidden divide-y divide-slate-100">
      <?php foreach (($monthly ?? []) as $m):
          $bal = (float)($m['balance'] ?? 0);
          ?>
      <div class="px-4 py-3.5 space-y-2">
        <p class="text-sm font-bold text-slate-800"><?= $monthLabels[(int)($m['month'] ?? 0)] ?? $m['month'] ?></p>
        <div class="grid grid-cols-3 gap-2 text-xs">
          <div>
            <p class="text-slate-400 font-semibold uppercase tracking-wide mb-0.5">Masuk</p>
            <p class="font-bold text-income-dark font-mono">Rp <?= number_format((float)($m['income'] ?? 0), 0, ',', '.') ?></p>
          </div>
          <div>
            <p class="text-slate-400 font-semibold uppercase tracking-wide mb-0.5">Keluar</p>
            <p class="font-bold text-expense-dark font-mono">Rp <?= number_format((float)($m['expense'] ?? 0), 0, ',', '.') ?></p>
          </div>
          <div class="text-right">
            <p class="text-slate-400 font-semibold uppercase tracking-wide mb-0.5">Saldo</p>
            <p class="font-bold font-mono <?= $bal >= 0 ? 'text-income-dark' : 'text-expense-dark' ?>"><?= $bal >= 0 ? '' : '- ' ?>Rp <?= number_format(abs($bal), 0, ',', '.') ?></p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (empty($monthly ?? [])): ?>
      <div class="px-5 py-10 text-center text-slate-400 text-sm">Belum ada data untuk tahun ini</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Category Breakdown -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
      <div class="flex items-center gap-2.5 px-5 py-3.5 border-b border-slate-100" style="background:linear-gradient(135deg,#dcfce7,#f0fdf4)">
        <div class="w-7 h-7 bg-income rounded-xl flex items-center justify-center">
          <i data-feather="trending-up" class="w-3.5 h-3.5 text-white"></i>
        </div>
        <h3 class="text-sm font-bold text-income-dark">Top Pemasukan</h3>
      </div>
      <div class="p-4 space-y-2">
        <?php foreach (($incomeBreakdown ?? []) as $r): ?>
        <div class="flex items-center justify-between bg-slate-50 rounded-xl px-3.5 py-2.5">
          <div class="flex items-center gap-2.5 min-w-0">
            <span class="w-2 h-2 rounded-full flex-shrink-0" style="background:<?= esc($r['color'] ?? '#16a34a') ?>"></span>
            <span class="text-sm font-medium text-slate-700 truncate"><?= esc($r['name'] ?? '') ?></span>
          </div>
          <span class="text-sm font-bold text-income-dark font-mono ml-2 flex-shrink-0">Rp <?= number_format((float)($r['total'] ?? 0), 0, ',', '.') ?></span>
        </div>
        <?php endforeach; ?>
        <?php if (empty($incomeBreakdown ?? [])): ?><p class="text-sm text-slate-400 py-2">Belum ada data.</p><?php endif; ?>
      </div>
    </div>

    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
      <div class="flex items-center gap-2.5 px-5 py-3.5 border-b border-slate-100" style="background:linear-gradient(135deg,#fee2e2,#fff5f5)">
        <div class="w-7 h-7 bg-expense rounded-xl flex items-center justify-center">
          <i data-feather="trending-down" class="w-3.5 h-3.5 text-white"></i>
        </div>
        <h3 class="text-sm font-bold text-expense-dark">Top Pengeluaran</h3>
      </div>
      <div class="p-4 space-y-2">
        <?php foreach (($expenseBreakdown ?? []) as $r): ?>
        <div class="flex items-center justify-between bg-slate-50 rounded-xl px-3.5 py-2.5">
          <div class="flex items-center gap-2.5 min-w-0">
            <span class="w-2 h-2 rounded-full flex-shrink-0" style="background:<?= esc($r['color'] ?? '#dc2626') ?>"></span>
            <span class="text-sm font-medium text-slate-700 truncate"><?= esc($r['name'] ?? '') ?></span>
          </div>
          <span class="text-sm font-bold text-expense-dark font-mono ml-2 flex-shrink-0">Rp <?= number_format((float)($r['total'] ?? 0), 0, ',', '.') ?></span>
        </div>
        <?php endforeach; ?>
        <?php if (empty($expenseBreakdown ?? [])): ?><p class="text-sm text-slate-400 py-2">Belum ada data.</p><?php endif; ?>
      </div>
    </div>

  </div>

</section>
