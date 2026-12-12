<?php
require_once 'config.php';
if (!empty($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = $pdo->prepare('SELECT id,name,password_hash FROM admins WHERE email = ?');
    $stmt->execute([trim($_POST['email'] ?? '')]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($_POST['password'] ?? '', $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        header('Location: index.php'); exit;
    }
    $error = 'Email or password is incorrect.';
}
$pageTitle = 'Admin Login';
require 'includes/header.php';
?>
<div class="login-wrap">
  <div class="card login-card">
    <div class="text-center mb-4"><div class="display-5">✚</div><h2 class="page-heading">CarePoint HMS</h2><p class="muted">Sign in to manage hospital operations</p></div>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required autocomplete="username"></div>
      <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required autocomplete="current-password"></div>
      <button class="btn btn-primary w-100">Login</button>
    </form>
    <p class="small-note mt-3 mb-0">Demo login: admin@carepoint.com / password</p>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
