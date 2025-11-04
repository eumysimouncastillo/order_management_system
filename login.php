<?php
session_start();
require 'db.php';
if (isset($_POST['username'])) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$_POST['username']]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'], $user['password']) && $user['status']=='active') {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid credentials or account suspended.';
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset='utf-8'>
  <meta name='viewport' content='width=device-width,initial-scale=1'>
  <title>Login - Order Management</title>
  <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='bg-light'>
<div class='container py-5'>
  <div class='row justify-content-center'>
    <div class='col-md-5'>
      <div class='card shadow-sm'>
        <div class='card-body'>
          <h4 class='card-title mb-4'>Login</h4>
          <?php if(!empty($error)): ?><div class='alert alert-danger'><?=htmlspecialchars($error)?></div><?php endif; ?>
          <form method='post'>
            <div class='mb-3'>
              <label class='form-label'>Username</label>
              <input class='form-control' name='username' required>
            </div>
            <div class='mb-3'>
              <label class='form-label'>Password</label>
              <input type='password' class='form-control' name='password' required>
            </div>
            <div class='d-grid'>
              <button class='btn btn-primary'>Login</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
