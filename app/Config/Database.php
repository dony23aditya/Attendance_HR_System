<?php

namespace Config;

use CodeIgniter\Database\Config;

class Database extends Config
{
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;
    public string $defaultGroup = 'default';
    public array $default;
    public array $tests = [
        'DSN' => '', 'hostname' => '127.0.0.1', 'username' => '', 'password' => '',
        'database' => ':memory:', 'DBDriver' => 'SQLite3', 'DBPrefix' => 'db_',
        'pConnect' => false, 'DBDebug' => true, 'charset' => 'utf8', 'DBCollat' => '',
        'swapPre' => '', 'encrypt' => false, 'compress' => false, 'strictOn' => true,
        'failover' => [], 'port' => 3306, 'foreignKeys' => true, 'busyTimeout' => 1000,
        'synchronous' => null, 'dateFormat' => ['date' => 'Y-m-d', 'datetime' => 'Y-m-d H:i:s', 'time' => 'H:i:s'],
    ];

    public function __construct()
    {
        parent::__construct();
        $url = getenv('DATABASE_URL') ?: '';
        $parts = $url !== '' ? parse_url($url) : false;
        parse_str(is_array($parts) ? ($parts['query'] ?? '') : '', $query);
        $remoteHost = is_array($parts) ? ($parts['host'] ?? '') : '';
        $sslConfig = $remoteHost !== '' && ! in_array($remoteHost, ['localhost', '127.0.0.1'], true)
            ? ['ssl_ca' => getenv('DATABASE_SSL_CA') ?: '/etc/ssl/certs/ca-certificates.crt', 'ssl_verify' => true]
            : false;
        $this->default = [
            'DSN' => '',
            'hostname' => is_array($parts) ? ($parts['host'] ?? '127.0.0.1') : (getenv('DB_HOST') ?: '127.0.0.1'),
            'username' => is_array($parts) ? rawurldecode($parts['user'] ?? '') : (getenv('DB_USER') ?: ''),
            'password' => is_array($parts) ? rawurldecode($parts['pass'] ?? '') : (getenv('DB_PASSWORD') ?: ''),
            'database' => is_array($parts) ? ltrim(rawurldecode($parts['path'] ?? ''), '/') : (getenv('DB_NAME') ?: ''),
            'DBDriver' => 'MySQLi', 'DBPrefix' => '', 'pConnect' => false,
            'DBDebug' => ENVIRONMENT !== 'production', 'charset' => 'utf8mb4',
            'DBCollat' => 'utf8mb4_unicode_ci', 'swapPre' => '', 'encrypt' => $sslConfig,
            'compress' => false, 'strictOn' => true, 'failover' => [],
            'port' => is_array($parts) ? (int) ($parts['port'] ?? 3306) : (int) (getenv('DB_PORT') ?: 3306),
            'numberNative' => false, 'foundRows' => false,
            'dateFormat' => ['date' => 'Y-m-d', 'datetime' => 'Y-m-d H:i:s', 'time' => 'H:i:s'],
        ];
        if (ENVIRONMENT === 'testing') {
            $this->defaultGroup = 'tests';
        }
    }
}
