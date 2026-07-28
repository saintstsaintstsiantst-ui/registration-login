<?php
declare(strict_types=1);

header('Content-Type: application/json');
require_once __DIR__ . '/config.php';

startSecureSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$identifier = trim((string)($_POST['identifier'] ?? '')); // username or email
$password   = (string)($_POST['password'] ?? '');

if ($identifier === '' || $password === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please enter your username/email and password.']);
    exit;
}

$pdo  = getDBConnection();
$stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE username = ? OR email = ? LIMIT 1');
$stmt->execute([$identifier, $identifier]);
$user = $stmt->fetch();

// Same error whether the account doesn't exist or the password is
// wrong — this stops the login form from being used to find out
// which emails/usernames are registered.
if (!$user || !password_verify($password, $user['password_hash'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Invalid username/email or password.']);
    exit;
}

// Regenerate the session ID on privilege change to prevent session fixation.
session_regenerate_id(true);
$_SESSION['user_id']  = $user['id'];
$_SESSION['username'] = $user['username'];

echo json_encode([
    'success'  => true,
    'message'  => 'Login successful.',
    'redirect' => 'dashboard.php',
]);
