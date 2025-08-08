<?php
header('Content-Type: application/json');
require_once '../connection.php';

try {
    $stmt = $pdo->query("
        SELECT p.id, p.title, p.content, p.user_id, COUNT(c.id) AS comment_count
        FROM posts p
        LEFT JOIN comments c ON p.id = c.post_id
        GROUP BY p.id
        ORDER BY p.id DESC
    ");
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($posts);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
