<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ManusAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $jwt = (string) $request->getCookie('webdev_app_session');
        $claims = $this->validateProjectJwt($jwt);
        if ($claims === null) {
            session()->setFlashdata('error', 'Silakan masuk menggunakan akun Manus yang berwenang.');
            return redirect()->redirect('/login');
        }

        $openId = (string) ($claims['openId'] ?? '');
        $user = $this->resolveUser($jwt, $openId);
        if ($user === null || ! $user['is_active']) {
            session()->setFlashdata('error', 'Akun belum diizinkan atau identitas Manus tidak dapat diverifikasi.');
            return redirect()->redirect('/login');
        }
        if (! $this->roleCanAccess((string) $user['role'], trim($request->getUri()->getPath(), '/'))) {
            return service('response')->setStatusCode(403)->setBody('Akses ditolak. Role akun belum diberi izin untuk modul ini.');
        }
        session()->set('sahabiz_user', ['openId' => $openId, 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']]);
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}

    private function roleCanAccess(string $role, string $path): bool
    {
        $hrRoles = ['super_admin', 'hrd_manager'];
        $payrollRoles = ['super_admin', 'hrd_manager', 'payroll_staff', 'finance'];
        $payrollModules = ['hitung-gaji', 'slip-gaji', 'generate-slip', 'pph21', 'cetak-slip', 'cetak-massal', 'cetak-bank'];
        if ($path === '') return in_array($role, $payrollRoles, true);
        if (preg_match('#^m/([^/]+)$#', $path, $matches)) {
            return in_array($matches[1], $payrollModules, true)
                ? in_array($role, $payrollRoles, true)
                : in_array($role, $hrRoles, true);
        }
        if (in_array($path, ['employees/save', 'records/save', 'attendance/checkin', 'attendance/generate'], true)
            || preg_match('#^records/delete/\d+$#', $path)) {
            return in_array($role, $hrRoles, true);
        }
        if (in_array($path, ['payroll/generate', 'payslips/generate'], true) || preg_match('#^slip/\d+/print$#', $path)) {
            return in_array($role, $payrollRoles, true);
        }
        return in_array($role, $payrollRoles, true);
    }

    private function validateProjectJwt(string $jwt): ?array
    {
        $secret = getenv('MANUS_JWT_SECRET') ?: '';
        $projectId = getenv('MANUS_PROJECT_ID') ?: '';
        if ($jwt === '' || $secret === '' || $projectId === '') return null;
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) return null;
        [$head, $body, $signature] = $parts;
        $header = json_decode($this->decode($head), true);
        $claims = json_decode($this->decode($body), true);
        if (! is_array($header) || ($header['alg'] ?? '') !== 'HS256' || ! is_array($claims)) return null;
        $expected = $this->base64Url(hash_hmac('sha256', $head . '.' . $body, $secret, true));
        if (! hash_equals($expected, $signature)) return null;
        if ((string) ($claims['appId'] ?? '') !== $projectId || empty($claims['openId'])) return null;
        if (! isset($claims['exp']) || ! is_numeric($claims['exp']) || (int) $claims['exp'] <= time()) return null;
        return $claims;
    }

    private function decode(string $value): string
    {
        $decoded = base64_decode(strtr($value, '-_', '+/') . str_repeat('=', (4 - strlen($value) % 4) % 4), true);
        return $decoded === false ? '' : $decoded;
    }

    private function base64Url(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function resolveUser(string $jwt, string $openId): ?array
    {
        try {
            $db = db_connect();
            $existing = $db->table('app_users')->where('open_id', $openId)->get()->getRowArray();
            if ($existing) return $existing;

            $apiBase = rtrim((string) getenv('MANUS_OAUTH_API_URL'), '/');
            $projectId = (string) getenv('MANUS_PROJECT_ID');
            if ($apiBase === '' || ! function_exists('curl_init')) return null;
            $url = $apiBase . '/webdev.v1.WebDevAuthPublicService/GetUserInfoWithJwt';
            $handle = curl_init($url);
            curl_setopt_array($handle, [
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT => 10,
                CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                CURLOPT_POSTFIELDS => json_encode(['jwtToken' => $jwt, 'projectId' => $projectId]),
            ]);
            $body = curl_exec($handle);
            $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
            curl_close($handle);
            $identity = is_string($body) ? json_decode($body, true) : null;
            if ($status < 200 || $status >= 300 || ! is_array($identity) || (string) ($identity['openId'] ?? '') !== $openId) return null;

            $first = $db->table('app_users')->countAllResults() === 0;
            $row = [
                'open_id' => $openId,
                'name' => mb_substr(trim((string) ($identity['name'] ?? 'Pengguna Manus')), 0, 160),
                'email' => mb_substr(trim((string) ($identity['email'] ?? '')), 0, 190) ?: null,
                'role' => $first ? 'super_admin' : 'employee',
                'admin_slot' => $first ? 1 : null,
                'is_active' => true,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            try {
                $db->table('app_users')->insert($row);
            } catch (\Throwable $insertError) {
                $concurrent = $db->table('app_users')->where('open_id', $openId)->get()->getRowArray();
                if ($concurrent) return $concurrent;
                if (! $first) throw $insertError;
                $row['role'] = 'employee';
                $row['admin_slot'] = null;
                $db->table('app_users')->insert($row);
            }
            return $db->table('app_users')->where('open_id', $openId)->get()->getRowArray();
        } catch (\Throwable $e) {
            log_message('warning', 'Manus identity resolution failed: {message}', ['message' => $e->getMessage()]);
            return null;
        }
    }
}
