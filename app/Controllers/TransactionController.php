<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\CategoryModel;
use App\Models\NominalPresetModel;

class TransactionController extends BaseController
{
    protected TransactionModel   $trxModel;
    protected CategoryModel      $catModel;
    protected NominalPresetModel $presetModel;

    public function __construct()
    {
        $this->trxModel    = new TransactionModel();
        $this->catModel    = new CategoryModel();
        $this->presetModel = new NominalPresetModel();
    }

    /**
     * Daftar semua transaksi dengan filter & pagination
     */
    public function index(): string
    {
        $perPage = 15;
        $page    = (int) ($this->request->getGet('page') ?? 1);
        $offset  = ($page - 1) * $perPage;

        $filters = [
            'type'        => $this->request->getGet('type') ?? '',
            'category_id' => $this->request->getGet('category_id') ?? '',
            'date_from'   => $this->request->getGet('date_from') ?? date('Y-m-01'),
            'date_to'     => $this->request->getGet('date_to') ?? date('Y-m-t'),
            'search'      => $this->request->getGet('search') ?? '',
        ];

        $result     = $this->trxModel->getWithCategory($filters, $perPage, $offset);
        $categories = $this->catModel->getByType('');
        $summary    = $this->trxModel->getSummary($filters['date_from'], $filters['date_to']);
        $totalPages = (int) ceil($result['total'] / $perPage);

        return view('layouts/main', [
            'title'        => 'Riwayat Transaksi',
            'page'         => 'transactions/index',
            'transactions' => $result['data'],
            'total'        => $result['total'],
            'categories'   => $categories,
            'filters'      => $filters,
            'currentPage'  => $page,
            'totalPages'   => $totalPages,
            'perPage'      => $perPage,
            'offset'       => $offset,
            'summary'      => $summary,
        ]);
    }

    /**
     * Form input transaksi baru (POS style)
     */
    public function create(string $type = 'expense'): string
    {
        $type       = in_array($type, ['income', 'expense']) ? $type : 'expense';
        $categories = $this->catModel->getByType($type);
        $presets    = $this->presetModel->getActive($type);

        return view('layouts/main', [
            'title'      => $type === 'income' ? 'Catat Pemasukan' : 'Catat Pengeluaran',
            'page'       => 'transactions/create',
            'type'       => $type,
            'categories' => $categories,
            'presets'    => $presets,
            'today'      => date('Y-m-d'),
        ]);
    }

    /**
     * Simpan transaksi baru
     * FIX: pakai insertTransaction() agar transaction_code dibuat dari ID (tidak duplikat)
     */
    public function store()
    {
        $type = $this->request->getPost('type');

        $rules = [
            'type'             => 'required|in_list[income,expense]',
            'category_id'      => 'required|integer',
            'amount'           => 'required',
            'payment_method'   => 'required|in_list[cash,transfer,debit,credit,ewallet]',
            'transaction_date' => 'required|valid_date[Y-m-d]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $rawAmount = $this->request->getPost('amount');
        $amount    = (float) str_replace(['.', ','], ['', '.'], preg_replace('/[^0-9.,]/', '', $rawAmount));

        if ($amount <= 0) {
            return redirect()->back()->withInput()->with('error', 'Nominal harus lebih dari 0.');
        }

        $data = [
            'user_id'          => (int) session()->get('user_id'),
            'type'             => $type,
            'category_id'      => (int) $this->request->getPost('category_id'),
            'amount'           => $amount,
            'description'      => $this->request->getPost('description') ?? '',
            'notes'            => $this->request->getPost('notes') ?? '',
            'payment_method'   => $this->request->getPost('payment_method'),
            'transaction_date' => $this->request->getPost('transaction_date'),
        ];

        // FIX: insertTransaction() generate kode dari ID setelah insert — tidak bisa duplikat
        $id = $this->trxModel->insertTransaction($data);

        return redirect()->to(base_url('transactions/' . $id))
                         ->with('success', 'Transaksi berhasil disimpan!');
    }

    /**
     * Detail transaksi
     */
    public function show(int $id)
    {
        $userId = (int) session()->get('user_id');

        $trx = $this->trxModel->getDetailById($id, $userId);

        if (!$trx) {
            return redirect()->to(base_url('transactions'))->with('error', 'Transaksi tidak ditemukan.');
        }

        return view('layouts/main', [
            'title' => 'Detail Transaksi',
            'page'  => 'transactions/show',
            'trx'   => $trx,
        ]);
    }

    /**
     * Form edit transaksi
     */
    public function edit(int $id)
    {
        $userId = (int) session()->get('user_id');

        $trx = $this->trxModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$trx) {
            return redirect()->to(base_url('transactions'))->with('error', 'Transaksi tidak ditemukan.');
        }

        $categories = $this->catModel->getByType($trx['type']);
        $presets    = $this->presetModel->getActive($trx['type']);

        return view('layouts/main', [
            'title'      => 'Edit Transaksi',
            'page'       => 'transactions/edit',
            'trx'        => $trx,
            'categories' => $categories,
            'presets'    => $presets,
        ]);
    }

