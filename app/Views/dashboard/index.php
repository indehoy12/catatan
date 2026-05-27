<?php
function rupiah($n)
{
    return 'Rp ' . number_format($n, 0, ',', '.');
}
?>

<!-- Stat Cards -->
<div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4 mb-5">

  <!-- Saldo -->
  <div class="col-span-2 xl:col-span-1 relative overflow-hidden rounded-2xl p-5 text-white"
       style="background: linear-gradient(135deg,#2452e8 0%,#1c3fd1 100%)">
    <div class="absolute -right-5 -top-5 w-28 h-28 bg-white/10 rounded-full"></div>
    <div class="absolute right-4 -bottom-6 w-20 h-20 bg-white/5 rounded-full"></div>
    <div class="relative">
      <p class="text-blue-200 text-xs font-semibold uppercase tracking-wider mb-2">Saldo Bulan Ini</p>
      <p class="font-mono text-2xl sm:text-3xl font-bold truncate"><?= rupiah($summary['balance']) ?></p>
      <p class="text-blue-200 text-xs mt-1.5"><?= date('d M', strtotime($summary['date_from'])) ?> – <?= date('d M Y', strtotime($summary['date_to'])) ?></p>
    </div>
  </div>

  <!-- Pemasukan -->
  <div class="stat-card">
    <div class="flex items-center justify-between mb-3">
      <p class="text-slate-400 text-xs font-semibold uppercase tracking-wider">Pemasukan</p>
      <div class="w-8 h-8 bg-income-light rounded-xl flex items-center justify-center">
        <i data-feather="trending-up" class="w-3.5 h-3.5 text-income-dark"></i>
      </div>
    </div>
    <p class="font-mono text-lg sm:text-xl font-bold text-slate-800 truncate"><?= rupiah($summary['income']) ?></p>
    <div class="flex items-center gap-1 mt-1.5">
      <?php if ($incomeChange['up']): ?>
        <span class="text-xs font-semibold text-income-dark">+<?= $incomeChange['percent'] ?>%</span>
      <?php else: ?>
        <span class="text-xs font-semibold text-expense-dark">-<?= $incomeChange['percent'] ?>%</span>
      <?php endif; ?>
      <span class="text-xs text-slate-400">vs bulan lalu</span>
    </div>
  </div>

  <!-- Pengeluaran -->
  <div class="stat-card">
    <div class="flex items-center justify-between mb-3">
      <p class="text-slate-400 text-xs font-semibold uppercase tracking-wider">Pengeluaran</p>
      <div class="w-8 h-8 bg-expense-light rounded-xl flex items-center justify-center">
        <i data-feather="trending-down" class="w-3.5 h-3.5 text-expense-dark"></i>
      </div>
    </div>
    <p class="font-mono text-lg sm:text-xl font-bold text-slate-800 truncate"><?= rupiah($summary['expense']) ?></p>
    <div class="flex items-center gap-1 mt-1.5">
      <?php if (!$expenseChange['up']): ?>
        <span class="text-xs font-semibold text-income-dark">-<?= $expenseChange['percent'] ?>%</span>
      <?php else: ?>
        <span class="text-xs font-semibold text-expense-dark">+<?= $expenseChange['percent'] ?>%</span>
      <?php endif; ?>
      <span class="text-xs text-slate-400">vs bulan lalu</span>
    </div>
  </div>

  <!-- Transaksi -->
  <div class="stat-card">
    <div class="flex items-center justify-between mb-3">
      <p class="text-slate-400 text-xs font-semibold uppercase tracking-wider">Transaksi</p>
      <div class="w-8 h-8 bg-violet-100 rounded-xl flex items-center justify-center">
        <i data-feather="activity" class="w-3.5 h-3.5 text-violet-600"></i>
      </div>
    </div>
    <p class="text-lg sm:text-xl font-bold text-slate-800"><?= count($recent) ?>+</p>
    <p class="text-xs text-slate-400 mt-1.5">Catatan terbaru</p>
  </div>

</div>

<!-- Quick Actions -->
<div class="grid grid-cols-2 gap-3 mb-5">
  <a href="<?= base_url('transactions/new/income') ?>"
     class="flex items-center justify-center gap-2 py-3.5 bg-income rounded-xl text-white font-bold text-sm shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all active:scale-95">
    <i data-feather="plus" class="w-4 h-4"></i>
    <span class="hidden sm:inline">Catat </span>Pemasukan
  </a>
  <a href="<?= base_url('transactions/new/expense') ?>"
     class="flex items-center justify-center gap-2 py-3.5 bg-expense rounded-xl text-white font-bold text-sm shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all active:scale-95">
    <i data-feather="minus" class="w-4 h-4"></i>
    <span class="hidden sm:inline">Catat </span>Pengeluaran
  </a>
