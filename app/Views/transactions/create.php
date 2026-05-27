<?php
$isIncome    = ($type === 'income');
$accentColor = $isIncome ? '#16a34a' : '#dc2626';
$accentLight = $isIncome ? '#dcfce7' : '#fee2e2';
$paymentMethods = [
  'cash'     => ['label'=>'Tunai',    'icon'=>'dollar-sign'],
  'transfer' => ['label'=>'Transfer', 'icon'=>'smartphone'],
  'debit'    => ['label'=>'Debit',    'icon'=>'credit-card'],
  'credit'   => ['label'=>'Kredit',   'icon'=>'credit-card'],
  'ewallet'  => ['label'=>'E-Wallet', 'icon'=>'zap'],
];
?>

<div class="max-w-5xl mx-auto">

  <!-- Header -->
  <div class="flex items-center gap-3 mb-5">
    <a href="<?= base_url('transactions') ?>" class="p-2 rounded-xl bg-white shadow-card text-slate-500 hover:text-brand-600 transition-colors">
      <i data-feather="arrow-left" class="w-4 h-4"></i>
    </a>
    <div>
      <h1 class="text-base font-bold text-slate-800"><?= $isIncome ? 'Catat Pemasukan' : 'Catat Pengeluaran' ?></h1>
      <p class="text-xs text-slate-400">Isi detail transaksi di bawah ini</p>
    </div>
  </div>

  <form action="<?= base_url('transactions/store') ?>" method="POST" id="trxForm">
    <?= csrf_field() ?>
    <input type="hidden" name="type" value="<?= $type ?>">

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-4">

      <!-- LEFT -->
      <div class="lg:col-span-3 space-y-4">

        <!-- Amount -->
        <div class="bg-white rounded-2xl shadow-card p-5">
          <div class="flex items-center justify-between mb-2">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Nominal</p>
            <button type="button" id="clearAmount" class="text-xs text-slate-400 hover:text-expense transition-colors font-medium">Hapus</button>
          </div>
          <div class="relative mb-4">
            <div class="flex items-baseline gap-2 min-h-[52px]">
              <span class="text-lg font-semibold text-slate-400">Rp</span>
              <div id="amountDisplay" class="amount-display flex-1 text-slate-800 outline-none min-w-0 break-all" style="min-height:44px;line-height:1.2">0</div>
            </div>
            <div class="h-0.5 rounded-full mt-1.5" style="background:<?= $accentColor ?>"></div>
            <input type="hidden" name="amount" id="amountInput" value="0">
          </div>
          <p class="text-xs font-semibold text-slate-400 mb-2">Pilih Cepat:</p>
          <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
            <?php foreach ($presets as $p): ?>
            <button type="button" class="preset-btn" data-amount="<?= $p['amount'] ?>"><?= esc($p['label']) ?></button>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Numpad -->
        <div class="bg-white rounded-2xl shadow-card p-5">
          <p class="text-xs font-semibold text-slate-400 mb-3">Atau ketik manual:</p>
          <div class="grid grid-cols-3 gap-2">
            <?php foreach (['7','8','9','4','5','6','1','2','3','000','0','⌫'] as $key): ?>
            <button type="button" class="numpad-key" data-key="<?= $key ?>"><?= $key ?></button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- RIGHT -->
      <div class="lg:col-span-2 space-y-4">

        <!-- Kategori -->
        <div class="bg-white rounded-2xl shadow-card p-5">
          <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Kategori</p>
          <div class="grid grid-cols-2 gap-2" id="categoryGrid">
            <?php foreach ($categories as $cat): ?>
            <label class="category-btn flex items-center gap-2 p-2.5 rounded-xl border-2 border-slate-100 cursor-pointer transition-all hover:border-slate-200">
              <input type="radio" name="category_id" value="<?= $cat['id'] ?>" class="sr-only category-radio"
                     <?= (old('category_id')==$cat['id'])?'checked':'' ?>>
              <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0" style="background:<?= esc($cat['color']) ?>1a">
                <i data-feather="<?= esc($cat['icon']) ?>" style="width:12px;height:12px;stroke:<?= esc($cat['color']) ?>"></i>
              </div>
              <span class="text-xs font-semibold text-slate-700 truncate"><?= esc($cat['name']) ?></span>
            </label>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Metode -->
        <div class="bg-white rounded-2xl shadow-card p-5">
          <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Metode Pembayaran</p>
          <div class="grid grid-cols-3 gap-2">
            <?php foreach ($paymentMethods as $val => $pm): ?>
            <label class="payment-btn flex flex-col items-center gap-1.5 p-2.5 rounded-xl border-2 border-slate-100 cursor-pointer transition-all hover:border-slate-200">
              <input type="radio" name="payment_method" value="<?= $val ?>" class="sr-only payment-radio"
                     <?= (old('payment_method','cash')===$val)?'checked':'' ?>>
              <i data-feather="<?= esc($pm['icon']) ?>" class="w-4 h-4 text-slate-400"></i>
              <span class="text-xs font-medium text-slate-600"><?= $pm['label'] ?></span>
            </label>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Detail -->
        <div class="bg-white rounded-2xl shadow-card p-5 space-y-4">
          <div>
            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Keterangan</label>
            <input type="text" name="description" value="<?= old('description') ?>" placeholder="Contoh: Makan siang..."
                   class="form-input">
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Tanggal</label>
            <input type="text" id="datePicker" name="transaction_date" value="<?= old('transaction_date',$today) ?>"
                   class="form-input cursor-pointer" readonly>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Catatan (opsional)</label>
            <textarea name="notes" rows="2" placeholder="Catatan tambahan..."
                      class="form-input resize-none"><?= old('notes') ?></textarea>
          </div>
        </div>

        <!-- Submit -->
        <button type="submit" id="submitBtn"
                class="w-full py-3.5 rounded-2xl text-white font-bold text-sm shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all active:scale-95 flex items-center justify-center gap-2"
                style="background:<?= $accentColor ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
          Simpan <?= $isIncome ? 'Pemasukan' : 'Pengeluaran' ?>
        </button>

      </div>
    </div>
  </form>
