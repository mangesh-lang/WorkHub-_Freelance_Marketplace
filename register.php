<?php
session_start();
include 'includes/db.php';
include 'includes/functions.php';
$error = '';
if(isset($_POST['register'])){
    $name = clean($conn, $_POST['name']);
    $email = clean($conn, $_POST['email']);
    $role = clean($conn, $_POST['role']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    if($role != 'client' && $role != 'freelancer'){
        $error = 'Please select valid role';
    }else{
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        if(!$check){ die('Query Error: '.mysqli_error($conn)); }
        if(mysqli_num_rows($check) > 0){
            $error = 'Email already registered';
        }else{
            $insert = mysqli_query($conn, "INSERT INTO users(name,email,password,role,status) VALUES('$name','$email','$password','$role','active')");
            if(!$insert){ die('Insert Error: '.mysqli_error($conn)); }
            $_SESSION['user_id'] = mysqli_insert_id($conn);
            $_SESSION['user_name'] = $name;
            $_SESSION['role'] = $role;
            redirectByRole($role);
        }
    }
}
?>
<?php include 'includes/header.php'; include 'includes/navbar.php'; ?>
<section class="auth-page"><form method="POST" class="auth-box"><h1>Create Account</h1><p class="muted">Join WorkHub as client or freelancer.</p><?php if($error){ echo "<div class='alert'>$error</div>"; } ?><input type="text" name="name" placeholder="Full name" required><input type="email" name="email" placeholder="Email address" required><select name="role" required><option value="">Select Role</option><option value="client">Client - I want to hire</option><option value="freelancer">Freelancer - I want to work</option></select><input type="password" name="password" placeholder="Password" required><button name="register" class="btn" style="width:100%">Register</button><p class="muted" style="margin-top:12px">Already have account? <a class="action" href="login.php">Login</a></p></form></section>
<?php include 'includes/footer.php'; ?>
