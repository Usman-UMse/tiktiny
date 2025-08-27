<?php
require_once 'config.php';
require_once 'helpers.php';
require_login();

$vid = (int)($_GET['video_id'] ?? 0);
if ($vid <= 0) { http_response_code(400); echo 'Invalid video'; exit; }

$stmt = $pdo->prepare("
  SELECT c.*, u.username, u.name, u.avatar_path
  FROM comments c
  JOIN users u ON u.id = c.user_id
  WHERE c.video_id = :v
  ORDER BY c.created_at DESC
  LIMIT 50
");
$stmt->execute([':v'=>$vid]);
$comments = $stmt->fetchAll();

if (!$comments) {
  echo '<div class="text-secondary small">Be the first to comment!</div>';
  exit;
}

foreach ($comments as $c): ?>
  <div class="d-flex gap-2 mb-2">
    <img src="<?= h($c['avatar_path'] ?: 'assets/default-avatar.png') ?>" class="avatar-sm mt-1" alt="">
    <div>
      <div><strong><?= h($c['name']) ?></strong> <span class="text-secondary">@<?= h($c['username']) ?></span></div>
      <div><?= nl2br(h($c['body'])) ?></div>
      <div class="text-secondary small"><?= h(date('M j, Y H:i', strtotime($c['created_at']))) ?></div>
    </div>
  </div>
<?php endforeach; ?>
