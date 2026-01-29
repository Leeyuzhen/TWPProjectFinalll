<?php
session_start();
require_once __DIR__ . '/includes/paths.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['cart'])) { header('Location: ' . base_url('cart.php')); exit; }
$idx = (int)($_POST['idx'] ?? -1);
$delta = (int)($_POST['delta'] ?? 0);
if ($idx >= 0 && $idx < count($_SESSION['cart'])) {
    $id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($_SESSION['cart'][$idx]['id'] ?? ''));
    $maxPerUser = 10;

    require_once __DIR__ . '/includes/db.php';
    $pkg = $id ? get_package_by_id($id) : null;
    $stock = (int)($pkg['stock'] ?? 0);

    if (!$pkg || $stock <= 0) {
        unset($_SESSION['cart'][$idx]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
        $_SESSION['cart_notice'] = 'A package in your cart is no longer available and was removed.';
    } else {
        $currentQty = (int)($_SESSION['cart'][$idx]['qty'] ?? 1);
        $newQty = $currentQty + $delta;
        if ($newQty < 1) $newQty = 1;
        $allowedMax = min($maxPerUser, $stock);
        if ($newQty > $allowedMax) {
            $newQty = $allowedMax;
            $_SESSION['cart_notice'] = "Only {$allowedMax} left for this package (max {$maxPerUser} per user). Quantity was capped.";
        }
        $_SESSION['cart'][$idx]['qty'] = $newQty;
    }
}
header('Location: ' . base_url('cart.php')); exit;
