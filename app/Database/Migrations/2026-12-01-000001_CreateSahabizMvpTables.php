<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSahabizMvpTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'employee_code' => ['type' => 'VARCHAR', 'constraint' => 30],
            'full_name' => ['type' => 'VARCHAR', 'constraint' => 160],
            'email' => ['type' => 'VARCHAR', 'constraint' => 190, 'null' => true],
            'department' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'position' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'employment_status' => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'Aktif'],
            'marital_status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'TK/0'],
            'base_salary' => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'bank_name' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'bank_account_masked' => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('employee_code');
        $this->forge->createTable('employees', true);

        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'module_key' => ['type' => 'VARCHAR', 'constraint' => 50],
            'code' => ['type' => 'VARCHAR', 'constraint' => 60],
            'name' => ['type' => 'VARCHAR', 'constraint' => 160],
            'description' => ['type' => 'TEXT', 'null' => true],
            'config_json' => ['type' => 'JSON', 'null' => true],
            'is_active' => ['type' => 'BOOLEAN', 'default' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['module_key', 'code']);
        $this->forge->createTable('hrd_master_records', true);

        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'employee_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'work_date' => ['type' => 'DATE'],
            'check_in' => ['type' => 'DATETIME', 'null' => true],
            'check_out' => ['type' => 'DATETIME', 'null' => true],
            'status' => ['type' => 'VARCHAR', 'constraint' => 24, 'default' => 'Hadir'],
            'late_minutes' => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 0],
            'overtime_hours' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['employee_id', 'work_date']);
        $this->forge->createTable('attendance_transactions', true);

        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'period_key' => ['type' => 'CHAR', 'constraint' => 7],
            'employee_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'days_present' => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 0],
            'days_absent' => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 0],
            'late_minutes' => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 0],
            'overtime_hours' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 0],
            'status' => ['type' => 'VARCHAR', 'constraint' => 24, 'default' => 'Generated'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['period_key', 'employee_id']);
        $this->forge->createTable('attendance_summaries', true);

        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'period_key' => ['type' => 'CHAR', 'constraint' => 7],
            'status' => ['type' => 'VARCHAR', 'constraint' => 24, 'default' => 'Simulasi'],
            'employee_count' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'gross_total' => ['type' => 'DECIMAL', 'constraint' => '16,2', 'default' => 0],
            'deduction_total' => ['type' => 'DECIMAL', 'constraint' => '16,2', 'default' => 0],
            'net_total' => ['type' => 'DECIMAL', 'constraint' => '16,2', 'default' => 0],
            'details_json' => ['type' => 'JSON', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('period_key');
        $this->forge->createTable('payroll_runs', true);

        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'payroll_run_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'employee_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'period_key' => ['type' => 'CHAR', 'constraint' => 7],
            'gross_amount' => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'deductions' => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'net_amount' => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['payroll_run_id', 'employee_id']);
        $this->forge->createTable('payslips', true);

        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'action' => ['type' => 'VARCHAR', 'constraint' => 80],
            'record_type' => ['type' => 'VARCHAR', 'constraint' => 80],
            'record_id' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'metadata_json' => ['type' => 'JSON', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['record_type', 'record_id']);
        $this->forge->createTable('activity_logs', true);
    }

    public function down()
    {
        // Shared development/deployment data must never be dropped by an automatic rollback.
    }
}
