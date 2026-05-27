<?php
/**
 * Variables:
 * - month, dateFrom, dateTo
 * - transactions: array
 * - summary, chart (labels,income,expense)
 * - incomeBreakdown, expenseBreakdown
 * - paymentSummary
 * - months: array
 */
?>

<section class="space-y-5">
  <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
    <div>
      <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Laporan Bulanan</h2>
      <p class="text-sm text-slate-500 mt-1">Periode: <?= esc(date('d M Y', strtotime($dateFrom ?? date('Y-m-01')))) ?> - <?= esc(date('d M Y', strtotime($dateTo ?? date('Y-m-t')))) ?></p>
    </div>

    <form method="get" action="<?= base_url('reports/monthly') ?>" class="flex items-center gap-2">
      <label class="text-xs font-semibold text-slate-600">Bulan</label>
      <select name="month" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm" onchange="this.form.submit()">
        <?php foreach (($months ?? []) as $m): ?>
          <option value="<?= esc($m) ?>" <?= (($month ?? '') === $m) ? 'selected' : '' ?>><?= esc(date('F Y', strtotime($m . '-01'))) ?></option>
        <?php endforeach; ?>
      </select>
    </form>
  </div>

  <!-- Summary Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
    <div class="stat-card">
      <p class="text-xs font-semibold text-slate-500">Pemasukan</p>
      <p class="mt-1 text-2xl font-extrabold text-income-dark">Rp <?= number_format((float)($summary['income'] ?? 0), 0, ',', '.') ?></p>
    </div>
    <div class="stat-card">
      <p class="text-xs font-semibold text-slate-500">Pengeluaran</p>
      <p class="mt-1 text-2xl font-extrabold text-expense-dark">Rp <?= number_format((float)($summary['expense'] ?? 0), 0, ',', '.') ?></p>
    </div>
    <div class="stat-card">
      <p class="text-xs font-semibold text-slate-500">Saldo</p>
      <p class="mt-1 text-2xl font-extrabold text-slate-900">Rp <?= number_format((float)($summary['balance'] ?? 0), 0, ',', '.') ?></p>
    </div>
  </div>

  <!-- Chart -->
  <div class="stat-card">
    <div class="flex items-center justify-between gap-3">
      <div>
        <h3 class="text-base font-extrabold text-slate-900">Grafik Harian</h3>
        <p class="text-sm text-slate-500 mt-1">Income vs Expense</p>
      </div>
    </div>
    <div class="mt-4 h-56 sm:h-64 xl:h-72">
      <canvas id="chartMonthly"></canvas>
    </div>
  </div>

  <!-- Transactions + Category Breakdown -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

    <!-- Transactions Table -->
    <div class="stat-card lg:col-span-2">
      <h3 class="text-base font-extrabold text-slate-900">Transaksi Bulan Ini</h3>
      <p class="text-sm text-slate-500 mt-1"><?= esc($month ?? '') ?></p>

      <!-- Desktop table (md+) -->
      <div class="mt-3 hidden md:block overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead>
            <tr class="text-left text-xs text-slate-500 border-b border-slate-100">
              <th class="py-3 px-4">Tanggal</th>
              <th class="py-3 px-4">Kategori</th>
              <th class="py-3 px-4">Deskripsi</th>
              <th class="py-3 px-4 text-right">Nominal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach (($transactions ?? []) as $r): ?>
              <?php
                $isIncome = (($r['type'] ?? '') === 'income');
                $amt = (float)($r['amount'] ?? 0);
                ?>
              <tr class="border-t border-slate-100 hover:bg-slate-50/60">
                <td class="py-3 px-4 whitespace-nowrap text-slate-700"><?= esc($r['transaction_date'] ?? '') ?></td>
                <td class="py-3 px-4">
                  <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background: <?= esc($r['category_color'] ?? ($isIncome ? '#10b981' : '#ef4444')) ?>"></span>
                    <span class="text-sm font-semibold text-slate-800 truncate max-w-[120px]"><?= esc($r['category_name'] ?? '') ?></span>
                  </div>
                </td>
                <td class="py-3 px-4 max-w-[220px]">
                  <div class="truncate text-slate-600"><?= esc($r['description'] ?? '') ?></div>
                </td>
                <td class="py-3 px-4 text-right font-extrabold whitespace-nowrap <?= $isIncome ? 'text-income-dark' : 'text-expense-dark' ?>">
                  <?= $isIncome ? '+' : '-' ?> Rp <?= number_format($amt, 0, ',', '.') ?>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($transactions ?? [])): ?>
              <tr>
                <td colspan="4" class="py-8 text-center text-sm text-slate-500">Tidak ada transaksi.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Mobile card list (< md) -->
      <div class="mt-3 md:hidden space-y-2">
        <?php foreach (($transactions ?? []) as $r): ?>
          <?php
            $isIncome = (($r['type'] ?? '') === 'income');
            $amt = (float)($r['amount'] ?? 0);
            ?>
          <div class="flex items-start justify-between gap-3 bg-slate-50 rounded-xl px-3.5 py-3">
            <div class="flex items-start gap-2.5 min-w-0">
              <span class="w-2.5 h-2.5 rounded-full flex-shrink-0 mt-1" style="background: <?= esc($r['category_color'] ?? ($isIncome ? '#10b981' : '#ef4444')) ?>"></span>
              <div class="min-w-0">
                <p class="text-xs font-bold text-slate-800 truncate"><?= esc($r['category_name'] ?? '') ?></p>
                <p class="text-xs text-slate-500 truncate mt-0.5"><?= esc($r['description'] ?? '-') ?></p>
                <p class="text-[11px] text-slate-400 mt-0.5"><?= esc($r['transaction_date'] ?? '') ?></p>
              </div>
            </div>
            <p class="text-sm font-extrabold flex-shrink-0 <?= $isIncome ? 'text-income-dark' : 'text-expense-dark' ?>">
              <?= $isIncome ? '+' : '-' ?> Rp <?= number_format($amt, 0, ',', '.') ?>
            </p>
          </div>
        <?php endforeach; ?>
        <?php if (empty($transactions ?? [])): ?>
          <p class="py-8 text-center text-sm text-slate-500">Tidak ada transaksi.</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Category Sidebar -->
    <div class="stat-card">
      <h3 class="text-base font-extrabold text-slate-900">Kategori</h3>
      <div class="mt-3">
        <p class="text-xs font-extrabold text-income-dark">Pemasukan</p>
        <div class="mt-2 space-y-2">
          <?php foreach (($incomeBreakdown ?? []) as $r): ?>
            <div class="flex items-center justify-between bg-slate-50 rounded-xl px-3 py-2">
              <div class="flex items-center gap-3 min-w-0">
                <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background: <?= esc($r['color'] ?? '#10b981') ?>"></span>
                <span class="text-sm font-semibold text-slate-800 truncate"><?= esc($r['name'] ?? '') ?></span>
              </div>
              <span class="text-sm font-extrabold text-income-dark ml-2 flex-shrink-0">Rp <?= number_format((float)($r['total'] ?? 0), 0, ',', '.') ?></span>
            </div>
          <?php endforeach; ?>
          <?php if (empty($incomeBreakdown ?? [])): ?><p class="text-sm text-slate-500">Belum ada data.</p><?php endif; ?>
        </div>

        <div class="mt-5">
          <p class="text-xs font-extrabold text-expense-dark">Pengeluaran</p>
          <div class="mt-2 space-y-2">
            <?php foreach (($expenseBreakdown ?? []) as $r): ?>
              <div class="flex items-center justify-between bg-slate-50 rounded-xl px-3 py-2">
                <div class="flex items-center gap-3 min-w-0">
                  <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background: <?= esc($r['color'] ?? '#ef4444') ?>"></span>
                  <span class="text-sm font-semibold text-slate-800 truncate"><?= esc($r['name'] ?? '') ?></span>
                </div>
                <span class="text-sm font-extrabold text-expense-dark ml-2 flex-shrink-0">Rp <?= number_format((float)($r['total'] ?? 0), 0, ',', '.') ?></span>
              </div>
            <?php endforeach; ?>
            <?php if (empty($expenseBreakdown ?? [])): ?><p class="text-sm text-slate-500">Belum ada data.</p><?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Payment Method Summary -->
  <div class="stat-card">
    <h3 class="text-base font-extrabold text-slate-900">Ringkasan Metode Pembayaran</h3>
    <p class="text-sm text-slate-500 mt-1">Per transaksi pada periode ini</p>

    <!-- Desktop table (sm+) -->
    <div class="mt-3 hidden sm:block overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead>
          <tr class="text-left text-xs text-slate-500 border-b border-slate-100">
            <th class="py-3 px-4">Metode</th>
            <th class="py-3 px-4">Tipe</th>
            <th class="py-3 px-4">Jumlah Transaksi</th>
            <th class="py-3 px-4 text-right">Total</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (($paymentSummary ?? []) as $r): ?>
            <?php $isIncome = (($r['type'] ?? '') === 'income'); ?>
            <tr class="border-t border-slate-100 hover:bg-slate-50/60">
              <td class="py-3 px-4 whitespace-nowrap text-slate-700"><?= esc($r['payment_method'] ?? '') ?></td>
              <td class="py-3 px-4">
                <span class="<?= $isIncome ? 'badge-income' : 'badge-expense' ?>">
                  <span class="w-1.5 h-1.5 rounded-full" style="background: <?= $isIncome ? '#10b981' : '#ef4444' ?>"></span>
                  <?= $isIncome ? 'Pemasukan' : 'Pengeluaran' ?>
                </span>
              </td>
              <td class="py-3 px-4 whitespace-nowrap text-slate-600"><?= (int)($r['count'] ?? 0) ?></td>
              <td class="py-3 px-4 text-right font-extrabold whitespace-nowrap <?= $isIncome ? 'text-income-dark' : 'text-expense-dark' ?>">
                Rp <?= number_format((float)($r['total'] ?? 0), 0, ',', '.') ?>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($paymentSummary ?? [])): ?>
            <tr><td colspan="4" class="py-8 text-center text-sm text-slate-500">Belum ada data.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Mobile card list (< sm) -->
    <div class="mt-3 sm:hidden space-y-2">
      <?php foreach (($paymentSummary ?? []) as $r): ?>
        <?php $isIncome = (($r['type'] ?? '') === 'income'); ?>
        <div class="bg-slate-50 rounded-xl px-3.5 py-3 space-y-1.5">
          <div class="flex items-center justify-between">
            <p class="text-sm font-bold text-slate-800"><?= esc($r['payment_method'] ?? '') ?></p>
            <span class="<?= $isIncome ? 'badge-income' : 'badge-expense' ?>">
              <span class="w-1.5 h-1.5 rounded-full" style="background: <?= $isIncome ? '#10b981' : '#ef4444' ?>"></span>
              <?= $isIncome ? 'Pemasukan' : 'Pengeluaran' ?>
            </span>
          </div>
          <div class="flex items-center justify-between text-xs text-slate-500">
            <span><?= (int)($r['count'] ?? 0) ?> transaksi</span>
            <span class="font-extrabold text-sm <?= $isIncome ? 'text-income-dark' : 'text-expense-dark' ?>">
              Rp <?= number_format((float)($r['total'] ?? 0), 0, ',', '.') ?>
            </span>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($paymentSummary ?? [])): ?>
        <p class="py-8 text-center text-sm text-slate-500">Belum ada data.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<script>
  (function(){
    const canvas = document.getElementById('chartMonthly');
    if(!canvas) return;

    const data = <?= json_encode($chart ?? ['labels' => [], 'income' => [], 'expense' => []]) ?>;

    new Chart(canvas, {
      type: 'line',
      data: {
        labels: data.labels,
        datasets: [
          {
            label: 'Pemasukan',
            data: data.income,
            borderColor: 'rgba(16,185,129,1)',
            backgroundColor: 'rgba(16,185,129,0.15)',
            tension: 0.35,
            fill: true,
            pointRadius: 2,
          },
          {
            label: 'Pengeluaran',
            data: data.expense,
            borderColor: 'rgba(239,68,68,1)',
            backgroundColor: 'rgba(239,68,68,0.12)',
            tension: 0.35,
            fill: true,
            pointRadius: 2,
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom'
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: (value) => new Intl.NumberFormat('id-ID').format(value)
            }
          }
        }
      }
    });
  })();
</script>
