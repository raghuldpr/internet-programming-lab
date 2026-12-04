<?php
declare(strict_types=1);

require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/app.php';

date_default_timezone_set('Asia/Kolkata');
session_name('CSA' . substr(hash('sha256', __DIR__), 0, 16));
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
$_SESSION['token'] ??= bin2hex(random_bytes(24));
header('X-Content-Type-Options: nosniff');

try {
    $database = new LabData(__DIR__ . '/storage', $app);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            check(hash_equals($_SESSION['token'], input('token')), 'Refresh the page and try again.');
            $database->change(function (array &$data) use ($app) {
                $user = $data['accounts'][$_SESSION['user'] ?? ''] ?? null;
                return submit($app, $data, ($user['status'] ?? '') === 'Active' ? $user : null);
            });
            $_SESSION['message'] = $_SESSION['notice'] ?? 'Saved successfully.';
            unset($_SESSION['notice']);
        } catch (InvalidArgumentException $error) {
            $_SESSION['error'] = $error->getMessage();
        }
        $query = ['section' => input('section')] + ($_SESSION['next_query'] ?? []);
        unset($_SESSION['next_query']);
        header('Location: ?' . http_build_query($query), true, 303);
        exit;
    }
    $data = $database->read();
    $user = $data['accounts'][$_SESSION['user'] ?? ''] ?? null;
    if ($user && $user['status'] !== 'Active') {
        unset($_SESSION['user']);
        $user = null;
    }
    $role = $user['role'] ?? 'Guest';
    if (isset($_GET['download'])) {
        download($app, $data, $user);
        exit;
    }
    require __DIR__ . '/includes/view.php';
} catch (RuntimeException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo 'Unable to open local storage. Check that the storage folder is writable and the data file is valid.';
}
