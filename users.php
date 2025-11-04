<?php
require 'auth.php';
require_login();
require 'db.php';
// Only superadmin can access user management
if ($_SESSION['role']!=='superadmin') die('Access denied');

$msg=''; $err='';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['create'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $fullname = $_POST['full_name'];
    $role = 'admin';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (username,password,full_name,role,status) VALUES (?,?,?,?,?)');
    try{
        $stmt->execute([$username,$hash,$fullname,$role,'active']);
        $msg='Admin created';
    }catch(Exception $e){ $err='Error: '.$e->getMessage(); }
}
if (isset($_GET['suspend'])){
    $id = intval($_GET['suspend']);
    $pdo->prepare('UPDATE users SET status = ? WHERE id = ?')->execute(['suspended',$id]);
    header('Location: users.php'); exit;
}
if (isset($_GET['activate'])){
    $id = intval($_GET['activate']);
    $pdo->prepare('UPDATE users SET status = ? WHERE id = ?')->execute(['active',$id]);
    header('Location: users.php'); exit;
}

$users = $pdo->query('SELECT * FROM users ORDER BY id DESC')->fetchAll();
include 'header.php';
?>
<div class='row'>
  <div class='col-md-5'>
    <div class='card mb-3'>
      <div class='card-body'>
        <h5>Create Admin (superadmin only)</h5>
        <?php if($msg): ?><div class='alert alert-success'><?=htmlspecialchars($msg)?></div><?php endif; ?>
        <?php if($err): ?><div class='alert alert-danger'><?=htmlspecialchars($err)?></div><?php endif; ?>
        <form method='post'>
          <input type='hidden' name='create' value='1'>
          <div class='mb-2'><label class='form-label'>Username</label><input name='username' class='form-control' required></div>
          <div class='mb-2'><label class='form-label'>Password</label><input type='password' name='password' class='form-control' required></div>
          <div class='mb-2'><label class='form-label'>Full name</label><input name='full_name' class='form-control'></div>
          <div><button class='btn btn-primary'>Create Admin</button></div>
        </form>
      </div>
    </div>
  </div>
  <div class='col-md-7'>
    <div class='card mb-3'>
      <div class='card-body'>
        <h5>Existing Users</h5>
        <table class='table'>
          <thead><tr><th>Username</th><th>Role</th><th>Status</th><th>Action</th></tr></thead>
          <tbody>
            <?php foreach($users as $u): ?>
              <tr>
                <td><?=htmlspecialchars($u['username'])?></td>
                <td><?=htmlspecialchars($u['role'])?></td>
                <td><?=htmlspecialchars($u['status'])?></td>
                <td>
                  <?php if($u['role']=='admin'): ?>
                    <?php if($u['status']=='active'): ?>
                      <a href='users.php?suspend=<?=$u['id']?>' class='btn btn-sm btn-warning'>Suspend</a>
                    <?php else: ?>
                      <a href='users.php?activate=<?=$u['id']?>' class='btn btn-sm btn-success'>Activate</a>
                    <?php endif; ?>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>