</div>

<!-- Chart + Breakdown -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-5">

  <div class="xl:col-span-2 bg-white rounded-2xl p-5 shadow-card">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h2 class="text-sm font-bold text-slate-800">Arus Kas Harian</h2>
        <p class="text-xs text-slate-400"><?= date('F Y') ?></p>
      </div>
      <div class="flex items-center gap-3 text-xs text-slate-500">
        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-income inline-block"></span>Masuk</span>
        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-expense inline-block"></span>Keluar</span>
      </div>
    </div>
    <div class="relative h-44 sm:h-52">
      <canvas id="cashflowChart"></canvas>
    </div>
  </div>

  <div class="bg-white rounded-2xl p-5 shadow-card">
    <h2 class="text-sm font-bold text-slate-800 mb-0.5">Per Kategori</h2>
    <p class="text-xs text-slate-400 mb-4">Pengeluaran bulan ini</p>
    <?php if (empty($expenseBreakdown)): ?>
      <div class="flex flex-col items-center justify-center h-32 text-slate-300">
        <i data-feather="inbox" class="w-8 h-8 mb-2"></i>
        <p class="text-xs">Belum ada data</p>
      </div>
    <?php else: ?>
      <?php
        $totalExp = array_sum(array_column($expenseBreakdown, 'total'));
        foreach (array_slice($expenseBreakdown, 0, 5) as $cat):
            $pct = $totalExp > 0 ? round(($cat['total'] / $totalExp) * 100) : 0;
            ?>
      <div class="mb-3">
        <div class="flex items-center justify-between mb-1">
          <span class="text-xs font-medium text-slate-600 truncate max-w-[130px]"><?= esc($cat['name']) ?></span>
          <span class="text-xs font-bold text-slate-700"><?= $pct ?>%</span>
        </div>
        <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
          <div class="h-full rounded-full transition-all duration-700" style="width:<?= $pct ?>%;background:<?= esc($cat['color']) ?>"></div>
        </div>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

</div>

<!-- Recent Transactions -->
<div class="bg-white rounded-2xl shadow-card overflow-hidden">
  <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-100">
    <h2 class="text-sm font-bold text-slate-800">Transaksi Terbaru</h2>
    <a href="<?= base_url('transactions') ?>" class="text-xs font-semibold text-brand-600 hover:text-brand-700">Lihat Semua →</a>
  </div>

  <?php if (empty($recent)): ?>
    <div class="flex flex-col items-center justify-center py-14 text-slate-300">
      <i data-feather="inbox" class="w-10 h-10 mb-2"></i>
      <p class="text-sm text-slate-400">Belum ada transaksi</p>
    </div>
  <?php else: ?>
    <div class="divide-y divide-slate-50">
      <?php foreach ($recent as $t): ?>
      <a href="<?= base_url('transactions/' . $t['id']) ?>"
         class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50/70 transition-colors cursor-pointer">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:<?= esc($t['category_color']) ?>1a">
          <i data-feather="<?= esc($t['category_icon']) ?>" class="w-3.5 h-3.5" style="stroke:<?= esc($t['category_color']) ?>"></i>
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-sm font-semibold text-slate-800 truncate"><?= esc($t['description'] ?: $t['category_name']) ?></p>
          <p class="text-xs text-slate-400"><?= date('d M Y', strtotime($t['transaction_date'])) ?> · <?= esc($t['category_name']) ?></p>
        </div>
        <p class="text-sm font-bold font-mono flex-shrink-0 <?= $t['type'] === 'income' ? 'text-income-dark' : 'text-expense-dark' ?>">
          <?= $t['type'] === 'income' ? '+' : '-' ?><?= rupiah($t['amount']) ?>
        </p>
      </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<script>
