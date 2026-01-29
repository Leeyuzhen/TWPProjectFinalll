<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_SESSION['username']) && $_SESSION['usertype'] === 'admin') {
    header('Location: dashboard.php'); exit;
}
require_once __DIR__ . '/../config.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = mysqli_real_escape_string($conn, trim($_POST['username'] ?? ''));
    $p = $_POST['password'] ?? '';
    if ($u && $p) {
        $res = mysqli_query($conn, "SELECT id, username, password, usertype FROM login WHERE username='$u' AND usertype='admin' LIMIT 1");
        $row = $res ? mysqli_fetch_assoc($res) : null;
        if ($row && password_verify($p, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['usertype'] = 'admin';
            header('Location: dashboard.php'); exit;
        }
    }
    $err = 'Invalid admin credentials.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | ChapterTwo</title>
    <link rel="stylesheet" href="../assets/css/admin-login.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        body { background-image: url("../assets/images/home/longg.png") !important; background-size: cover; background-attachment: fixed; }
        .back { position: absolute; top: 20px; left: 20px; color: #fff; text-decoration: none; z-index: 10; }
        .err { color: #ff6b6b; text-align: center; margin-bottom: 12px; }
    </style>
</head>
<body>
<div class="wrapper">
    <a href="../index.php" class="back"><i class='bx bx-arrow-back'></i> Site Home</a>
    <form method="POST" action="">
        <div class="input-box">
            <div class="header"><h1>Admin Login</h1></div>
            <?php if ($err): ?><div class="err"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>
            <div class="input-box">
                <input type="text" name="username" placeholder="Admin username" required>
                <i class='bx bx-user'></i>
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="Password" required>
                <i class='bx bx-lock-alt'></i>
            </div>
            <button type="submit" class="btn">Login</button>
            <p style="text-align:center;margin-top:16px;"><a href="../login.php" style="color:rgba(255,255,255,0.9);">Customer Login</a></p>
        </div>
    </form>
</div>
</body>
</html>
