<?php if (session_status() == PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html>
<head>
  <meta charset='utf-8'>
  <meta name='viewport' content='width=device-width,initial-scale=1'>
  <title>Order Management</title>
  <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
  <style>
    /* small tweaks to resemble screenshot layout */
    .product-card img{height:160px; object-fit:cover;}
    .menu-title{font-size:28px; font-weight:600;}
    .order-panel .card{min-height:150px;}
  </style>
</head>
<body class='bg-light'>
<nav class='navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-3'>
  <div class='container-fluid'>
    <a class='navbar-brand' href='dashboard.php'>Order Management</a>
    <div class='d-flex'>
      <?php if(!empty($_SESSION['user_id'])): ?>
        <span class='me-3'>Logged as: <strong><?=htmlspecialchars($_SESSION['role'])?></strong></span>
        <a href='logout.php' class='btn btn-outline-secondary btn-sm'>Logout</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class='container'>