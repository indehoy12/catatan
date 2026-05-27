<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeder untuk data awal: kategori global, preset nominal, settings
 * Jalankan: php spark db:seed InitialDataSeeder
 */
class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        // Settings
        $this->db->table('settings')->insertBatch([
            ['key' => 'app_name',           'value' => 'KasKu',  'description' => 'Nama Aplikasi'],
            ['key' => 'currency',           'value' => 'IDR',    'description' => 'Mata Uang'],
            ['key' => 'currency_symbol',    'value' => 'Rp',     'description' => 'Simbol Mata Uang'],
            ['key' => 'date_format',        'value' => 'd M Y',  'description' => 'Format Tanggal'],
            ['key' => 'fiscal_month_start', 'value' => '1',      'description' => 'Awal Bulan Fiskal'],
        ]);

        // Kategori global (user_id = NULL)
        $this->db->table('categories')->insertBatch([
            ['user_id' => null, 'name' => 'Gaji',               'type' => 'income',  'icon' => 'briefcase',    'color' => '#10b981'],
            ['user_id' => null, 'name' => 'Bonus',              'type' => 'income',  'icon' => 'gift',         'color' => '#06b6d4'],
            ['user_id' => null, 'name' => 'Penjualan',          'type' => 'income',  'icon' => 'shopping-bag', 'color' => '#8b5cf6'],
            ['user_id' => null, 'name' => 'Investasi',          'type' => 'income',  'icon' => 'trending-up',  'color' => '#f59e0b'],
            ['user_id' => null, 'name' => 'Freelance',          'type' => 'income',  'icon' => 'code',         'color' => '#ec4899'],
            ['user_id' => null, 'name' => 'Lain-lain',          'type' => 'income',  'icon' => 'plus-circle',  'color' => '#6366f1'],
            ['user_id' => null, 'name' => 'Makanan & Minuman',  'type' => 'expense', 'icon' => 'coffee',       'color' => '#ef4444'],
            ['user_id' => null, 'name' => 'Transportasi',       'type' => 'expense', 'icon' => 'truck',        'color' => '#f97316'],
            ['user_id' => null, 'name' => 'Belanja',            'type' => 'expense', 'icon' => 'shopping-cart','color' => '#eab308'],
            ['user_id' => null, 'name' => 'Tagihan & Utilitas', 'type' => 'expense', 'icon' => 'zap',          'color' => '#84cc16'],
            ['user_id' => null, 'name' => 'Kesehatan',          'type' => 'expense', 'icon' => 'heart',        'color' => '#14b8a6'],
            ['user_id' => null, 'name' => 'Hiburan',            'type' => 'expense', 'icon' => 'music',        'color' => '#a855f7'],
            ['user_id' => null, 'name' => 'Pendidikan',         'type' => 'expense', 'icon' => 'book',         'color' => '#3b82f6'],
            ['user_id' => null, 'name' => 'Lain-lain',          'type' => 'expense', 'icon' => 'minus-circle', 'color' => '#6b7280'],
        ]);

        // Preset nominal
        $this->db->table('nominal_presets')->insertBatch([
            ['amount' => 5000,    'label' => 'Rp 5.000',     'type' => 'both', 'sort_order' => 1],
            ['amount' => 10000,   'label' => 'Rp 10.000',    'type' => 'both', 'sort_order' => 2],
            ['amount' => 20000,   'label' => 'Rp 20.000',    'type' => 'both', 'sort_order' => 3],
            ['amount' => 25000,   'label' => 'Rp 25.000',    'type' => 'both', 'sort_order' => 4],
            ['amount' => 50000,   'label' => 'Rp 50.000',    'type' => 'both', 'sort_order' => 5],
            ['amount' => 75000,   'label' => 'Rp 75.000',    'type' => 'both', 'sort_order' => 6],
            ['amount' => 100000,  'label' => 'Rp 100.000',   'type' => 'both', 'sort_order' => 7],
            ['amount' => 150000,  'label' => 'Rp 150.000',   'type' => 'both', 'sort_order' => 8],
            ['amount' => 200000,  'label' => 'Rp 200.000',   'type' => 'both', 'sort_order' => 9],
            ['amount' => 250000,  'label' => 'Rp 250.000',   'type' => 'both', 'sort_order' => 10],
            ['amount' => 500000,  'label' => 'Rp 500.000',   'type' => 'both', 'sort_order' => 11],
            ['amount' => 1000000, 'label' => 'Rp 1.000.000', 'type' => 'both', 'sort_order' => 12],
        ]);

        echo "Initial data seeded successfully!\n";
    }
}
