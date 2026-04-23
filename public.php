<?php
require_once 'db.php';

$token = $_GET['token'] ?? '';

if (empty($token)) {
    die("Error: No token provided.");
}

$stmt = $db->prepare("SELECT * FROM public_links WHERE token = :token AND (expires_at > DATETIME('now') OR expires_at IS NULL)");
$stmt->execute([':token' => $token]);
$link = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$link) {
    die("Error: Link expired or invalid.");
}

$userId = $link['user_id'];
// Get username for path
$uStmt = $db->prepare("SELECT username FROM users WHERE id = :id");
$uStmt->execute([':id' => $userId]);
$user = $uStmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Error: User not found.");
}

$username = preg_replace('/[^a-zA-Z0-9_-]/', '', $user['username']);
$userBaseDir = realpath(dirname(__DIR__) . '/users/' . $username);
$filePath = $link['file_path'];

// Security check and path normalization
$rawPath = $userBaseDir . '/' . $filePath;
$fullPath = realpath($rawPath);

// Windows drive letter and slash normalization
$normalizedUserBase = strtolower(str_replace('\\', '/', $userBaseDir));
$normalizedFullPath = $fullPath ? strtolower(str_replace('\\', '/', $fullPath)) : '';

if ($fullPath === false || strpos($normalizedFullPath, $normalizedUserBase) !== 0 || !is_file($fullPath)) {
    die("Error: File access denied or file not found.");
}

$ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
$mime = 'application/octet-stream';
$mimes = [
    'png' => 'image/png',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'gif' => 'image/gif',
    'webp' => 'image/webp',
    'mp3' => 'audio/mpeg',
    'wav' => 'audio/wav',
    'pdf' => 'application/pdf',
    'txt' => 'text/plain',
    'html' => 'text/html'
];
if (isset($mimes[$ext])) $mime = $mimes[$ext];

header('Content-Type: ' . $mime);
header('Content-Disposition: inline; filename="' . basename($fullPath) . '"');
header('Content-Length: ' . filesize($fullPath));
readfile($fullPath);
exit;
