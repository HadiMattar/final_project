<?php
header('Content-Type: application/json');
require_once '../connection.php';

// Only allow PUT method
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['id'], $input['content'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Comment ID and new content are required']);
    exit;
}

$commentId = (int)$input['id'];
$newContent = trim($input['content']);

try {
    $stmt = $pdo->prepare("UPDATE comments SET content = ? WHERE id = ?");
    $stmt->execute([$newContent, $commentId]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Comment not found or content unchanged']);
        exit;
    }

    echo json_encode(['message' => 'Comment updated successfully']);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
