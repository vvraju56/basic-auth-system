<?php
declare(strict_types=1);

header('Content-Type: application/json');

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

    $redisConn->deleteSession($email);

    send_json(200, [
        'success' => true,
        'message' => 'Logged out successfully.',
    ]);
} catch (Throwable $e) {
    send_json(500, [
        'success' => false,
        'message' => 'Internal server error.',
    ]);
}