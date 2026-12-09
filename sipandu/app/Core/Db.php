<?php

declare(strict_types=1);

class Db
{
    private static ?PDO $instance = null;

    public static function connect(): PDO
    {
        if (self::$instance instanceof PDO) {
            return self::$instance;
        }

        $host = Env::get('MYSQLHOST')
            ?? Env::get('DB_HOST')
            ?? '127.0.0.1';

        $port = Env::get('MYSQLPORT')
            ?? Env::get('DB_PORT')
            ?? '3306';

        $dbName = Env::get('MYSQLDATABASE')
            ?? Env::get('DB_DATABASE')
            ?? 'db_pengaduan_fasilitas_kampus';

        $username = Env::get('MYSQLUSER')
            ?? Env::get('DB_USERNAME')
            ?? 'root';

        $password = Env::get('MYSQLPASSWORD')
            ?? Env::get('DB_PASSWORD')
            ?? '';

        $charset = 'utf8mb4';
        $dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset={$charset}";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            self::$instance = new PDO($dsn, $username, $password, $options);
            return self::$instance;
        } catch (PDOException $e) {
            $debug = filter_var(Env::get('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN);
            if ($debug) {
                die('Koneksi database gagal: ' . $e->getMessage());
            }
            http_response_code(500);
            die('Terjadi kesalahan koneksi ke database.');
        }
    }
}
