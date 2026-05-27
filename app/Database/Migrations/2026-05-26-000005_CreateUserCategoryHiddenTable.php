<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabel untuk menyimpan kategori global yang "disembunyikan" oleh user tertentu.
 * Ketika user "menghapus" kategori global, record masuk ke sini (bukan dihapus dari DB).
 * Saat user "mengedit" kategori global, dibuat salinan pribadi lalu kategori global di-hide.
 */
class CreateUserCategoryHiddenTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'category_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'category_id']); // cegah duplikat
        $this->forge->createTable('user_category_hidden');

        $this->db->query('ALTER TABLE user_category_hidden
            ADD CONSTRAINT fk_uch_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            ADD CONSTRAINT fk_uch_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
        ');
    }

    public function down(): void
    {
        $this->forge->dropTable('user_category_hidden', true);
    }
}
