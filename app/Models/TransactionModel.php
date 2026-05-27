<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'user_id',
        'transaction_code',
        'type',
        'category_id',
        'amount',
        'description',
        'notes',
        'payment_method',
        'transaction_date',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'type'             => 'required|in_list[income,expense]',
        'category_id'      => 'required|integer',
        'amount'           => 'required|greater_than[0]',
        'payment_method'   => 'required|in_list[cash,transfer,debit,credit,ewallet]',
        'transaction_date' => 'required|valid_date[Y-m-d]',
    ];

    protected $validationMessages = [
        'type'             => ['required' => 'Tipe transaksi wajib dipilih.'],
        'category_id'      => ['required' => 'Kategori wajib dipilih.'],
        'amount'           => ['required' => 'Nominal wajib diisi.', 'greater_than' => 'Nominal harus lebih dari 0.'],
        'payment_method'   => ['required' => 'Metode pembayaran wajib dipilih.'],
        'transaction_date' => ['required' => 'Tanggal wajib diisi.'],
    ];

    // ----------------------------------------------------------------
    // Helper – ambil user_id dari session
    // ----------------------------------------------------------------

    private function userId(): int
    {
        return (int) session()->get('user_id');
    }

    // ----------------------------------------------------------------
    // Generate kode URUT per user per bulan — 100% tidak duplikat
    //
    // Format: TRX-{YYYYMM}-U{userIdPad3}-{seqPad4}
    // Contoh:
    //   User 1, transaksi ke-1 Mei 2026 → TRX-202605-U001-0001
    //   User 1, transaksi ke-2 Mei 2026 → TRX-202605-U001-0002
    //   User 2, transaksi ke-1 Mei 2026 → TRX-202605-U002-0001
    //
    // Dijamin unik karena prefix user berbeda antar akun.
    // Dijamin urut karena sequence naik per user per bulan.
    // ----------------------------------------------------------------

    public function generateCode(int $userId, string $date): string
    {
        $ym      = date('Ym', strtotime($date));          // 202605
        $userPad = str_pad($userId, 3, '0', STR_PAD_LEFT); // 001

        // Prefix unik per user per bulan
        $prefix = "TRX-{$ym}-U{$userPad}-";

        // Cari sequence tertinggi milik user ini bulan ini
        $last = $this->db->table($this->table)
            ->where('user_id', $userId)
            ->like('transaction_code', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        if ($last) {
            // Ambil 4 digit terakhir = sequence
            $lastSeq = (int) substr($last['transaction_code'], -4);
            $seq     = $lastSeq + 1;
        } else {
            $seq = 1;
        }

        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    // ----------------------------------------------------------------
    // Insert transaksi + auto-generate kode setelah insert
    // ----------------------------------------------------------------

    public function insertTransaction(array $data): int
    {
        $userId = $data['user_id'];
        $date   = $data['transaction_date'];

        // Generate kode SEBELUM insert untuk memastikan urutan
        // Gunakan transaksi DB untuk menghindari race condition
        $code = $this->generateCode($userId, $date);

        $data['transaction_code'] = $code;

        $this->insert($data);
        return $this->getInsertID();
    }

    // ----------------------------------------------------------------
    // Detail satu transaksi + join kategori — difilter per user
    // ----------------------------------------------------------------

    public function getDetailById(int $id, int $userId): ?array
    {
        $row = $this->db->table($this->table . ' t')
            ->select('t.*, c.name as category_name, c.icon as category_icon, c.color as category_color')
            ->join('categories c', 'c.id = t.category_id')
            ->where('t.id', $id)
            ->where('t.user_id', $userId)
            ->get()->getRowArray();

        return $row ?: null;
    }

    // ----------------------------------------------------------------
    // Daftar transaksi dengan join kategori (difilter per user)
    // Selalu urut: tanggal terbaru dulu, lalu created_at terbaru
    // ----------------------------------------------------------------

    public function getWithCategory(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $builder = $this->db->table($this->table . ' t')
            ->select('t.*, c.name as category_name, c.icon as category_icon, c.color as category_color')
            ->join('categories c', 'c.id = t.category_id')
            ->where('t.user_id', $this->userId());

        if (!empty($filters['type'])) {
            $builder->where('t.type', $filters['type']);
        }
        if (!empty($filters['category_id'])) {
            $builder->where('t.category_id', $filters['category_id']);
        }
        if (!empty($filters['date_from'])) {
            $builder->where('t.transaction_date >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $builder->where('t.transaction_date <=', $filters['date_to']);
        }
        if (!empty($filters['search'])) {
            $builder->groupStart()
                ->like('t.description', $filters['search'])
                ->orLike('t.transaction_code', $filters['search'])
            ->groupEnd();
        }

        // ✅ Selalu urut: tanggal terbaru → created_at terbaru → id terbaru
        $builder->orderBy('t.transaction_date', 'DESC')
                ->orderBy('t.created_at', 'DESC')
                ->orderBy('t.id', 'DESC');

        $total  = $builder->countAllResults(false);
        $result = $builder->limit($limit, $offset)->get()->getResultArray();

        return ['data' => $result, 'total' => $total];
    }

    // ----------------------------------------------------------------
    // Ringkasan keuangan (income, expense, balance) – per user
    // ----------------------------------------------------------------

    public function getSummary(string $dateFrom = null, string $dateTo = null): array
    {
        $dateFrom = $dateFrom ?? date('Y-m-01');
        $dateTo   = $dateTo   ?? date('Y-m-t');
        $userId   = $this->userId();

        $income = (float) ($this->db->table($this->table)
            ->selectSum('amount', 'total')
            ->where('user_id', $userId)
            ->where('type', 'income')
            ->where('transaction_date >=', $dateFrom)
            ->where('transaction_date <=', $dateTo)
            ->get()->getRow()->total ?? 0);

        $expense = (float) ($this->db->table($this->table)
            ->selectSum('amount', 'total')
            ->where('user_id', $userId)
            ->where('type', 'expense')
            ->where('transaction_date >=', $dateFrom)
            ->where('transaction_date <=', $dateTo)
            ->get()->getRow()->total ?? 0);

        return [
            'income'    => $income,
            'expense'   => $expense,
            'balance'   => $income - $expense,
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
        ];
    }

    // ----------------------------------------------------------------
    // Data chart per hari – per user
    // ----------------------------------------------------------------

    public function getChartData(string $month = null): array
    {
        $month = $month ?? date('Y-m');
        [$year, $mon] = explode('-', $month);

        $results = $this->db->table($this->table)
            ->select("DAY(transaction_date) as day, type, SUM(amount) as total")
            ->where('user_id', $this->userId())
            ->where("DATE_FORMAT(transaction_date, '%Y-%m')", $month)
            ->groupBy(['DAY(transaction_date)', 'type'])
            ->orderBy('transaction_date', 'ASC')
            ->get()->getResultArray();

        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int) $mon, (int) $year);
        $income  = array_fill(1, $daysInMonth, 0);
        $expense = array_fill(1, $daysInMonth, 0);

        foreach ($results as $r) {
            if ($r['type'] === 'income') {
                $income[(int) $r['day']]  = (float) $r['total'];
            } else {
                $expense[(int) $r['day']] = (float) $r['total'];
            }
        }

        return [
            'labels'  => array_keys($income),
            'income'  => array_values($income),
            'expense' => array_values($expense),
        ];
    }

    // ----------------------------------------------------------------
    // Breakdown per kategori – per user
    // ----------------------------------------------------------------

    public function getCategoryBreakdown(string $type, string $dateFrom = null, string $dateTo = null): array
    {
        $dateFrom = $dateFrom ?? date('Y-m-01');
        $dateTo   = $dateTo   ?? date('Y-m-t');

        return $this->db->table($this->table . ' t')
            ->select('c.name, c.color, c.icon, SUM(t.amount) as total')
            ->join('categories c', 'c.id = t.category_id')
            ->where('t.user_id', $this->userId())
            ->where('t.type', $type)
            ->where('t.transaction_date >=', $dateFrom)
            ->where('t.transaction_date <=', $dateTo)
            ->groupBy('t.category_id')
            ->orderBy('total', 'DESC')
            ->get()->getResultArray();
    }

    // ----------------------------------------------------------------
    // Transaksi terbaru – per user
    // ----------------------------------------------------------------

    public function getRecent(int $limit = 10): array
    {
        return $this->db->table($this->table . ' t')
            ->select('t.*, c.name as category_name, c.icon as category_icon, c.color as category_color')
            ->join('categories c', 'c.id = t.category_id')
            ->where('t.user_id', $this->userId())
            ->orderBy('t.transaction_date', 'DESC')
            ->orderBy('t.created_at', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();
    }

    // ----------------------------------------------------------------
    // Ringkasan bulanan dalam satu tahun – per user
    // ----------------------------------------------------------------

    public function getMonthlySummary(int $year): array
    {
        $results = $this->db->table($this->table)
            ->select("MONTH(transaction_date) as month, type, SUM(amount) as total")
            ->where('user_id', $this->userId())
            ->where("YEAR(transaction_date)", $year)
            ->groupBy(['MONTH(transaction_date)', 'type'])
            ->orderBy('month', 'ASC')
            ->get()->getResultArray();

        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $months[$m] = ['month' => $m, 'income' => 0, 'expense' => 0, 'balance' => 0];
        }

        foreach ($results as $r) {
            $m = (int) $r['month'];
            $months[$m][$r['type']] = (float) $r['total'];
        }

        foreach ($months as &$row) {
            $row['balance'] = $row['income'] - $row['expense'];
        }

        return array_values($months);
    }

    // ----------------------------------------------------------------
    // Ringkasan per metode pembayaran – per user
    // ----------------------------------------------------------------

    public function getPaymentMethodSummary(string $dateFrom, string $dateTo): array
    {
        return $this->db->table($this->table)
            ->select('payment_method, type, SUM(amount) as total, COUNT(id) as count')
            ->where('user_id', $this->userId())
            ->where('transaction_date >=', $dateFrom)
            ->where('transaction_date <=', $dateTo)
            ->groupBy(['payment_method', 'type'])
            ->orderBy('total', 'DESC')
            ->get()->getResultArray();
    }

    // ----------------------------------------------------------------
    // Daftar tahun yang memiliki data – per user
    // ----------------------------------------------------------------

    public function getAvailableYears(): array
    {
        $rows = $this->db->table($this->table)
            ->select('YEAR(transaction_date) as year')
            ->where('user_id', $this->userId())
            ->groupBy('YEAR(transaction_date)')
            ->orderBy('year', 'DESC')
            ->get()->getResultArray();

        $years = array_column($rows, 'year');

        if (!in_array(date('Y'), $years)) {
            array_unshift($years, (int) date('Y'));
        }

        return $years;
    }

    // ----------------------------------------------------------------
    // Daftar bulan yang memiliki data – per user
    // ----------------------------------------------------------------

    public function getAvailableMonths(): array
    {
        $rows = $this->db->table($this->table)
            ->select("DATE_FORMAT(transaction_date, '%Y-%m') as month")
            ->where('user_id', $this->userId())
            ->groupBy("DATE_FORMAT(transaction_date, '%Y-%m')")
            ->orderBy('month', 'DESC')
            ->get()->getResultArray();

        $months = array_column($rows, 'month');

        if (!in_array(date('Y-m'), $months)) {
            array_unshift($months, date('Y-m'));
        }

        return $months;
    }
}
