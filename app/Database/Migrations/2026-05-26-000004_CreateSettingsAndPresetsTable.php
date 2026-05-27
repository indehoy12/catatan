<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettingsAndPresetsTable extends Migration
{
    public function up(): void
    {
        // settings table
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'key'         => ['type' => 'VARCHAR', 'constraint' => 100],
            'value'       => ['type' => 'TEXT', 'null' => true],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('key');
        $this->forge->createTable('settings');

        // nominal_presets table
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'amount'     => ['type' => 'DECIMAL', 'constraint' => '15,2'],
            'label'      => ['type' => 'VARCHAR', 'constraint' => 50],
            'type'       => ['type' => 'ENUM', 'constraint' => ['income','expense','both'], 'default' => 'both'],
            'sort_order' => ['type' => 'INT', 'default' => 0],
            'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('nominal_presets');
    }

    public function down(): void
    {
        $this->forge->dropTable('settings', true);
        $this->forge->dropTable('nominal_presets', true);
    }
}
