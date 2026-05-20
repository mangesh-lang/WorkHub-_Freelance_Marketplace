<?php
function clean($conn, $value){
    return mysqli_real_escape_string($conn, trim($value));
}

function isLoggedIn(){
    return isset($_SESSION['user_id']);
}

function redirectByRole($role){
    if($role == 'admin'){
        header("Location: admin/dashboard.php");
    }elseif($role == 'freelancer'){
        header("Location: freelancer/dashboard.php");
    }else{
        header("Location: client/dashboard.php");
    }
    exit();
}

function requireLogin(){
    if(!isset($_SESSION['user_id'])){
        header("Location: ../login.php");
        exit();
    }
}

function requireRole($role){
    requireLogin();
    if($_SESSION['role'] != $role){
        header("Location: ../index.php");
        exit();
    }
}
?>
