<?php
header('Content-Type: application/json');

if (!isset($_GET['user'])) {
    echo json_encode(['error' => 'missing user']);
    exit;
}

$user = $_GET['user'];

if (!file_exists("users.txt")) {
    echo json_encode(['error' => 'users.txt missing']);
    exit;
}

$lines = file("users.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($lines as $line) {
    // Format : pseudo:hash:avatar:created:count
    $parts = explode(":", $line);

    if (count($parts) >= 5 && $parts[0] === $user) {
        echo json_encode([
            'pseudo'   => $parts[0],
            'avatar'   => $parts[2],
            'created'  => $parts[3],
            'messages' => (int)$parts[4]
        ]);
        exit;
    }
}

echo json_encode(['error' => 'user not found']);
