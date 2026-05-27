<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\CategoryModel;

class ReportController extends BaseController
{
    protected TransactionModel $trxModel;
    protected CategoryModel    $catModel;

    public function __construct()
    {
        $this->trxModel = new TransactionModel();
        $this->catModel = new CategoryModel();
    }

    /**
     * Halaman laporan utama — ringkasan per bulan dalam satu tahun
     */
    public function index(): string
    {
        $year = (int) ($this->request->getGet('year') ?? date('Y'));

        $monthly = $this->trxModel->getMonthlySummary($year);

        // Hitung total tahunan
        $yearlyIncome  = array_sum(array_column($monthly, 'income'));
        $yearlyExpense = array_sum(array_column($monthly, 'expense'));

        // Breakdown kategori sepanjang tahun
        $incomeBreakdown  = $this->trxModel->getCategoryBreakdown('income', "$year-01-01", "$year-12-31");
        $expenseBreakdown = $this->trxModel->getCategoryBreakdown('expense', "$year-01-01", "$year-12-31");

        return view('layouts/main', [
            'title'            => 'Laporan Keuangan',
            'page'             => 'reports/index',
            'year'             => $year,
            'monthly'          => $monthly,
            'yearlyIncome'     => $yearlyIncome,
            'yearlyExpense'    => $yearlyExpense,
            'yearlyBalance'    => $yearlyIncome - $yearlyExpense,
            'incomeBreakdown'  => $incomeBreakdown,
            'expenseBreakdown' => $expenseBreakdown,
            'years'            => $this->trxModel->getAvailableYears(),
        ]);
    }

    /**
     * Laporan bulanan — detail transaksi bulan tertentu beserta grafik harian
     */
    public function monthly(): string
    {
        $month = $this->request->getGet('month') ?? date('Y-m');

        // Validasi format month
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        [$year, $mon] = explode('-', $month);
        $dateFrom = "$year-$mon-01";
        $dateTo   = date('Y-m-t', strtotime($dateFrom));

        $filters = [
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
        ];

        $result   = $this->trxModel->getWithCategory($filters, 9999, 0);
        $summary  = $this->trxModel->getSummary($dateFrom, $dateTo);
        $chart    = $this->trxModel->getChartData($month);

        // Breakdown kategori bulan ini
        $incomeBreakdown  = $this->trxModel->getCategoryBreakdown('income', $dateFrom, $dateTo);
        $expenseBreakdown = $this->trxModel->getCategoryBreakdown('expense', $dateFrom, $dateTo);

        // Ringkasan per metode pembayaran
        $paymentSummary = $this->trxModel->getPaymentMethodSummary($dateFrom, $dateTo);

        return view('layouts/main', [
            'title'            => 'Laporan Bulanan — ' . date('F Y', strtotime($dateFrom)),
            'page'             => 'reports/monthly',
            'month'            => $month,
            'dateFrom'         => $dateFrom,
            'dateTo'           => $dateTo,
            'transactions'     => $result['data'],
            'summary'          => $summary,
            'chart'            => $chart,
            'incomeBreakdown'  => $incomeBreakdown,
            'expenseBreakdown' => $expenseBreakdown,
            'paymentSummary'   => $paymentSummary,
            'months'           => $this->trxModel->getAvailableMonths(),
        ]);
    }
}
