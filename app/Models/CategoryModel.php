<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'user_id',
        'name',
        'type',
        'icon',
        'color',
        'description',
        'is_active',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]',
        'type' => 'required|in_list[income,expense]',
    ];

    // ----------------------------------------------------------------
    // Helper – ambil user_id dari session
    // ----------------------------------------------------------------

    private function userId(): int
    {
        return (int) session()->get('user_id');
    }

    // ----------------------------------------------------------------
    // Kategori berdasarkan tipe (global + milik user, kecuali yang di-hide)
    // ----------------------------------------------------------------

    public function getByType(string $type): array
    {
        $userId = $this->userId();

        return $this->db->table($this->table . ' c')
            ->select('c.*')
            ->where('c.type', $type)
            ->where('c.is_active', 1)
            ->groupStart()
                ->where('c.user_id', $userId)
                ->orWhere('c.user_id IS NULL', null, false)
            ->groupEnd()
            ->whereNotIn('c.id', function ($builder) use ($userId) {
                return $builder->select('category_id')
                    ->from('user_category_hidden')
                    ->where('user_id', $userId);
            })
            ->orderBy('c.name', 'ASC')
            ->get()->getResultArray();
    }

    // ----------------------------------------------------------------
    // Semua kategori user (global + milik user) lengkap dengan statistik
    // Kecuali kategori global yang sudah di-hide oleh user ini
    // ----------------------------------------------------------------

    public function getAllWithCount(): array
    {
        $userId = $this->userId();

        // Subquery: category_id yang di-hide user ini
        $hiddenIds = $this->db->table('user_category_hidden')
            ->select('category_id')
            ->where('user_id', $userId)
            ->get()->getResultArray();
        $hiddenIdList = array_column($hiddenIds, 'category_id');

        $builder = $this->db->table('categories c')
            ->select('c.*, COUNT(t.id) as transaction_count, COALESCE(SUM(t.amount), 0) as total_amount')
            ->join(
                'transactions t',
                "t.category_id = c.id AND t.user_id = {$userId}",
                'left'
            )
            ->groupStart()
                ->where('c.user_id', $userId)
                ->orWhere('c.user_id IS NULL', null, false)
            ->groupEnd()
            ->groupBy('c.id')
            ->orderBy('c.type', 'ASC')
            ->orderBy('c.name', 'ASC');

        if (!empty($hiddenIdList)) {
            $builder->whereNotIn('c.id', $hiddenIdList);
        }

        return $builder->get()->getResultArray();
    }

    // ----------------------------------------------------------------
    // Cek apakah kategori ini MILIK user (bukan global)
    // ----------------------------------------------------------------

    public function isOwnedBy(int $categoryId): bool
    {
        $cat = $this->find($categoryId);
        return $cat && (int) $cat['user_id'] === $this->userId();
    }

    // ----------------------------------------------------------------
    // Cek apakah kategori ini GLOBAL (user_id = NULL)
    // ----------------------------------------------------------------

    public function isGlobal(int $categoryId): bool
    {
        $cat = $this->find($categoryId);
        return $cat && $cat['user_id'] === null;
    }

    // ----------------------------------------------------------------
    // Sembunyikan kategori global dari tampilan user tertentu
    // ----------------------------------------------------------------

    public function hideForUser(int $categoryId): void
    {
        $userId = $this->userId();
        // Pakai INSERT IGNORE / ON DUPLICATE KEY agar tidak duplikat
        $this->db->query(
            'INSERT IGNORE INTO user_category_hidden (user_id, category_id, created_at) VALUES (?, ?, NOW())',
            [$userId, $categoryId]
        );
    }

    // ----------------------------------------------------------------
    // Cek apakah nama kategori sudah ada untuk user ini (anti duplikat)
    // Cek di kategori milik user + kategori global yang belum di-hide
    // ----------------------------------------------------------------

    public function nameExistsForUser(string $name, string $type, ?int $excludeId = null): bool
    {
        $userId = $this->userId();

        // Kategori yang visible untuk user ini
        $builder = $this->db->table('categories c')
            ->select('c.id')
            ->groupStart()
                ->where('c.user_id', $userId)
                ->orWhere('c.user_id IS NULL', null, false)
            ->groupEnd()
            ->where('c.type', $type)
            ->where('LOWER(c.name)', strtolower($name))
            ->where('c.is_active', 1);

        // Kecualikan kategori yang di-hide
        $hiddenIds = $this->db->table('user_category_hidden')
            ->select('category_id')
            ->where('user_id', $userId)
            ->get()->getResultArray();
        $hiddenIdList = array_column($hiddenIds, 'category_id');

        if (!empty($hiddenIdList)) {
            $builder->whereNotIn('c.id', $hiddenIdList);
        }

        if ($excludeId !== null) {
            $builder->where('c.id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }

    // ----------------------------------------------------------------
    // Hitung transaksi yang menggunakan kategori ini — milik user tertentu
    // ----------------------------------------------------------------

    public function countByCategory(int $categoryId, int $userId): int
    {
        return (int) $this->db->table('transactions')
            ->where('category_id', $categoryId)
            ->where('user_id', $userId)
            ->countAllResults();
    }

    // ----------------------------------------------------------------
    // Buat salinan pribadi dari kategori global (untuk "edit global")
    // ----------------------------------------------------------------

    public function cloneGlobalForUser(int $globalCategoryId, array $newData): int
    {
        $global = $this->find($globalCategoryId);
        if (!$global) {
            return 0;
        }

        $insertId = $this->insert([
            'user_id'     => $this->userId(),
            'name'        => $newData['name'] ?? $global['name'],
            'type'        => $newData['type'] ?? $global['type'],
            'icon'        => $newData['icon'] ?? $global['icon'],
            'color'       => $newData['color'] ?? $global['color'],
            'description' => $newData['description'] ?? $global['description'],
            'is_active'   => 1,
        ]);

        // Sembunyikan kategori global yang asli
        $this->hideForUser($globalCategoryId);

        return (int) $insertId;
    }
}