</div>

<script>
let rawAmount = 0;
const accentColor = '<?= $accentColor ?>';

function updateDisplay() {
  document.getElementById('amountDisplay').textContent = rawAmount === 0 ? '0' : new Intl.NumberFormat('id-ID').format(rawAmount);
  document.getElementById('amountInput').value = rawAmount;
  document.querySelectorAll('.preset-btn').forEach(b => b.classList.toggle('selected', parseFloat(b.dataset.amount) === rawAmount));
}

document.querySelectorAll('.preset-btn').forEach(b => b.addEventListener('click', () => { rawAmount = parseFloat(b.dataset.amount); updateDisplay(); }));

document.querySelectorAll('.numpad-key').forEach(k => {
  k.addEventListener('click', () => {
    const key = k.dataset.key;
    if (key==='⌫') rawAmount = Math.floor(rawAmount/10);
    else if (key==='000') rawAmount = rawAmount * 1000;
    else if (rawAmount.toString().length < 13) rawAmount = parseFloat(rawAmount.toString()+key) || 0;
    document.querySelectorAll('.preset-btn').forEach(b=>b.classList.remove('selected'));
    updateDisplay();
  });
});

document.getElementById('clearAmount').addEventListener('click', () => { rawAmount=0; updateDisplay(); });

function updateCategoryStyle() {
  document.querySelectorAll('.category-btn').forEach(l => {
    const r = l.querySelector('.category-radio');
    l.style.borderColor = r.checked ? accentColor : '';
    l.style.background  = r.checked ? accentColor+'12' : '';
  });
}
document.querySelectorAll('.category-radio').forEach(r => r.addEventListener('change', updateCategoryStyle));
updateCategoryStyle();

function updatePaymentStyle() {
  document.querySelectorAll('.payment-btn').forEach(l => {
    const r = l.querySelector('.payment-radio');
    const icon = l.querySelector('i'), text = l.querySelector('span');
    l.style.borderColor = r.checked ? accentColor : '';
    l.style.background  = r.checked ? accentColor+'12' : '';
    if(icon) icon.style.stroke = r.checked ? accentColor : '';
    if(text) text.style.color  = r.checked ? accentColor : '';
  });
}
document.querySelectorAll('.payment-radio').forEach(r => r.addEventListener('change', updatePaymentStyle));
updatePaymentStyle();

flatpickr('#datePicker', { locale:'id', dateFormat:'Y-m-d', maxDate:'today', altInput:true, altFormat:'d F Y', defaultDate:'<?= old('transaction_date',$today) ?>' });

document.getElementById('trxForm').addEventListener('submit', function(e) {
  if (rawAmount <= 0) { e.preventDefault(); openValidationModal('Masukkan nominal transaksi terlebih dahulu.','Nominal Kosong'); return; }
  if (!document.querySelector('.category-radio:checked')) { e.preventDefault(); openValidationModal('Pilih kategori transaksi terlebih dahulu.','Kategori Belum Dipilih'); return; }
  document.getElementById('amountInput').value = rawAmount;
});

updateDisplay();
feather.replace({'stroke-width':1.75, width:16, height:16});
</script>
