<?php
// helpers.php

function h($str) {
  return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// Basic file extension whitelist
function allowed_avatar_mime($mime) {
  return in_array($mime, ['image/jpeg','image/png','image/gif','image/webp']);
}

function allowed_video_mime($mime) {
  return in_array($mime, [
    'video/mp4','video/webm','video/ogg',
    'video/quicktime' // .mov (may not play in all browsers)
  ]);
}

function unique_filename($dir, $originalName) {
  $ext = pathinfo($originalName, PATHINFO_EXTENSION);
  $base = bin2hex(random_bytes(8));
  return rtrim($dir,'/').'/'.$base.'.'.strtolower($ext ?: 'bin');
}
