<?php $base_path='../'; include '../includes/header.php'; include '../includes/db.php'; include '../includes/functions.php'; requireRole('client'); include '../includes/navbar.php';
$uid = $_SESSION['user_id'];
$projects = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM projects WHERE client_id='$uid'"))['total'];
$orders = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM orders WHERE client_id='$uid'"))['total'];
?>
<section class="dashboard"><div class="container dash-layout"><?php include 'sidebar.php'; ?><main><div class="dash-header"><h1>Client Dashboard</h1><a href="post_project.php" class="primary-btn">Post Project</a></div><div class="grid-3"><div class="stat-card"><p class="muted">My Projects</p><h2><?php echo $projects; ?></h2></div><div class="stat-card"><p class="muted">My Orders</p><h2><?php echo $orders; ?></h2></div><div class="stat-card"><p class="muted">Account</p><h2>Active</h2></div></div></main></div></section><?php include '../includes/footer.php'; ?>
