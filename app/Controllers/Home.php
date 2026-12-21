<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\MasterRecordModel;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    private array $groups = [
        'Overview' => [['dashboard', 'Dashboard HRD']],
        'Administrasi HR' => [
            ['karyawan', 'Karyawan'], ['level-grup', 'Level Grup'], ['ptkp', 'Status Kawin (PTKP)'],
            ['pelamar', 'Pelamar'], ['income', 'Jenis Pendapatan'], ['deduct', 'Jenis Potongan'],
            ['jabatan', 'Posisi / Level Jabatan'], ['hari-libur', 'Hari Libur'], ['shift', 'Shift'],
        ],
        'Layanan & Absensi' => [
            ['lembur', 'Lembur'], ['cuti', 'Cuti'], ['pinjaman', 'Pinjaman'], ['pengobatan', 'Pengobatan'],
            ['periode', 'Periode Penggajian'], ['jenis-absensi', 'Jenis Absensi'], ['absensi-wajah', 'Absensi Wajah'],
            ['whatsapp', 'Integrasi WhatsApp'], ['generate-absensi', 'Generate Absensi'],
            ['terlambat', 'Karyawan Terlambat'], ['karyawan-lembur', 'Karyawan Lembur'],
        ],
        'Payroll' => [
            ['hitung-gaji', 'Hitung Gaji'], ['slip-gaji', 'Slip Gaji'], ['generate-slip', 'Generate Slip Gaji'],
            ['pph21', 'Proses PPh 21'], ['cetak-slip', 'Cetak Slip Gaji'], ['cetak-massal', 'Cetak Slip Gaji Massal'],
            ['cetak-bank', 'Cetak Slip Gaji per Bank'],
        ],
    ];

    private array $masterLabels = [
        'level-grup' => 'Level Grup', 'ptkp' => 'Status Kawin (PTKP)', 'income' => 'Jenis Pendapatan',
        'deduct' => 'Jenis Potongan', 'jabatan' => 'Posisi / Level Jabatan', 'hari-libur' => 'Hari Libur',
        'shift' => 'Shift', 'jenis-absensi' => 'Jenis Absensi', 'periode' => 'Periode Penggajian',
    ];

    public function index(): string
    {
        return $this->renderPage('dashboard');
    }

    public function module(string $slug): string|ResponseInterface
    {
        $valid = ['karyawan', 'level-grup', 'ptkp', 'pelamar', 'income', 'deduct', 'jabatan', 'hari-libur', 'shift', 'lembur', 'cuti', 'pinjaman', 'pengobatan', 'periode', 'jenis-absensi', 'absensi-wajah', 'whatsapp', 'generate-absensi', 'terlambat', 'karyawan-lembur', 'hitung-gaji', 'slip-gaji', 'generate-slip', 'pph21', 'cetak-slip', 'cetak-massal', 'cetak-bank'];
        if (! in_array($slug, $valid, true)) {
            return $this->response->setStatusCode(404)->setBody('Modul tidak ditemukan');
        }
        return $this->renderPage($slug);
    }

    public function health(): ResponseInterface
    {
        return $this->response->setJSON(['status' => 'ok', 'app' => 'sahabiz', 'time' => date(DATE_ATOM)]);
    }

    private function renderPage(string $slug): string
    {
        $employees = new EmployeeModel();
        $masters = new MasterRecordModel();
        $dbReady = true;
        try {
            $employeeRows = $employees->orderBy('full_name')->findAll(100);
            $employeeCount = $employees->countAllResults();
            $attendanceCount = db_connect()->table('attendance_transactions')->countAllResults();
            $payrollRows = db_connect()->table('payroll_runs')->orderBy('id', 'DESC')->get(8)->getResultArray();
            $slipRows = db_connect()->table('payslips')->select('payslips.*, employees.full_name, employees.employee_code')->join('employees', 'employees.id = payslips.employee_id')->orderBy('payslips.id', 'DESC')->get(8)->getResultArray();
            $eventRows = db_connect()->table('attendance_transactions')->select('attendance_transactions.*, employees.full_name, employees.employee_code')->join('employees', 'employees.id = attendance_transactions.employee_id')->orderBy('attendance_transactions.id', 'DESC')->get(8)->getResultArray();
        } catch (\Throwable $e) {
            $dbReady = false;
            $employeeRows = [];
            $employeeCount = $attendanceCount = 0;
            $payrollRows = $slipRows = $eventRows = [];
        }
        $moduleName = $slug === 'dashboard' ? 'Dashboard HRD' : $this->labelFor($slug);
        $records = [];
        if (isset($this->masterLabels[$slug]) && $dbReady) {
            $records = $masters->where('module_key', $slug)->orderBy('id', 'DESC')->findAll(100);
        }
        return view('dashboard', [
            'groups' => $this->groups, 'active' => $slug, 'moduleName' => $moduleName,
            'employees' => $employeeRows, 'employeeCount' => $employeeCount,
            'attendanceCount' => $attendanceCount, 'payrollRows' => $payrollRows,
            'slipRows' => $slipRows, 'eventRows' => $eventRows, 'records' => $records,
            'masterModules' => $this->masterLabels, 'isMaster' => isset($this->masterLabels[$slug]),
            'dbReady' => $dbReady, 'period' => date('Y-m'), 'demoBanner' => 'MVP DEMO · gunakan data sintetis, bukan data karyawan nyata',
        ]);
    }

    private function labelFor(string $slug): string
    {
        foreach ($this->groups as $items) {
            foreach ($items as [$key, $label]) {
                if ($key === $slug) return $label;
            }
        }
        return ucfirst(str_replace('-', ' ', $slug));
    }
}
