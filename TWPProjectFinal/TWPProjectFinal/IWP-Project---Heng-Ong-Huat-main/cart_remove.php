<?php
session_start();
require_once __DIR__ . '/includes/paths.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['cart'])) { header('Location: ' . base_url('cart.php')); exit; }
$idx = (int)($_POST['idx'] ?? -1);
if ($idx >= 0 && $idx < count($_SESSION['cart'])) {
    array_splice($_SESSION['cart'], $idx, 1);
}
header('Location: ' . base_url('cart.php')); exit;
