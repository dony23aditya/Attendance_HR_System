<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\MasterRecordModel;
use CodeIgniter\HTTP\RedirectResponse;

class Hr extends BaseController
{
    private array $masterModules = ['level-grup', 'ptkp', 'income', 'deduct', 'jabatan', 'hari-libur', 'shift', 'jenis-absensi', 'periode'];

    public function saveEmployee(): RedirectResponse
    {
        $rules = [
            'employee_code' => 'required|max_length[30]', 'full_name' => 'required|min_length[2]|max_length[160]',
            'email' => 'permit_empty|valid_email|max_length[190]', 'base_salary' => 'permit_empty|decimal|greater_than_equal_to[0]',
        ];
        if (! $this->validate($rules)) {
            return app_redirect(app_path('m/karyawan'))->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $model = new EmployeeModel();
        $data = [
            'employee_code' => trim((string) $this->request->getPost('employee_code')),
            'full_name' => trim((string) $this->request->getPost('full_name')),
            'email' => trim((string) $this->request->getPost('email')) ?: null,
            'department' => trim((string) $this->request->getPost('department')) ?: null,
            'position' => trim((string) $this->request->getPost('position')) ?: null,
            'employment_status' => trim((string) $this->request->getPost('employment_status')) ?: 'Aktif',
            'marital_status' => trim((string) $this->request->getPost('marital_status')) ?: 'TK/0',
            'base_salary' => (float) ($this->request->getPost('base_salary') ?: 0),
            'bank_name' => trim((string) $this->request->getPost('bank_name')) ?: null,
            'bank_account_masked' => trim((string) $this->request->getPost('bank_account_masked')) ?: null,
        ];
        $id = (int) $this->request->getPost('id');
        try {
            if ($id > 0) $model->update($id, $data); else $model->insert($data);
            $this->audit('employee_saved', 'employees', $id ?: (int) $model->getInsertID());
            return app_redirect(app_path('m/karyawan'))->with('success', $id ? 'Data karyawan diperbarui.' : 'Karyawan ditambahkan.');
        } catch (\Throwable $e) {
            return app_redirect(app_path('m/karyawan'))->withInput()->with('error', 'Data tidak tersimpan. Periksa kode/NIK unik dan koneksi MySQL.');
        }
    }

    public function saveRecord(): RedirectResponse
    {
        $module = (string) $this->request->getPost('module_key');
        if (! in_array($module, $this->masterModules, true)) return redirect()->to('/')->with('error', 'Modul master tidak diizinkan.');
        $rules = ['code' => 'required|max_length[60]', 'name' => 'required|min_length[2]|max_length[160]'];
        if (! $this->validate($rules)) return app_redirect(app_path('m/' . $module))->withInput()->with('error', 'Kode dan nama wajib diisi.');
        $model = new MasterRecordModel();
        $id = (int) $this->request->getPost('id');
        $data = [
            'module_key' => $module, 'code' => trim((string) $this->request->getPost('code')),
            'name' => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'is_active' => (int) $this->request->getPost('is_active') === 1,
        ];
        try {
            if ($id > 0) $model->update($id, $data); else $model->insert($data);
            $this->audit('master_saved', $module, $id ?: (int) $model->getInsertID());
            return app_redirect(app_path('m/' . $module))->with('success', 'Master data tersimpan.');
        } catch (\Throwable $e) {
            return app_redirect(app_path('m/' . $module))->withInput()->with('error', 'Data gagal disimpan; periksa koneksi.');
        }
    }

    public function deleteRecord(int $id): RedirectResponse
    {
        $module = (string) $this->request->getPost('module_key');
        if (! in_array($module, $this->masterModules, true)) return redirect()->to('/');
        try {
            (new MasterRecordModel())->update($id, ['is_active' => false]);
            $this->audit('master_deactivated', $module, $id);
            return app_redirect(app_path('m/' . $module))->with('success', 'Master dinonaktifkan (data tidak dihapus).');
        } catch (\Throwable $e) {
            return app_redirect(app_path('m/' . $module))->with('error', 'Perubahan status gagal.');
        }
    }

    private function audit(string $action, string $type, int $id): void
    {
        try { db_connect()->table('activity_logs')->insert(['action' => $action, 'record_type' => $type, 'record_id' => $id, 'metadata_json' => json_encode(['actor' => 'demo-session']), 'created_at' => date('Y-m-d H:i:s')]); } catch (\Throwable $e) { log_message('warning', 'Audit event failed: {message}', ['message' => $e->getMessage()]); }
    }
}
