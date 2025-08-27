<?php
require_once 'config.php';
require_once 'helpers.php';
require_login();

$username = trim($_GET['u'] ?? '');
if (!$username) { header('Location: timeline.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u");
$stmt->execute([':u' => $username]);
$creator = $stmt->fetch();
if (!$creator) { include 'header.php'; echo '<div class="alert alert-warning">User not found.</div>'; include 'footer.php'; exit; }

// Fetch their videos
$vs = $pdo->prepare("SELECT * FROM videos WHERE user_id = :u ORDER BY created_at DESC");
$vs->execute([':u' => $creator['id']]);
$videos = $vs->fetchAll();
?>
<?php include 'header.php'; ?>

<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="card card-dark p-4 mb-4">
      <div class="d-flex align-items-center gap-3">
        <img class="avatar-lg" src="<?= h($creator['avatar_path'] ?: 'assets/default-avatar.png') ?>" alt="">
        <div>
          <h4 class="mb-1"><?= h($creator['name']) ?> <span class="text-secondary">@<?= h($creator['username']) ?></span></h4>
          <div class="text-secondary small">Joined <?= h(date('M Y', strtotime($creator['created_at']))) ?></div>
        </div>
      </div>
    </div>

    <?php foreach ($videos as $v): ?>
      <div class="card card-dark mb-4">
        <div class="card-body">
          <div class="video-wrapper mb-2">
            <video controls preload="metadata" playsinline muted>
              <source src="<?= h($v['file_path']) ?>">
            </video>
          </div>
          <?php if ($v['caption']): ?><p><?= h($v['caption']) ?></p><?php endif; ?>
          <div class="text-secondary small"><?= h(date('M j, Y H:i', strtotime($v['created_at']))) ?></div>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (empty($videos)): ?>
      <div class="text-secondary">No videos from this creator yet.</div>
    <?php endif; ?>
  </div>
</div>

<?php include 'footer.php'; ?>
