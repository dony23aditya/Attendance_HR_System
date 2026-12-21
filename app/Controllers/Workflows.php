<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use CodeIgniter\HTTP\RedirectResponse;

class Workflows extends BaseController
{
    public function checkin(): RedirectResponse
    {
        $employeeId = (int) $this->request->getPost('employee_id');
        if ($employeeId < 1 || ! (new EmployeeModel())->find($employeeId)) return app_redirect(app_path('m/absensi-wajah'))->with('error', 'Pilih karyawan demo yang valid.');
        $db = db_connect();
        $today = date('Y-m-d');
        $event = $db->table('attendance_transactions')->where(['employee_id' => $employeeId, 'work_date' => $today])->orderBy('id', 'DESC')->get()->getRowArray();
        $now = date('Y-m-d H:i:s');
        if ($event && empty($event['check_out'])) {
            $start = strtotime($event['check_in'] ?: $now); $duration = max(0, (time() - $start) / 3600);
            $db->table('attendance_transactions')->where('id', $event['id'])->update(['check_out' => $now, 'overtime_hours' => max(0, round($duration - 9, 2))]);
            $message = 'Check-out demo dicatat.';
        } elseif (! $event) {
            $late = max(0, (int) floor((time() - strtotime($today . ' 08:00:00')) / 60));
            $db->table('attendance_transactions')->insert(['employee_id' => $employeeId, 'work_date' => $today, 'check_in' => $now, 'status' => $late ? 'Terlambat' : 'Hadir', 'late_minutes' => min(600, $late), 'created_at' => $now]);
            $message = 'Check-in demo dicatat. Validasi wajah/GPS tidak dilakukan.';
        } else {
            return app_redirect(app_path('m/absensi-wajah'))->with('error', 'Karyawan sudah check-out hari ini.');
        }
        return app_redirect(app_path('m/absensi-wajah'))->with('success', $message);
    }

    public function generateAttendance(): RedirectResponse
    {
        $period = $this->validPeriod((string) $this->request->getPost('period'));
        if (! $period) return app_redirect(app_path('m/generate-absensi'))->with('error', 'Periode harus berformat YYYY-MM.');
        $db = db_connect(); $start = $period . '-01'; $end = date('Y-m-t', strtotime($start));
        $employees = (new EmployeeModel())->where('employment_status', 'Aktif')->findAll();
        $created = 0;
        foreach ($employees as $employee) {
            $events = $db->table('attendance_transactions')->where('employee_id', $employee['id'])->where('work_date >=', $start)->where('work_date <=', $end)->get()->getResultArray();
            $present = count(array_filter($events, static fn ($row) => $row['status'] !== 'Tidak Hadir'));
            $late = array_sum(array_map(static fn ($row) => (int) $row['late_minutes'], $events));
            $overtime = array_sum(array_map(static fn ($row) => (float) $row['overtime_hours'], $events));
            $db->table('attendance_summaries')->insert(['period_key' => $period, 'employee_id' => $employee['id'], 'days_present' => $present, 'days_absent' => max(0, 22 - $present), 'late_minutes' => $late, 'overtime_hours' => $overtime, 'status' => 'Review', 'created_at' => date('Y-m-d H:i:s')]);
            $created++;
        }
        return app_redirect(app_path('m/generate-absensi'))->with('success', "Generate selesai untuk {$created} karyawan aktif. Periksa hasil sebelum dipakai payroll.");
    }

    public function generatePayroll(): RedirectResponse
    {
        $period = $this->validPeriod((string) $this->request->getPost('period'));
        if (! $period) return app_redirect(app_path('m/hitung-gaji'))->with('error', 'Periode harus berformat YYYY-MM.');
        $db = db_connect(); $employees = (new EmployeeModel())->where('employment_status', 'Aktif')->findAll();
        $grossTotal = 0; $deductionTotal = 0; $details = [];
        foreach ($employees as $employee) {
            $summary = $db->table('attendance_summaries')->where(['period_key' => $period, 'employee_id' => $employee['id']])->orderBy('id', 'DESC')->get()->getRowArray();
            $salary = (float) $employee['base_salary'];
            $overtime = (float) ($summary['overtime_hours'] ?? 0) * 25000;
            $lateDeduction = min($salary * 0.1, (int) ($summary['late_minutes'] ?? 0) * 1000);
            $gross = $salary + $overtime;
            $net = max(0, $gross - $lateDeduction);
            $grossTotal += $gross; $deductionTotal += $lateDeduction;
            $details[] = ['employee_id' => (int) $employee['id'], 'name' => $employee['full_name'], 'gross' => $gross, 'deductions' => $lateDeduction, 'net' => $net, 'overtime' => $overtime];
        }
        $db->table('payroll_runs')->insert(['period_key' => $period, 'status' => 'Simulasi · belum disahkan', 'employee_count' => count($employees), 'gross_total' => $grossTotal, 'deduction_total' => $deductionTotal, 'net_total' => $grossTotal - $deductionTotal, 'details_json' => json_encode($details, JSON_UNESCAPED_UNICODE), 'created_at' => date('Y-m-d H:i:s')]);
        return app_redirect(app_path('m/hitung-gaji'))->with('success', 'Simulasi payroll demo dibuat; pajak/BPJS dan transfer bank tidak dihitung.');
    }

    public function generatePayslip(): RedirectResponse
    {
        $runId = (int) $this->request->getPost('payroll_run_id');
        $db = db_connect(); $run = $db->table('payroll_runs')->where('id', $runId)->get()->getRowArray();
        if (! $run) return app_redirect(app_path('m/generate-slip'))->with('error', 'Pilih simulasi payroll yang valid.');
        $details = json_decode($run['details_json'] ?? '[]', true) ?: []; $count = 0;
        foreach ($details as $row) {
            $db->table('payslips')->insert(['payroll_run_id' => $runId, 'employee_id' => $row['employee_id'], 'period_key' => $run['period_key'], 'gross_amount' => $row['gross'], 'deductions' => $row['deductions'], 'net_amount' => $row['net'], 'created_at' => date('Y-m-d H:i:s')]);
            $count++;
        }
        return app_redirect(app_path('m/slip-gaji'))->with('success', "{$count} slip demo dibuat.");
    }

    public function printSlip(int $id): string|RedirectResponse
    {
        $row = db_connect()->table('payslips')->select('payslips.*, employees.full_name, employees.employee_code, employees.department, employees.position')->join('employees', 'employees.id = payslips.employee_id')->where('payslips.id', $id)->get()->getRowArray();
        if (! $row) return app_redirect(app_path('m/slip-gaji'))->with('error', 'Slip tidak ditemukan.');
        return view('payslip_print', ['slip' => $row]);
    }

    private function validPeriod(string $period): ?string
    {
        return preg_match('/^20\d{2}-(0[1-9]|1[0-2])$/', $period) ? $period : null;
    }
}
