<?php
/**
 * 数据库与系统配置（不提交真实凭据）
 *
 * 生产环境优先通过环境变量读取；未配置环境变量时，可在服务器本地复制
 * core/config.local.php 填写真实值，该文件已被 .gitignore 排除。
 */

$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbPort = getenv('DB_PORT') ?: '3306';
$dbUser = getenv('DB_USER') ?: '';
$dbPass = getenv('DB_PASSWORD') ?: '';
$dbName = getenv('DB_NAME') ?: '';
$dbPrefix = getenv('DB_PREFIX') ?: 'qlf_';

$localConfigFile = __DIR__ . '/config.local.php';
$localConfig = file_exists($localConfigFile) ? require $localConfigFile : [];

return [
    'database' => [
        'host'     => $localConfig['database']['host'] ?? $dbHost,
        'port'     => (int) ($localConfig['database']['port'] ?? $dbPort),
        'user'     => $localConfig['database']['user'] ?? $dbUser,
        'password' => $localConfig['database']['password'] ?? $dbPass,
        'dbname'   => $localConfig['database']['dbname'] ?? $dbName,
        'charset'  => 'utf8mb4',
        'prefix'   => $localConfig['database']['prefix'] ?? $dbPrefix
    ],
    'system' => [
        'name'    => $localConfig['system']['name'] ?? 'QQ快捷登录',
        'version' => '1.0.0',
        'debug'   => false
    ]
];
