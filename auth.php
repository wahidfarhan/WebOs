<?php
session_start();
require_once 'db.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'error' => 'Username and password are required']);
        exit;
    }

    // Rate Limiting (Max 5 attempts per minute)
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = 0;
        $_SESSION['first_attempt'] = time();
    }
    
    if (time() - $_SESSION['first_attempt'] > 60) {
        $_SESSION['login_attempts'] = 0;
        $_SESSION['first_attempt'] = time();
    }
    
    if ($_SESSION['login_attempts'] >= 5) {
        echo json_encode(['success' => false, 'error' => 'Too many attempts. Please wait 1 minute.']);
        exit;
    }
    
    $_SESSION['login_attempts']++;

    if ($action === 'register') {
        // Check if user exists
        $stmt = $db->prepare('SELECT id FROM users WHERE username = :username');
        $stmt->execute([':username' => $username]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'error' => 'Username already exists']);
            exit;
        }

        // Hash and insert
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare('INSERT INTO users (username, password) VALUES (:username, :password)');
        if ($stmt->execute([':username' => $username, ':password' => $hashed])) {
            $userId = $db->lastInsertId();
            
            // Create user directory structure
            $userDir = dirname(__DIR__) . '/users/' . preg_replace('/[^a-zA-Z0-9_-]/', '', $username);
            if (!is_dir($userDir)) {
                mkdir($userDir, 0777, true);
                
                // Create subdirectories
                mkdir($userDir . '/Desktop', 0777, true);
                mkdir($userDir . '/Documents', 0777, true);
                mkdir($userDir . '/Images', 0777, true);
                
                // Create a welcome file on Desktop
                file_put_contents($userDir . '/Desktop/Welcome.txt', "Welcome to your personal WebOS, " . htmlspecialchars($username) . "!\n\nYou can use Notepad to edit this file, or create new ones.");
            }

            // Log them in immediately
            $_SESSION['user_id'] = $userId;
            $_SESSION['username'] = $username;
            echo json_encode(['success' => true, 'username' => $username]);
        } else {
             echo json_encode(['success' => false, 'error' => 'Registration failed']);
        }
        exit;
    }

    if ($action === 'login') {
        $stmt = $db->prepare('SELECT id, username, password FROM users WHERE username = :username');
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['login_attempts'] = 0; // Reset on success
            echo json_encode(['success' => true, 'username' => $user['username']]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Invalid username or password']);
        }
        exit;
    }
}

if ($action === 'check') {
    if (isset($_SESSION['user_id'])) {
        echo json_encode(['success' => true, 'username' => $_SESSION['username']]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit;
}

if ($action === 'logout') {
    session_destroy();
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid action']);
?>
