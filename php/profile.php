<?php
declare(strict_types=1);

header('Content-Type: application/json');

require_once 'db_mysql.php';
require_once 'db_mongo.php';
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

function is_valid_token(string $token): bool {
    return (bool)preg_match('/^[a-f0-9]{64}$/', $token);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(405, [
        'success' => false,
        'message' => 'Method not allowed.',
    ]);
}

$data = request_data();
$email = trim((string)($data['email'] ?? ''));
$token = trim((string)($data['token'] ?? ''));

if ($email === '' || $token === '') {
    send_json(422, [
        'success' => false,
        'message' => 'Email and token are required.',
    ]);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    send_json(422, [
        'success' => false,
        'message' => 'Invalid email format.',
    ]);
}

if (!is_valid_token($token)) {
    send_json(422, [
        'success' => false,
        'message' => 'Invalid token format.',
    ]);
}

try {
    if (!$redisConn->verifySession($email, $token)) {
        send_json(401, [
            'success' => false,
            'message' => 'Invalid session',
        ]);
    }

    $user = $mysqlDb->getUserPublicByEmail($email);
    if (!$user) {
        send_json(404, [
            'success' => false,
            'message' => 'User not found.',
        ]);
    }

    $profile = $mongoDb->getProfile($email) ?: [
        'email' => $email,
        'age' => '',
        'dob' => '',
        'contact' => '',
    ];

    send_json(200, [
        'success' => true,
        'message' => 'Profile loaded.',
        'username' => $user['username'],
        'profile' => $profile,
    ]);
} catch (Throwable $e) {
    send_json(500, [
        'success' => false,
        'message' => 'Internal server error.',
    ]);
}