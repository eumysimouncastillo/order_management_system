<?php
require 'auth.php';
require_login();
require 'db.php';
// FPDF required
require_once __DIR__ . '/lib/fpdf.php';
define('FPDF_FONTPATH', 'font/'); 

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
$totalSum = 0; foreach($orders as $o) $totalSum += $o['total_amount'];

// Generate PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Order Management - Transactions',0,1,'C');
$pdf->Ln(4);
$pdf->SetFont('Arial','',10);
if ($start || $end){
    $pdf->Cell(0,6,'Filter: ' . ($start?:'Any') . ' to ' . ($end?:'Any'),0,1);
    $pdf->Ln(2);
}

$pdf->SetFont('Arial','B',10);
$pdf->Cell(50,8,'Order No',1);
$pdf->Cell(50,8,'Cashier',1);
$pdf->Cell(50,8,'Date',1);
$pdf->Cell(40,8,'Total',1,1);

$pdf->SetFont('Arial','',10);
foreach($orders as $o){
    $pdf->Cell(50,8,$o['order_number'],1);
    $pdf->Cell(50,8,$o['cashier'],1);
    $pdf->Cell(50,8,$o['date_added'],1);
    $pdf->Cell(40,8,number_format($o['total_amount'],2).' PHP',1,1);
}

$pdf->SetFont('Arial','B',10);
$pdf->Cell(150,8,'Total',1);
$pdf->Cell(40,8,number_format($totalSum,2).' PHP',1,1);

$pdf->Output();
exit;
?>