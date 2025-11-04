<?php
require 'auth.php';
require_login();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
$raw = $_POST['payload'] ?? '';
$data = json_decode($raw, true);
if (!$data || empty($data['items'])){
    echo json_encode(['success'=>false, 'error'=>'Invalid payload']); exit;
}
$items = $data['items'];
$payment = floatval($data['payment']);
$total = 0.0;
foreach($items as $it){
    $total += $it['price'] * $it['qty'];
}
try{
    $pdo->beginTransaction();
    $order_number = 'ORD'.time().rand(100,999);
    $stmt = $pdo->prepare('INSERT INTO orders (order_number, cashier_id, total_amount, payment_amount) VALUES (?, ?, ?, ?)');
    $stmt->execute([$order_number, $_SESSION['user_id'], $total, $payment]);
    $order_id = $pdo->lastInsertId();
    $ins = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?)');
    foreach($items as $it){
        $ins->execute([$order_id, $it['id'], $it['qty'], $it['price'], $it['price']*$it['qty']]);
    }
    $pdo->commit();
    echo json_encode(['success'=>true, 'order_id'=>$order_id]);
} catch(Exception $e){
    $pdo->rollBack();
    echo json_encode(['success'=>false, 'error'=>$e->getMessage()]);
}
?>