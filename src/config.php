<?php
/**
 * Database configuration and connection helper (PHP 5.6 compatible).
 */

function env_or_default($key, $default)
{
    $val = getenv($key);
    if ($val === false || $val === '') {
        return $default;
    }
    return $val;
}

function get_db_connection()
{
    $host = env_or_default('DB_HOST', 'db');
    $port = (int) env_or_default('DB_PORT', '3306');
    $name = env_or_default('DB_NAME', 'bookstore');
    $user = env_or_default('DB_USER', 'bookstore_user');
    $pass = env_or_default('DB_PASS', 'bookstore_pass');

    $result = array(
        'conn'          => null,
        'connected'     => false,
        'mysql_version' => null,
        'error'         => null,
        'host'          => $host,
        'database'      => $name,
    );

    if (env_or_default('USE_SAMPLE_DATA', '0') === '1') {
        return $result;
    }

    if (!class_exists('mysqli')) {
        $result['error'] = 'Extension mysqli chưa được kích hoạt.';
        return $result;
    }

    if (function_exists('mysqli_report')) {
        mysqli_report(MYSQLI_REPORT_OFF);
    }

    $conn = null;
    try {
        $conn = mysqli_init();
        if (!$conn) {
            $result['error'] = 'Không thể khởi tạo mysqli.';
            return $result;
        }
        $conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 2);
        $ok = @$conn->real_connect($host, $user, $pass, $name, $port);
        if (!$ok) {
            $result['error'] = $conn->connect_error ? $conn->connect_error : 'Không thể kết nối MySQL.';
            return $result;
        }
    } catch (Exception $e) {
        $result['error'] = $e->getMessage();
        return $result;
    }

    $conn->set_charset('utf8mb4');

    $version = $conn->server_info;
    $res = $conn->query('SELECT VERSION() AS v');
    if ($res) {
        $row = $res->fetch_assoc();
        if ($row && isset($row['v'])) {
            $version = $row['v'];
        }
        $res->free();
    }

    $result['conn'] = $conn;
    $result['connected'] = true;
    $result['mysql_version'] = $version;

    return $result;
}
