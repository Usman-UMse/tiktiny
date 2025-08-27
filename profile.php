<?php
require_once 'config.php';
require_once 'helpers.php';
require_login();

// Fetch current user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => current_user_id()]);
$user = $stmt->fetch();

// Fetch user's videos
$vs = $pdo->prepare("SELECT * FROM videos WHERE user_id = :u ORDER BY created_at DESC");
$vs->execute([':u' => current_user_id()]);
$myVideos = $vs->fetchAll();
?>
<?php include 'header.php'; ?>

<div class="row justify-content-center">
  <div class="col-lg-6">

    <div class="card card-dark p-4 mb-4">
      <div class="d-flex align-items-center gap-3">
        <img class="avatar-lg" src="<?= h($user['avatar_path'] ?: 'assets/default-avatar.png') ?>" alt="" style="width: 20%;">
        <div>
          <h4 class="mb-1"><?= h($user['name']) ?> <span class="text-secondary">@<?= h($user['username']) ?></span></h4>
          <div class="text-secondary small"><?= h($user['email']) ?></div>
        </div>
      </div>
      <hr>
      <form action="upload_avatar.php" method="post" enctype="multipart/form-data" class="d-flex gap-2 align-items-center">
        <label class="form-label mb-0">Update profile picture</label>
        <input type="file" name="avatar" accept="image/*" class="form-control" required>
        <button class="btn btn-primary">Update</button>
      </form>
    </div>

    <div class="card card-dark p-4 mb-4">
      <h5 class="mb-3">Upload a video</h5>
      <form action="upload_video.php" method="post" enctype="multipart/form-data">
        <div class="mb-2">
          <label class="form-label">Video file</label>
          <input type="file" name="video" accept="video/*" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Caption (optional)</label>
          <input type="text" name="caption" maxlength="255" class="form-control" placeholder="Say something…">
        </div>
        <button class="btn btn-success">Upload</button>
      </form>
    </div>

    <h5 class="mb-3">Your videos</h5>
    <?php foreach ($myVideos as $v): ?>
      <div class="card card-dark mb-4">
        <div class="card-body">
          <div class="video-wrapper mb-2">
            <video controls preload="metadata" playsinline muted style="width: 100%;">
              <source src="<?= h($v['file_path']) ?>">
            </video>
          </div>
          <?php if ($v['caption']): ?><p><?= h($v['caption']) ?></p><?php endif; ?>
          <div class="text-secondary small"><?= h(date('M j, Y H:i', strtotime($v['created_at']))) ?></div>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (empty($myVideos)): ?>
      <div class="text-secondary">You haven't uploaded any videos yet.</div>
    <?php endif; ?>

  </div>
</div>

<?php include 'footer.php'; ?>
