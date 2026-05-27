<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransactionsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'user_id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'transaction_code' => ['type' => 'VARCHAR', 'constraint' => 30],
            'type'             => ['type' => 'ENUM', 'constraint' => ['income', 'expense']],
            'category_id'      => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'amount'           => ['type' => 'DECIMAL', 'constraint' => '15,2'],
            'description'      => ['type' => 'TEXT', 'null' => true],
            'notes'            => ['type' => 'TEXT', 'null' => true],
            'payment_method'   => ['type' => 'ENUM', 'constraint' => ['cash','transfer','debit','credit','ewallet'], 'default' => 'cash'],
            'transaction_date' => ['type' => 'DATE'],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('transaction_code');
        $this->forge->addKey('user_id');
        $this->forge->addKey('category_id');
        $this->forge->addKey('transaction_date');
        $this->forge->createTable('transactions');

        $this->db->query('ALTER TABLE transactions ADD CONSTRAINT fk_transactions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE');
        $this->db->query('ALTER TABLE transactions ADD CONSTRAINT fk_transactions_category FOREIGN KEY (category_id) REFERENCES categories(id)');
    }

    public function down(): void
    {
        $this->forge->dropTable('transactions', true);
    }
}
