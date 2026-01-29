<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config.php';

$total_orders = 0;
$pending = 0;
$recent = [];
$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM orders");
if ($r) { $row = mysqli_fetch_assoc($r); $total_orders = (int)$row['c']; }
$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM orders WHERE status='Pending'");
if ($r) { $pending = (int)mysqli_fetch_assoc($r)['c']; }
$r = mysqli_query($conn, "SELECT o.id, o.full_name, o.email, o.status, o.created_at FROM orders o ORDER BY o.created_at DESC LIMIT 8");
if ($r) { while ($row = mysqli_fetch_assoc($r)) $recent[] = $row; }

$completion = $total_orders > 0 ? round((($total_orders - $pending) / $total_orders) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | ChapterTwo</title>
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&family=Bonheur+Royale&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<?php include __DIR__ . '/../includes/header_admin.php'; ?>

<header class="admin-header">
    <h1>Dashboard Overview</h1>
    <div class="admin-profile">
        <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <i class='bx bx-user' style="font-size:24px;"></i>
    </div>
</header>

<section class="stats-grid">
    <div class="stat-card">
        <i class="fas fa-heart"></i>
        <div class="stat-info"><h3><?php echo $total_orders; ?></h3><p>Total Bookings</p></div>
    </div>
    <div class="stat-card">
        <i class="fas fa-envelope"></i>
        <div class="stat-info"><h3><?php echo $pending; ?></h3><p>Pending</p></div>
    </div>
    <div class="stat-card">
        <i class="fas fa-star"></i>
        <div class="stat-info"><h3><?php echo $completion; ?>%</h3><p>Completion Rate</p></div>
    </div>
</section>

<section class="visual-overview-box" style="margin-bottom:30px;">
    <h3 style="color:var(--text-dark);">Performance</h3>
    <p style="font-size:0.9rem;color:#888;">Booking completion</p>
    <div class="progress-bar-container">
        <div class="progress-fill" style="width:<?php echo $completion; ?>%;"></div>
    </div>
    <div style="display:flex;justify-content:space-between;font-size:0.85rem;font-weight:600;">
        <span>Goal: <?php echo $completion; ?>%</span>
        <span>Total: <?php echo $total_orders; ?> orders</span>
    </div>
</section>

<section class="table-container">
    <div class="table-header"><h2>Recent Bookings</h2><a href="manage_bookings.php" class="btn-view">View All</a></div>
    <table>
        <thead><tr><th>Customer</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
        <tbody>
            <?php if (empty($recent)): ?>
            <tr><td colspan="4" style="text-align:center;">No bookings yet.</td></tr>
            <?php else: ?>
            <?php foreach ($recent as $o): ?>
            <tr>
                <td><?php echo htmlspecialchars($o['full_name']); ?></td>
                <td><span class="status-tag <?php echo $o['status']==='Completed'?'status-completed':'status-pending'; ?>"><?php echo htmlspecialchars($o['status']); ?></span></td>
                <td><?php echo date('Y-m-d', strtotime($o['created_at'])); ?></td>
                <td><a href="manage_bookings.php?view=<?php echo (int)$o['id']; ?>"><i class="fas fa-external-link-alt" style="color:var(--accent);"></i></a></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>

</main></div>
</body>
</html>
