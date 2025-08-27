<?php
require_once 'config.php';
require_once 'helpers.php';

if (is_logged_in()) { header('Location: timeline.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $usernameOrEmail = trim($_POST['username_email'] ?? '');
  $password = $_POST['password'] ?? '';

  $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :ue OR email = :ue LIMIT 1");
  $stmt->execute([':ue' => $usernameOrEmail]);
  $user = $stmt->fetch();

  if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['user_id'] = (int)$user['id'];
    header('Location: timeline.php');
    exit;
  } else {
    $error = 'Invalid credentials.';
  }
}
?>
<?php include 'header.php'; ?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card card-dark p-4">
      <h3 class="mb-3">Login</h3>
      <?php if ($error): ?><div class="alert alert-danger"><?=h($error)?></div><?php endif; ?>
      <form method="post" autocomplete="on">
        <div class="mb-3">
          <label class="form-label">Username or Email</label>
          <input type="text" name="username_email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">Log in</button>
      </form>
      <p class="mt-3 mb-0">No account? <a href="signup.php">Sign up</a></p>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
