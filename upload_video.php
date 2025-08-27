<?php
require_once 'config.php';
require_once 'helpers.php';
require_login();

if (!isset($_FILES['video']) || $_FILES['video']['error'] !== UPLOAD_ERR_OK) {
  die('Video upload failed.');
}
$f = $_FILES['video'];
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($f['tmp_name']);
if (!allowed_video_mime($mime)) {
  die('Unsupported video type.');
}

$caption = trim($_POST['caption'] ?? '');
$target = unique_filename('uploads/videos', $f['name']);
if (!move_uploaded_file($f['tmp_name'], $target)) {
  die('Failed to move uploaded file.');
}

$stmt = $pdo->prepare("INSERT INTO videos (user_id, file_path, caption) VALUES (:u, :p, :c)");
$stmt->execute([':u'=>current_user_id(), ':p'=>$target, ':c'=>$caption ?: null]);

header('Location: profile.php');
