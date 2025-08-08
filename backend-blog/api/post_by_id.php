<?php
header('Content-Type: application/json');
require_once '../connection.php';

// Get JSON input from request body
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Post ID is required']);
    exit;
}

$postId = (int)$input['id'];

try {
    // Fetch the post
    $stmtPost = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
    $stmtPost->execute([$postId]);
    $post = $stmtPost->fetch(PDO::FETCH_ASSOC);

    if (!$post) {
        http_response_code(404);
        echo json_encode(['error' => 'Post not found']);
        exit;
    }

    // Fetch latest 15 comments for the post
    $stmtComments = $pdo->prepare("
        SELECT c.*, u.name AS user_name FROM comments c
        JOIN users u ON c.user_id = u.id
        WHERE c.post_id = ?
        ORDER BY c.id DESC
        LIMIT 15
    ");
    $stmtComments->execute([$postId]);
    $comments = $stmtComments->fetchAll(PDO::FETCH_ASSOC);

    $post['comments'] = $comments;

    echo json_encode($post);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
