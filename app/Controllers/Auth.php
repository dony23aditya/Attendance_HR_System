<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    public function login(): string
    {
        return view('login');
    }

    public function start(): RedirectResponse
    {
        $portal = rtrim((string) getenv('MANUS_OAUTH_PORTAL_URL'), '/');
        $projectId = (string) getenv('MANUS_PROJECT_ID');
        if ($portal === '' || $projectId === '') {
            return app_redirect(app_path('login'))->with('error', 'Konfigurasi Manus OAuth belum tersedia pada runtime.');
        }
        $origin = $this->frontendOrigin();
        $redirectUri = $origin . '/manus-oauth/callback';
        $nonce = bin2hex(random_bytes(24));
        session()->set('manus_oauth_nonce', $nonce);
        $state = rtrim(strtr(base64_encode(json_encode(['redirectUri' => $redirectUri, 'nonce' => $nonce])), '+/', '-_'), '=');
        $url = $portal . '/app-auth?' . http_build_query([
            'appId' => $projectId,
            'redirectUri' => $redirectUri,
            'state' => $state,
            'responseType' => 'code',
        ]);
        return redirect()->to($url);
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();
        return redirect()->redirect('/login')->deleteCookie('webdev_app_session');
    }

    private function frontendOrigin(): string
    {
        $remoteAddress = trim((string) $this->request->getServer('REMOTE_ADDR'));
        if (! in_array($remoteAddress, ['127.0.0.1', '::1'], true)) return 'https://localhost';

        $host = trim(explode(',', (string) $this->request->getServer('HTTP_X_FORWARDED_HOST'))[0]);
        $scheme = strtolower(trim(explode(',', (string) $this->request->getServer('HTTP_X_FORWARDED_PROTO'))[0]));
        if ($scheme === 'https' && preg_match('/^[A-Za-z0-9.-]+\.manus\.computer$/', $host)) {
            return 'https://' . strtolower($host);
        }
        if (preg_match('/^(localhost|127\.0\.0\.1)(:\d{1,5})?$/', $host) && in_array($scheme, ['http', 'https'], true)) {
            return $scheme . '://' . $host;
        }
        return 'https://localhost';
    }
}
