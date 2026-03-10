<?php
declare(strict_types=1);

header('Content-Type: application/json');

require_once 'db_mysql.php';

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
$username = trim((string)($data['username'] ?? ''));
$email = trim((string)($data['email'] ?? ''));
$password = (string)($data['password'] ?? '');

if ($username === '' || $email === '' || $password === '') {
    send_json(422, [
        'success' => false,
        'message' => 'All fields are required.',
    ]);
}

if (!preg_match('/^[A-Za-z0-9_.\- ]{3,50}$/', $username)) {
    send_json(422, [
        'success' => false,
        'message' => 'Username must be 3-50 characters and contain only letters, numbers, spaces, dot, underscore, or hyphen.',
    ]);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    send_json(422, [
        'success' => false,
        'message' => 'Invalid email format.',
    ]);
}

if (strlen($password) < 6 || strlen($password) > 72) {
    send_json(422, [
        'success' => false,
        'message' => 'Password must be between 6 and 72 characters.',
    ]);
}

try {
    if ($mysqlDb->emailExists($email)) {
        send_json(409, [
            'success' => false,
            'message' => 'Email already registered.',
        ]);
    }

    $created = $mysqlDb->registerUser($username, $email, $password);
    if (!$created) {
        send_json(500, [
            'success' => false,
            'message' => 'Registration failed. Please try again.',
        ]);
    }

    send_json(201, [
        'success' => true,
        'message' => 'Registration successful. Please login.',
    ]);
} catch (Throwable $e) {
    send_json(500, [
        'success' => false,
        'message' => 'Internal server error.',
    ]);
}