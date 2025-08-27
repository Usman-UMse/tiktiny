</main>
<footer class="text-center text-secondary py-4">
  <small>© <?php echo date('Y'); ?> TikTiny</small>
</footer>
<script>
  // Pause other videos when one plays
  $(document).on('play', 'video', function() {
    $('video').not(this).each(function(){ this.pause(); });
  });
</script>
</body>
</html>
