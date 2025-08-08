<?php
header('Content-Type: application/json');
require_once '../connection.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['user_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'User ID is required']);
    exit;
}

$userId = (int)$input['user_id'];

try {
    $stmt = $pdo->prepare("
        SELECT * FROM posts
        WHERE user_id = ?
        ORDER BY id DESC
        LIMIT 10
    ");
    $stmt->execute([$userId]);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($posts);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
