<?php
session_start();
require_once __DIR__ . '/includes/paths.php';
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$items = $_SESSION['cart'];
$notice = $_SESSION['cart_notice'] ?? null;
unset($_SESSION['cart_notice']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart | ChapterTwo</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/main-page.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/cart.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
<?php include 'includes/header_user.php'; ?>

<div class="cart-page">
    <div class="cart-main">
        <?php if ($notice): ?>
            <div style="background:#fff8e1;border:1px solid #ffe0b2;color:#6b4d2c;padding:12px 14px;border-radius:12px;margin-bottom:18px;">
                <?php echo htmlspecialchars($notice); ?>
            </div>
        <?php endif; ?>
        <h1 style="color:#423529; margin-bottom:8px;">Shopping Cart</h1>
        <p style="color:#888; margin-bottom:24px;"><?php echo count($items); ?> item(s)</p>

        <?php if (empty($items)): ?>
            <div class="empty">
                <p>Your cart is empty.</p>
                <a href="<?php echo base_url('catalogue.php'); ?>">Browse packages</a>
            </div>
        <?php else: ?>
        <div class="cart-item-box">
            <?php foreach ($items as $i => $it): 
                $pid = $it['id']; $tit = $it['title']; $pr = (int)$it['price']; $q = (int)($it['qty']?:1);
            ?>
            <div class="cart-item">
                <div class="item-text">
                    <h4><?php echo htmlspecialchars($tit); ?></h4>
                    <p>RM <?php echo number_format($pr); ?> each</p>
                    <div class="qty">
                        <form action="<?php echo base_url('cart_update.php'); ?>" method="POST" class="qty-form">
                            <input type="hidden" name="idx" value="<?php echo $i; ?>">
                            <input type="hidden" name="delta" value="-1">
                            <button type="submit">−</button>
                        </form>
                        <span><?php echo $q; ?></span>
                        <form action="<?php echo base_url('cart_update.php'); ?>" method="POST" class="qty-form">
                            <input type="hidden" name="idx" value="<?php echo $i; ?>">
                            <input type="hidden" name="delta" value="1">
                            <button type="submit">+</button>
                        </form>
                        <form action="<?php echo base_url('cart_remove.php'); ?>" method="POST" class="qty-form qty-remove">
                            <input type="hidden" name="idx" value="<?php echo $i; ?>">
                            <button type="submit">Remove</button>
                        </form>
                    </div>
                </div>
                <div class="price">RM <?php echo number_format($pr * $q); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <?php 
    $sub = 0; foreach ($items as $it) { $sub += (int)($it['price']??0) * (int)($it['qty']??1); }
    ?>
    <div class="cart-summary">
        <div class="summary-box">
            <h3>Summary</h3>
            <?php foreach ($items as $it): ?>
            <div class="item">
                <span><?php echo htmlspecialchars($it['title']??''); ?> × <?php echo (int)($it['qty']??1); ?></span>
                <span>RM <?php echo number_format((int)($it['price']??0) * (int)($it['qty']??1)); ?></span>
            </div>
            <?php endforeach; ?>
            <hr style="margin:16px 0; border:none; border-top:1px solid #eee;">
            <div class="item total">
                <span>Total</span>
                <span>RM <?php echo number_format($sub); ?></span>
            </div>
            <?php if ($sub > 0): ?><a href="<?php echo base_url('checkout.php'); ?>" class="pay-btn">Proceed to Checkout</a><?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
