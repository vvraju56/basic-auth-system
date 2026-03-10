<?php
declare(strict_types=1);

header('Content-Type: application/json');

require_once 'db_mysql.php';
require_once 'redis.php';

function send_json(int $statusCode, array $payload): void {
    http_response_code($statusCode);
    echo json_encode($payload);
    exit;
}

function request_data(): array {
    if (!empty($_POST)) {
        return $_POST;
    }

    $raw = file_get_contents('php://input');
    if (!$raw) {
        return [];
    }

    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(405, [
        'success' => false,
        'message' => 'Method not allowed.',
    ]);
}

$data = request_data();
$email = trim((string)($data['email'] ?? ''));
$password = (string)($data['password'] ?? '');

if ($email === '' || $password === '') {
    send_json(422, [
        'success' => false,
        'message' => 'Email and password are required.',
    ]);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    send_json(422, [
        'success' => false,
        'message' => 'Invalid email format.',
    ]);
}

try {
    $user = $mysqlDb->verifyUser($email, $password);
    if (!$user) {
        send_json(401, [
            'success' => false,
            'message' => 'Invalid email or password.',
        ]);
    }

    $token = bin2hex(random_bytes(32));
    $sessionSaved = $redisConn->setSession($email, $token, 3600);

    if (!$sessionSaved) {
        send_json(500, [
            'success' => false,
            'message' => 'Unable to create login session.',
        ]);
    }

    send_json(200, [
        'success' => true,
        'message' => 'Login successful.',
        'token' => $token,
        'email' => $user['email'],
        'username' => $user['username'],
    ]);
} catch (Throwable $e) {
    send_json(500, [
        'success' => false,
        'message' => 'Internal server error.',
    ]);
}