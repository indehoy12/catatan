<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\CategoryModel;

class DashboardController extends BaseController
{
    protected TransactionModel $trxModel;
    protected CategoryModel    $catModel;

    public function __construct()
    {
        $this->trxModel = new TransactionModel();
        $this->catModel = new CategoryModel();
    }

    public function index(): string
    {
        // Ringkasan bulan ini
        $summary = $this->trxModel->getSummary();

        // Ringkasan bulan lalu
        $lastMonthFrom = date('Y-m-01', strtotime('first day of last month'));
        $lastMonthTo   = date('Y-m-t', strtotime('last day of last month'));
        $lastSummary   = $this->trxModel->getSummary($lastMonthFrom, $lastMonthTo);

        // Transaksi terbaru
        $recent = $this->trxModel->getRecent(8);

        // Breakdown kategori bulan ini
        $incomeBreakdown  = $this->trxModel->getCategoryBreakdown('income');
        $expenseBreakdown = $this->trxModel->getCategoryBreakdown('expense');

        // Hitung persentase perubahan
        $incomeChange  = $this->calcChange($lastSummary['income'], $summary['income']);
        $expenseChange = $this->calcChange($lastSummary['expense'], $summary['expense']);

        // Data chart
        $chartData = $this->trxModel->getChartData();

        return view('layouts/main', [
            'title'            => 'Dashboard',
            'page'             => 'dashboard/index',
            'summary'          => $summary,
            'lastSummary'      => $lastSummary,
            'incomeChange'     => $incomeChange,
            'expenseChange'    => $expenseChange,
            'recent'           => $recent,
            'incomeBreakdown'  => $incomeBreakdown,
            'expenseBreakdown' => $expenseBreakdown,
            'chartData'        => $chartData,
        ]);
    }

    private function calcChange(float $old, float $new): array
    {
        if ($old == 0) {
            return ['percent' => 0, 'up' => true];
        }
        $percent = (($new - $old) / $old) * 100;
        return ['percent' => round(abs($percent), 1), 'up' => $percent >= 0];
    }
}