const chartData = <?= json_encode($chartData) ?>;
const ctx = document.getElementById('cashflowChart').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: chartData.labels.map(d => d),
    datasets: [
      { label:'Pemasukan', data:chartData.income, borderColor:'#16a34a', backgroundColor:'rgba(22,163,74,.07)', borderWidth:2.5, tension:.4, fill:true, pointRadius:2.5, pointHoverRadius:5, pointBackgroundColor:'#16a34a' },
      { label:'Pengeluaran', data:chartData.expense, borderColor:'#dc2626', backgroundColor:'rgba(220,38,38,.05)', borderWidth:2.5, tension:.4, fill:true, pointRadius:2.5, pointHoverRadius:5, pointBackgroundColor:'#dc2626' }
    ]
  },
  options: {
    responsive:true, maintainAspectRatio:false,
    plugins: {
      legend:{display:false},
      tooltip:{
        mode:'index', intersect:false,
        callbacks:{ label: ctx => ctx.dataset.label+': Rp '+new Intl.NumberFormat('id-ID').format(ctx.parsed.y) },
        backgroundColor:'#1e293b', padding:12, cornerRadius:10,
        titleFont:{size:10}, bodyFont:{size:12,weight:'600'},
      }
    },
    scales:{
      x:{ grid:{display:false}, ticks:{font:{size:9},color:'#94a3b8',maxTicksLimit:8} },
      y:{ grid:{color:'#f1f5f9'}, ticks:{font:{size:9},color:'#94a3b8',callback:v=>'Rp '+new Intl.NumberFormat('id-ID').format(v)} }
    },
    interaction:{mode:'nearest',axis:'x',intersect:false}
  }
});

// ─── Realtime Dashboard Auto-Refresh ─────────────────────────────────────────
(function dashboardRealtime() {
  const INTERVAL_MS  = 30000; // refresh data setiap 30 detik
  const COUNTDOWN_MS = 1000;

  let secondsLeft = INTERVAL_MS / 1000;

  // Buat elemen indikator realtime di header saldo card
  const saldoCard = document.querySelector('[style*="background: linear-gradient"]');
  if (saldoCard) {
    const indicator = document.createElement('div');
    indicator.id = 'rt-indicator';
    indicator.innerHTML = `
      <div style="position:absolute;top:10px;right:10px;display:flex;align-items:center;gap:5px;z-index:10;">
        <span id="rt-dot" style="width:7px;height:7px;border-radius:50%;background:#4ade80;display:inline-block;animation:rtPulse 1.5s infinite;flex-shrink:0;"></span>
        <span id="rt-label" style="font-size:9px;color:rgba(255,255,255,.75);font-weight:600;letter-spacing:.5px;">LIVE</span>
        <span id="rt-count" style="font-size:9px;color:rgba(255,255,255,.5);">(${secondsLeft}s)</span>
      </div>`;
    saldoCard.style.position = 'relative';
    saldoCard.appendChild(indicator);
  }

  // Inject pulse animation CSS
  const style = document.createElement('style');
  style.textContent = `@keyframes rtPulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(1.3)} }`;
  document.head.appendChild(style);

  // Countdown timer
  const countdownTimer = setInterval(() => {
    secondsLeft--;
    const el = document.getElementById('rt-count');
    if (el) el.textContent = `(${secondsLeft}s)`;
    if (secondsLeft <= 0) secondsLeft = INTERVAL_MS / 1000;
  }, COUNTDOWN_MS);

  // Auto-refresh halaman setiap 30 detik (data diambil dari server)
  const refreshTimer = setTimeout(function autoRefresh() {
    // Animasi sebelum refresh
    const dot = document.getElementById('rt-dot');
    const lbl = document.getElementById('rt-label');
    if (dot) dot.style.background = '#facc15';
    if (lbl) lbl.textContent = 'MEMPERBARUI...';

    setTimeout(() => {
      window.location.reload();
    }, 400);
  }, INTERVAL_MS);

  // Manual refresh button di header transaksi terbaru
  const recentHeader = document.querySelector('.bg-white .border-b .text-sm.font-bold');
  if (recentHeader) {
    const refreshBtn = document.createElement('button');
    refreshBtn.id = 'manual-refresh-btn';
    refreshBtn.title = 'Perbarui data sekarang';
    refreshBtn.innerHTML = `<svg id="refresh-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="transition:transform .5s"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>`;
    refreshBtn.style.cssText = 'background:none;border:none;cursor:pointer;color:#94a3b8;padding:2px;display:flex;align-items:center;margin-left:6px;';
    refreshBtn.onclick = () => {
      document.getElementById('refresh-icon').style.transform = 'rotate(360deg)';
      setTimeout(() => window.location.reload(), 500);
    };

    // Insert button next to the title
    const parentDiv = recentHeader.parentElement;
    if (parentDiv) {
      const wrapper = document.createElement('div');
      wrapper.style.display = 'flex';
      wrapper.style.alignItems = 'center';
      wrapper.style.gap = '4px';
      recentHeader.parentNode.insertBefore(wrapper, recentHeader);
      wrapper.appendChild(recentHeader);
      wrapper.appendChild(refreshBtn);
    }
  }
})();
</script>
