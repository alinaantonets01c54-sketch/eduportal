<?php

/*
 * Допоміжний скрипт для setup.ps1.
 *   php scripts/db.php ping       перевірити вхід EP_USER/EP_PASS (і базу EP_DB, якщо задана)
 *   php scripts/db.php provision  під root створити бази EP_DB, EP_DB_test і користувача EP_APP_USER
 *   php scripts/db.php users      кількість користувачів у базі з .env (0, якщо таблиці ще немає)
 *   php scripts/db.php admin-password  задати адміністратору пароль з ADMIN_PASSWORD (для сервера)
 */

$action = $argv[1] ?? 'ping';

function env_or(string $key, string $default = ''): string
{
    $value = getenv($key);

    return $value === false ? $default : $value;
}

function safe_name(string $name): string
{
    if (! preg_match('/^[A-Za-z0-9_]{1,64}$/', $name)) {
        throw new InvalidArgumentException("Недопустима назва: {$name}");
    }

    return $name;
}

try {
    if ($action === 'users' || $action === 'admin-password') {
        require __DIR__.'/../vendor/autoload.php';
        $app = require __DIR__.'/../bootstrap/app.php';
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        $db = Illuminate\Support\Facades\DB::class;

        if ($action === 'users') {
            echo Illuminate\Support\Facades\Schema::hasTable('users') ? $db::table('users')->count() : 0;
            exit(0);
        }

        $password = env_or('ADMIN_PASSWORD');
        if (strlen($password) < 8) {
            throw new InvalidArgumentException('ADMIN_PASSWORD має містити щонайменше 8 символів');
        }
        $db::table('users')->where('email', 'admin@eduportal.test')
            ->update(['password' => Illuminate\Support\Facades\Hash::make($password)]);
        exit(0);
    }

    $host = env_or('EP_HOST', '127.0.0.1');
    $port = env_or('EP_PORT', '3306');
    $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", env_or('EP_USER', 'root'), env_or('EP_PASS'), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 5,
    ]);

    if ($action === 'ping') {
        if (env_or('EP_DB') !== '') {
            $pdo->exec('USE `'.safe_name(env_or('EP_DB')).'`');
        }
        exit(0);
    }

    if ($action === 'provision') {
        $db = safe_name(env_or('EP_DB', 'eduportal'));
        $user = safe_name(env_or('EP_APP_USER', 'eduportal_user'));
        $pass = $pdo->quote(env_or('EP_APP_PASS'));

        foreach ([$db, $db.'_test'] as $name) {
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        }
        foreach (['localhost', '127.0.0.1'] as $h) {
            $pdo->exec("CREATE USER IF NOT EXISTS '{$user}'@'{$h}' IDENTIFIED BY {$pass}");
            $pdo->exec("ALTER USER '{$user}'@'{$h}' IDENTIFIED BY {$pass}");
            $pdo->exec("GRANT ALL PRIVILEGES ON `{$db}`.* TO '{$user}'@'{$h}'");
            $pdo->exec("GRANT ALL PRIVILEGES ON `{$db}_test`.* TO '{$user}'@'{$h}'");
        }
        $pdo->exec('FLUSH PRIVILEGES');
        exit(0);
    }

    fwrite(STDERR, "Невідома дія: {$action}\n");
    exit(2);
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage().PHP_EOL);
    exit(1);
}
