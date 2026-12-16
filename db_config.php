<?php
/**
 * JerseyFlow - shared database connection and site settings.
 *
 * Online (Render): reads the DB_* environment variables and connects to
 * TiDB Cloud over a secure (TLS) connection.
 * On your PC (XAMPP): no DB_* variables are set, so it falls back to
 * localhost / root / no password, exactly like before.
 */

// Private settings kept only on your PC (never pushed to GitHub).
if (file_exists(__DIR__ . '/secrets.local.php')) {
    require_once __DIR__ . '/secrets.local.php';
}

if (!function_exists('jf_db_connect')) {
    function jf_db_connect()
    {
        $host = getenv('DB_HOST') ?: 'localhost';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
        $name = getenv('DB_NAME') ?: 'jerseyflow_new';
        $port = (int) (getenv('DB_PORT') ?: 3306);

        $conn = mysqli_init();
        $flags = 0;

        // Remote database (TiDB Cloud) requires TLS.
        if ($host !== 'localhost' && $host !== '127.0.0.1') {
            $ca = getenv('DB_SSL_CA') ?: '/etc/ssl/certs/ca-certificates.crt';
            mysqli_ssl_set($conn, null, null, $ca, null, null);
            $flags = MYSQLI_CLIENT_SSL;
        }

        mysqli_report(MYSQLI_REPORT_OFF);
        if (!@mysqli_real_connect($conn, $host, $user, $pass, $name, $port, null, $flags)) {
            die("Connection failed: " . mysqli_connect_error());
        }

        mysqli_set_charset($conn, 'utf8mb4');

        // Behave like XAMPP's relaxed defaults (the code relies on them).
        mysqli_query($conn, "SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION'");

        // Keep XAMPP's PHP 8.0 behaviour: errors return false instead of
        // throwing exceptions (the code checks return values).
        mysqli_report(MYSQLI_REPORT_OFF);

        return $conn;
    }
}

/**
 * Public base address of the site, used for payment return links.
 * Online: https://<your-app>.onrender.com/jerseyflow-ecommerce
 * Locally: http://localhost/jerseyflow-ecommerce
 * Override with the APP_URL environment variable if needed.
 */
if (!function_exists('jf_base_url')) {
    function jf_base_url()
    {
        $env = getenv('APP_URL');
        if ($env) {
            return rtrim($env, '/');
        }
        $proto = $_SERVER['HTTP_X_FORWARDED_PROTO']
            ?? ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http');
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return $proto . '://' . $host . '/jerseyflow-ecommerce';
    }
}

$conn = jf_db_connect();
