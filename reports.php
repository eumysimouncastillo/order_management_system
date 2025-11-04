<?php
require 'auth.php';
require_login();
require 'db.php';

$start = $_GET['date_start'] ?? null;
$end = $_GET['date_end'] ?? null;

$params = [];
$where = '';
if ($start){
    $where .= ' AND date_added >= ?'; $params[] = $start . ' 00:00:00';
}
if ($end){
    $where .= ' AND date_added <= ?'; $params[] = $end . ' 23:59:59';
}

$stmt = $pdo->prepare('SELECT o.*, u.username as cashier FROM orders o LEFT JOIN users u ON o.cashier_id = u.id WHERE 1=1 ' . $where . ' ORDER BY o.date_added DESC');
$stmt->execute($params);
$orders = $stmt->fetchAll();

// calculate total sum for displayed orders
$totalSum = 0;
foreach($orders as $o) $totalSum += $o['total_amount'];

include 'header.php';
?>
<div class='card mb-3'>
  <div class='card-body'>
    <h4>Reports</h4>
    <form class='row g-2 mb-3' method='get'>
      <div class='col-auto'><input type='date' name='date_start' class='form-control' value='<?=htmlspecialchars($start)?>'></div>
      <div class='col-auto'><input type='date' name='date_end' class='form-control' value='<?=htmlspecialchars($end)?>'></div>
      <div class='col-auto'><button class='btn btn-primary'>Filter</button></div>
      <div class='col-auto'><a class='btn btn-secondary' href='report_pdf.php?<?=http_build_query($_GET)?>' target='_blank'>Export PDF</a></div>
    </form>

    <div class='table-responsive'>
      <table class='table table-bordered'>
        <thead><tr><th>Order No</th><th>Cashier</th><th>Date</th><th>Total</th></tr></thead>
        <tbody>
          <?php foreach($orders as $o): ?>
            <tr>
              <td><?=htmlspecialchars($o['order_number'])?></td>
              <td><?=htmlspecialchars($o['cashier'])?></td>
              <td><?=htmlspecialchars($o['date_added'])?></td>
              <td><?=number_format($o['total_amount'],2)?> PHP</td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr><th colspan='3'>Total</th><th><?=number_format($totalSum,2)?> PHP</th></tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>