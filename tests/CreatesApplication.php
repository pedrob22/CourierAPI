<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use PDO;
use PDOException;

trait CreatesApplication
{
    /**
     * Creates the application.
     *
     * @return \Illuminate\Foundation\Application
     */
    public function createApplication()
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        if (env('APP_ENV') === 'testing' && env('DB_CONNECTION') === 'mysql') {
            $database = str_replace('`', '``', env('DB_DATABASE', 'courier_api_test'));
            $host = env('DB_HOST', '127.0.0.1');
            $port = env('DB_PORT', '3306');
            $username = env('DB_USERNAME', 'root');
            $password = env('DB_PASSWORD', '');

            try {
                $pdo = new PDO("mysql:host={$host};port={$port}", $username, $password);
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            } catch (PDOException $exception) {
                // Let the test suite fail naturally later with the underlying DB error.
            }
        }

        $app->make(Kernel::class)->bootstrap();

        return $app;
    }
}
