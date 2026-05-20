<?php
session_start();
include 'includes/db.php';
include 'includes/functions.php';
$error = '';
if(isset($_POST['login'])){
    $email = clean($conn, $_POST['email']);
    $password = $_POST['password'];
    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND status='active'");
    if(!$query){ die('Query Error: '.mysqli_error($conn)); }
    if(mysqli_num_rows($query) == 1){
        $user = mysqli_fetch_assoc($query);
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            redirectByRole($user['role']);
        }else{ $error = 'Invalid password'; }
    }else{ $error = 'Invalid email or inactive account'; }
}
?>
<?php include 'includes/header.php'; include 'includes/navbar.php'; ?>
<section class="auth-page"><form method="POST" class="auth-box"><h1>Welcome Back</h1><p class="muted">Login to continue your WorkHub journey.</p><?php if($error){ echo "<div class='alert'>$error</div>"; } ?><input type="email" name="email" placeholder="Email address" required><input type="password" name="password" placeholder="Password" required><button name="login" class="btn" style="width:100%">Login</button><p class="muted" style="margin-top:12px">New here? <a class="action" href="register.php">Create account</a></p><p class="muted">Admin demo: admin@workhub.com / admin123</p></form></section>
<?php include 'includes/footer.php'; ?>
