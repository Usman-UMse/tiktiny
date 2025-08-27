<?php
require_once 'config.php';
require_once 'helpers.php';

if (is_logged_in()) { header('Location: timeline.php'); exit; }

$error = ''; $ok = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = strtolower(trim($_POST['username'] ?? ''));
  $email    = trim($_POST['email'] ?? '');
  $name     = trim($_POST['name'] ?? '');
  $password = $_POST['password'] ?? '';

  if (!preg_match('/^[a-z0-9_]{3,32}$/', $username)) {
    $error = 'Username must be 3–32 chars, lowercase, digits or underscore.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Invalid email.';
  } elseif (strlen($password) < 6) {
    $error = 'Password must be at least 6 characters.';
  } else {
    try {
      $stmt = $pdo->prepare("INSERT INTO users (username, email, name, password_hash) VALUES (:u,:e,:n,:p)");
      $stmt->execute([
        ':u'=>$username, ':e'=>$email, ':n'=>$name,
        ':p'=>password_hash($password, PASSWORD_DEFAULT)
      ]);
      $ok = 'Account created! You can log in now.';
    } catch (PDOException $e) {
      if (str_contains($e->getMessage(), 'Duplicate')) {
        $error = 'Username or email already exists.';
      } else {
        $error = 'Error creating account.';
      }
    }
  }
}
?>
<?php include 'header.php'; ?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card card-dark p-4">
      <h3 class="mb-3">Sign up</h3>
      <?php if ($error): ?><div class="alert alert-danger"><?=h($error)?></div><?php endif; ?>
      <?php if ($ok): ?><div class="alert alert-success"><?=h($ok)?></div><?php endif; ?>
      <form method="post" autocomplete="on">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
          <small class="text-secondary">lowercase, digits, underscore</small>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">Create account</button>
      </form>
      <p class="mt-3 mb-0">Already have an account? <a href="login.php">Log in</a></p>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
