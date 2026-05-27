<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCategoriesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true, 'comment' => 'NULL=global, isi=milik user'],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'type'        => ['type' => 'ENUM', 'constraint' => ['income', 'expense']],
            'icon'        => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'tag'],
            'color'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => '#6366f1'],
            'description' => ['type' => 'TEXT', 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->createTable('categories');

        $this->db->query('ALTER TABLE categories ADD CONSTRAINT fk_categories_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE');
    }

    public function down(): void
    {
        $this->forge->dropTable('categories', true);
    }
}
