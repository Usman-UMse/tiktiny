<?php
require_once 'config.php';
require_login();

$vid = (int)($_POST['video_id'] ?? 0);
if ($vid <= 0) { http_response_code(400); echo 'Invalid video'; exit; }

// Try to like; if unique constraint fails, then unlike
try {
  $stmt = $pdo->prepare("INSERT INTO likes (user_id, video_id) VALUES (:u,:v)");
  $stmt->execute([':u'=>current_user_id(), ':v'=>$vid]);
  $liked = true;
} catch (PDOException $e) {
  // Remove like
  $pdo->prepare("DELETE FROM likes WHERE user_id = :u AND video_id = :v")
      ->execute([':u'=>current_user_id(), ':v'=>$vid]);
  $liked = false;
}

// Count
$stmt = $pdo->prepare("SELECT COUNT(*) AS c FROM likes WHERE video_id = :v");
$stmt->execute([':v'=>$vid]);
$count = (int)$stmt->fetch()['c'];

echo json_encode(['liked'=>$liked,'count'=>$count]);
