<?php
require_once 'config.php';
require_once 'helpers.php';
require_login();

if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
  die('Avatar upload failed.');
}

$f = $_FILES['avatar'];
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($f['tmp_name']);

if (!allowed_avatar_mime($mime)) {
  die('Unsupported image type.');
}

$target = unique_filename('uploads/avatars', $f['name']);
if (!move_uploaded_file($f['tmp_name'], $target)) {
  die('Failed to move uploaded file.');
}

// Save path
$stmt = $pdo->prepare("UPDATE users SET avatar_path = :p WHERE id = :id");
$stmt->execute([':p' => $target, ':id' => current_user_id()]);
header('Location: profile.php');