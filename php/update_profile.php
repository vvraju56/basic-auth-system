<?php
declare(strict_types=1);

header('Content-Type: application/json');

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

function is_valid_date(string $date): bool {
    $dt = DateTime::createFromFormat('Y-m-d', $date);
    return $dt && $dt->format('Y-m-d') === $date;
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
$age = trim((string)($data['age'] ?? ''));
$dob = trim((string)($data['dob'] ?? ''));
$contact = trim((string)($data['contact'] ?? ''));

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

if ($age !== '' && (!ctype_digit($age) || (int)$age < 1 || (int)$age > 120)) {
    send_json(422, [
        'success' => false,
        'message' => 'Age must be between 1 and 120.',
    ]);
}

if ($dob !== '' && !is_valid_date($dob)) {
    send_json(422, [
        'success' => false,
        'message' => 'DOB must be in YYYY-MM-DD format.',
    ]);
}

if ($contact !== '' && !preg_match('/^\d{10,15}$/', $contact)) {
    send_json(422, [
        'success' => false,
        'message' => 'Contact number must be 10 to 15 digits.',
    ]);
}

try {
    if (!$redisConn->verifySession($email, $token)) {
        send_json(401, [
            'success' => false,
            'message' => 'Invalid session',
        ]);
    }

    $updated = $mongoDb->upsertProfile($email, $age, $dob, $contact);
    if (!$updated) {
        send_json(500, [
            'success' => false,
            'message' => 'Failed to update profile.',
        ]);
    }

    send_json(200, [
        'success' => true,
        'message' => 'Profile updated successfully.',
    ]);
} catch (Throwable $e) {
    send_json(500, [
        'success' => false,
        'message' => 'Internal server error.',
    ]);
}