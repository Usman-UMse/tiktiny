<?php
require_once 'config.php';
require_once 'helpers.php';
require_login();

$vid = (int)($_POST['video_id'] ?? 0);
$body = trim($_POST['body'] ?? '');
if ($vid <= 0 || $body === '') { http_response_code(400); echo 'Invalid'; exit; }
if (strlen($body) > 300) { $body = substr($body,0,300); }

$stmt = $pdo->prepare("INSERT INTO comments (user_id, video_id, body) VALUES (:u,:v,:b)");
$stmt->execute([':u'=>current_user_id(), ':v'=>$vid, ':b'=>$body]);

// Return one rendered comment HTML snippet (top of list)
$u = $pdo->prepare("SELECT username, name, avatar_path FROM users WHERE id = :id");
$u->execute([':id'=>current_user_id()]);
$user = $u->fetch();
?>
<div class="d-flex gap-2 mb-2">
  <img src="<?= h($user['avatar_path'] ?: 'assets/default-avatar.png') ?>" class="avatar-sm mt-1" alt="">
  <div>
    <div><strong><?= h($user['name']) ?></strong> <span class="text-secondary">@<?= h($user['username']) ?></span></div>
    <div><?= nl2br(h($body)) ?></div>
    <div class="text-secondary small">just now</div>
  </div>
</div>
