<?php
if (session_status() == PHP_SESSION_NONE) session_start();
require_once 'db.php';
function require_login(){
    if (empty($_SESSION['user_id'])){
        header('Location: login.php'); exit;
    }
}
function require_role($role){
    require_login();
    if ($_SESSION['role'] !== $role){
        die('Access denied');
    }
}
?>