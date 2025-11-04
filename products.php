<?php
require 'auth.php';
require_login();
require 'db.php';
$err = '';

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['name'])){
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $imagePath = null;
    if (!empty($_FILES['image']['name'])){
        $allowed = ['image/jpeg','image/png','image/jpg'];
        if ($_FILES['image']['size'] > 10*1024*1024){ $err = 'File too large'; }
        elseif(!in_array($_FILES['image']['type'],$allowed)) { $err='Invalid file type'; }
        else {
            $target = UPLOAD_DIR . time() . '_' . basename($_FILES['image']['name']);
            if (!move_uploaded_file($_FILES['image']['tmp_name'],$target)) $err='Upload failed'; else $imagePath = $target;
        }
    }
    if (!$err){
        $stmt = $pdo->prepare('INSERT INTO products (name, price, image, added_by) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $price, $imagePath, $_SESSION['user_id']]);
        header('Location: products.php?success=1'); 
        exit;
    }
}
// fetch
$products = $pdo->query('SELECT p.*, u.username as added_by_user FROM products p LEFT JOIN users u ON p.added_by = u.id ORDER BY p.id DESC')->fetchAll();
include 'header.php';
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<div class='row'>
  <div class='col-md-6'>
    <div class='card mb-3'>
      <div class='card-body'>
        <h5>Add product</h5>
        <?php if($err): ?><div class='alert alert-danger'><?=htmlspecialchars($err)?></div><?php endif; ?>
        <form method='post' enctype='multipart/form-data'>
          <div class='mb-3'>
            <label class='form-label'>Name</label>
            <input name='name' class='form-control' required>
          </div>
          <div class='mb-3'>
            <label class='form-label'>Price</label>
            <input name='price' type='number' step='0.01' class='form-control' required>
          </div>
          <div class='mb-3'>
            <label class='form-label'>Image (jpg/png) - max 10MB</label>
            <input name='image' type='file' class='form-control'>
          </div>
          <div><button class='btn btn-primary'>Add product</button></div>
        </form>
      </div>
    </div>
  </div>
  <div class='col-md-6'>
    <div class='card mb-3'>
      <div class='card-body'>
        <h5>Products list</h5>
        <?php foreach($products as $p): ?>
          <div class='d-flex align-items-center mb-2'>
            <?php if($p['image'] && file_exists($p['image'])): ?>
              <img src='<?=htmlspecialchars($p['image'])?>' style='width:60px;height:40px;object-fit:cover;margin-right:10px;'>
            <?php else: ?>
              <div style='width:60px;height:40px;background:#eee;margin-right:10px;display:flex;align-items:center;justify-content:center;'>No</div>
            <?php endif; ?>
            <div style='flex:1;'>
              <strong><?=htmlspecialchars($p['name'])?></strong><br>
              <small><?=number_format($p['price'],2)?> PHP</small><br>
              <small class='text-muted'>
                Added by: <?=htmlspecialchars($p['added_by_user'] ?? 'Unknown')?> 
                on <?=date('M d, Y h:i A', strtotime($p['date_added']))?>
              </small>
            </div>

          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<?php if (isset($_GET['success'])): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'Product Added!',
  text: 'The product has been successfully added.',
  confirmButtonColor: '#3085d6',
  confirmButtonText: 'OK'
}).then(() => {
  // Clean the URL so ?success=1 disappears
  window.history.replaceState(null, '', 'products.php');
});
</script>
<?php endif; ?>

<?php if (!empty($err)): ?>
<script>
Swal.fire({
  icon: 'error',
  title: 'Upload Failed',
  text: <?= json_encode($err) ?>,
  confirmButtonColor: '#d33',
  confirmButtonText: 'Try Again'
});
</script>
<?php endif; ?>
<?php include 'footer.php'; ?>