    /**
     * Update transaksi
     */
    public function update(int $id)
    {
        $userId = (int) session()->get('user_id');

        $trx = $this->trxModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$trx) {
            return redirect()->to(base_url('transactions'))->with('error', 'Transaksi tidak ditemukan.');
        }

        $rules = [
            'category_id'      => 'required|integer',
            'amount'           => 'required',
            'payment_method'   => 'required|in_list[cash,transfer,debit,credit,ewallet]',
            'transaction_date' => 'required|valid_date[Y-m-d]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $rawAmount = $this->request->getPost('amount');
        $amount    = (float) str_replace(['.', ','], ['', '.'], preg_replace('/[^0-9.,]/', '', $rawAmount));

        if ($amount <= 0) {
            return redirect()->back()->withInput()->with('error', 'Nominal harus lebih dari 0.');
        }

        $data = [
            'category_id'      => (int) $this->request->getPost('category_id'),
            'amount'           => $amount,
            'description'      => $this->request->getPost('description') ?? '',
            'notes'            => $this->request->getPost('notes') ?? '',
            'payment_method'   => $this->request->getPost('payment_method'),
            'transaction_date' => $this->request->getPost('transaction_date'),
        ];

        $this->trxModel->update($id, $data);

        return redirect()->to(base_url('transactions/' . $id))->with('success', 'Transaksi berhasil diperbarui!');
    }

    /**
     * Hapus transaksi
     */
    public function delete(int $id)
    {
        $userId = (int) session()->get('user_id');

        $trx = $this->trxModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$trx) {
            return redirect()->to(base_url('transactions'))->with('error', 'Transaksi tidak ditemukan.');
        }

        $this->trxModel->delete($id);
        return redirect()->to(base_url('transactions'))->with('success', 'Transaksi berhasil dihapus.');
    }

    /**
     * Export transaksi ke CSV
     */
    public function export()
    {
        $filters = [
            'type'        => $this->request->getGet('type') ?? '',
            'category_id' => $this->request->getGet('category_id') ?? '',
            'date_from'   => $this->request->getGet('date_from') ?? date('Y-m-01'),
            'date_to'     => $this->request->getGet('date_to') ?? date('Y-m-t'),
            'search'      => $this->request->getGet('search') ?? '',
        ];

        $result = $this->trxModel->getWithCategory($filters, 9999, 0);
        $rows   = $result['data'];

        $filename = 'transaksi_' . $filters['date_from'] . '_' . $filters['date_to'] . '.csv';

        $response = $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');

        $output  = "\xEF\xBB\xBF";
        $output .= "Kode Transaksi,Tanggal,Tipe,Kategori,Deskripsi,Metode Bayar,Nominal\n";

        foreach ($rows as $r) {
            $output .= implode(',', [
                $r['transaction_code'],
                $r['transaction_date'],
                $r['type'] === 'income' ? 'Pemasukan' : 'Pengeluaran',
                '"' . str_replace('"', '""', $r['category_name']) . '"',
                '"' . str_replace('"', '""', ($r['description'] ?? '')) . '"',
                $r['payment_method'],
                number_format($r['amount'], 2, '.', ''),
            ]) . "\n";
        }

        return $response->setBody($output);
    }
}
