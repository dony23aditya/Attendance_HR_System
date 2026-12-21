<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAppUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'open_id' => ['type' => 'VARCHAR', 'constraint' => 190],
            'name' => ['type' => 'VARCHAR', 'constraint' => 160],
            'email' => ['type' => 'VARCHAR', 'constraint' => 190, 'null' => true],
            'role' => ['type' => 'VARCHAR', 'constraint' => 32, 'default' => 'employee'],
            'is_active' => ['type' => 'BOOLEAN', 'default' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('open_id');
        $this->forge->addKey('role');
        $this->forge->createTable('app_users', true);
    }

    public function down()
    {
        // Shared account and permission records must never be dropped automatically.
    }
}
