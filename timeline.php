<?php
require_once 'config.php';
require_once 'helpers.php';
require_login();

$stmt = $pdo->query("
  SELECT v.*, u.username, u.name, u.avatar_path,
    (SELECT COUNT(*) FROM likes l WHERE l.video_id = v.id) AS like_count,
    EXISTS(SELECT 1 FROM likes l2 WHERE l2.video_id = v.id AND l2.user_id = ".(int)current_user_id().") AS liked
  FROM videos v
  JOIN users u ON u.id = v.user_id
  ORDER BY v.created_at DESC
  LIMIT 50
");
$videos = $stmt->fetchAll();
?>
<?php include 'header.php'; ?>

<style>
.feed-container {
  height: 100vh;
  overflow-y: scroll;
  scroll-snap-type: y mandatory;
}
.feed-item {
  height: 100vh;
  scroll-snap-align: start;
  position: relative;
  background: black;
}
.feed-item video {
  height: 100%;
  width: auto;
  max-width: 100%;
  margin: auto;
  display: block;
  object-fit: contain;
}
.overlay {
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  display: flex; flex-direction: column;
  justify-content: space-between;
  padding: 1rem;
  pointer-events: none;
}
.overlay-top {
  display: flex;
  align-items: center;
  gap: 10px;
}
.overlay-top img { width:50px; height:50px; border-radius:50%; object-fit:cover; }
.overlay-right {
  position: absolute;
  right: 10px; bottom: 20%;
  display: flex; flex-direction: column; gap: 20px;
  pointer-events: auto;
}
.overlay-right button { border-radius:50%; width:50px; height:50px; }
.comments-panel {
  position: absolute;
  bottom: 0; left: 0;
  width: 100%; max-height: 50%;
  background: rgba(0,0,0,0.9);
  overflow-y: auto;
  display: none;
}
.comments-panel img{
  width: 7%;
}
</style>

<div class="feed-container">
<?php foreach ($videos as $v): ?>
  <div class="feed-item">
    <video playsinline preload="metadata" muted>
      <source src="<?= h($v['file_path']) ?>">
    </video>
    <div class="overlay text-light">
      <div class="overlay-top">
        <img src="<?= h($v['avatar_path'] ?: 'assets/default-avatar.png') ?>">
        <div>
          <a href="creator.php?u=<?=h($v['username'])?>" class="text-white fw-bold">@<?=h($v['username'])?></a>
          <div><?=h($v['caption'])?></div>
        </div>
      </div>
      <div class="overlay-right">
        <button class="btn btn-<?= $v['liked']?'danger':'light' ?> like-btn" data-video-id="<?=$v['id']?>">
          ♥<br><span class="like-count"><?=$v['like_count']?></span>
        </button>
        <button class="btn btn-light comment-btn" data-video-id="<?=$v['id']?>">💬</button>
      </div>
    </div>
    <div class="comments-panel p-3" id="comments-<?=$v['id']?>">
      <div class="comments-box" data-video-id="<?=$v['id']?>">Loading comments…</div>
      <form class="comment-form mt-2 d-flex gap-2" data-video-id="<?=$v['id']?>">
        <input type="text" name="body" class="form-control" placeholder="Add comment..." required>
        <button class="btn btn-primary">Send</button>
      </form>
    </div>
  </div>
<?php endforeach; ?>
</div>

<script>
$(function(){
  // Autoplay only the video in viewport
  const videos = document.querySelectorAll('.feed-item video');

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.play().catch(()=>{}); // play visible video
      } else {
        entry.target.pause(); // pause videos out of view
      }
    });
  }, {
    threshold: 0.7 // at least 70% visible
  });

  videos.forEach(v => {
    v.muted = true;        // ensure autoplay works
    v.playsInline = true;  // required on iOS Safari
    observer.observe(v);
  });

  // Like
  $('.like-btn').on('click', function(){
    const btn=$(this),vid=btn.data('video-id');
    $.post('like.php',{video_id:vid},function(res){
      const d=JSON.parse(res);
      btn.toggleClass('btn-danger',d.liked).toggleClass('btn-light',!d.liked);
      btn.find('.like-count').text(d.count);
    });
  });

  // Comments
  $('.comment-btn').on('click',function(){
    const vid=$(this).data('video-id');
    const panel=$('#comments-'+vid);
    panel.toggle();
    if (!panel.data('loaded')){
      $.get('fetch_comments.php',{video_id:vid},function(html){
        panel.find('.comments-box').html(html);
        panel.data('loaded',true);
      });
    }
  });

  $('.comment-form').on('submit',function(e){
    e.preventDefault();
    const form=$(this),vid=form.data('video-id');
    const input=form.find('input[name="body"]');
    $.post('comment.php',{video_id:vid,body:input.val()},function(html){
      form.closest('.comments-panel').find('.comments-box').prepend(html);
      input.val('');
    });
  });
});
</script>


<?php include 'footer.php'; ?>
