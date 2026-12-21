<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $db = $this->db;
        if ($db->table('employees')->countAllResults() === 0) {
            $now = date('Y-m-d H:i:s');
            $db->table('employees')->insertBatch([
                ['employee_code' => 'DEMO-001', 'full_name' => 'Ayu Pratama', 'email' => 'ayu.demo@example.test', 'department' => 'People & Culture', 'position' => 'HR Generalist', 'employment_status' => 'Aktif', 'marital_status' => 'TK/0', 'base_salary' => 7200000, 'bank_name' => 'Bank Nusantara', 'bank_account_masked' => '**** 1024', 'created_at' => $now, 'updated_at' => $now],
                ['employee_code' => 'DEMO-002', 'full_name' => 'Bima Santoso', 'email' => 'bima.demo@example.test', 'department' => 'Finance', 'position' => 'Finance Analyst', 'employment_status' => 'Aktif', 'marital_status' => 'K/1', 'base_salary' => 8500000, 'bank_name' => 'Bank Nusantara', 'bank_account_masked' => '**** 2048', 'created_at' => $now, 'updated_at' => $now],
                ['employee_code' => 'DEMO-003', 'full_name' => 'Citra Wulandari', 'email' => 'citra.demo@example.test', 'department' => 'Operations', 'position' => 'Operations Lead', 'employment_status' => 'Aktif', 'marital_status' => 'TK/0', 'base_salary' => 9800000, 'bank_name' => 'Bank Sejahtera', 'bank_account_masked' => '**** 3072', 'created_at' => $now, 'updated_at' => $now],
                ['employee_code' => 'DEMO-004', 'full_name' => 'Danu Wijaya', 'email' => 'danu.demo@example.test', 'department' => 'Technology', 'position' => 'Product Designer', 'employment_status' => 'Aktif', 'marital_status' => 'TK/0', 'base_salary' => 9000000, 'bank_name' => 'Bank Sejahtera', 'bank_account_masked' => '**** 4096', 'created_at' => $now, 'updated_at' => $now],
                ['employee_code' => 'DEMO-005', 'full_name' => 'Eka Lestari', 'email' => 'eka.demo@example.test', 'department' => 'Sales', 'position' => 'Account Executive', 'employment_status' => 'Kontrak', 'marital_status' => 'K/0', 'base_salary' => 7600000, 'bank_name' => 'Bank Nusantara', 'bank_account_masked' => '**** 5120', 'created_at' => $now, 'updated_at' => $now],
            ]);
        }
        if ($db->table('hrd_master_records')->countAllResults() === 0) {
            $now = date('Y-m-d H:i:s');
            $rows = [];
            $values = [
                'level-grup' => [['REG', 'Reguler'], ['MGR', 'Manajerial']],
                'ptkp' => [['TK0', 'TK/0 · Tidak kawin, 0 tanggungan'], ['K1', 'K/1 · Kawin, 1 tanggungan']],
                'income' => [['TUN-JAB', 'Tunjangan Jabatan'], ['TUN-TR', 'Tunjangan Transportasi'], ['BONUS', 'Bonus']],
                'deduct' => [['POT-TERLAMBAT', 'Potongan Keterlambatan'], ['PINJAMAN', 'Cicilan Pinjaman']],
                'jabatan' => [['HR-GEN', 'HR Generalist'], ['FIN-AN', 'Finance Analyst']],
                'hari-libur' => [['LIB-NAS', 'Hari Libur Nasional']],
                'shift' => [['SHIFT-REG', 'Shift Reguler 08.00–17.00']],
                'jenis-absensi' => [['HADIR', 'Hadir'], ['IZIN', 'Izin'], ['SAKIT', 'Sakit']],
                'periode' => [['2026-12', 'Desember 2026']],
            ];
            foreach ($values as $module => $items) foreach ($items as [$code, $name]) $rows[] = ['module_key' => $module, 'code' => $code, 'name' => $name, 'description' => 'Data sintetis untuk demonstrasi MVP.', 'config_json' => null, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now];
            $db->table('hrd_master_records')->insertBatch($rows);
        }
        if ($db->table('attendance_transactions')->countAllResults() === 0) {
            $today = date('Y-m-d'); $now = date('Y-m-d H:i:s');
            $employees = $db->table('employees')->select('id')->get()->getResultArray();
            foreach ($employees as $index => $employee) {
                $late = ($index % 3) * 7;
                $db->table('attendance_transactions')->insert(['employee_id' => $employee['id'], 'work_date' => $today, 'check_in' => $today . ' 08:' . str_pad((string) ($late + 1), 2, '0', STR_PAD_LEFT) . ':00', 'check_out' => $today . ' 17:15:00', 'status' => $late ? 'Terlambat' : 'Hadir', 'late_minutes' => $late, 'overtime_hours' => $index === 2 ? 1.25 : 0, 'created_at' => $now]);
            }
        }
    }
}
