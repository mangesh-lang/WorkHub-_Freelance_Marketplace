<?php if(session_status() === PHP_SESSION_NONE){ session_start(); } ?>

<?php
$base_path = '';

$current_folder = basename(dirname($_SERVER['PHP_SELF']));

$folders = ['gigs', 'projects', 'client', 'freelancer', 'admin'];

if(in_array($current_folder, $folders)){
    $base_path = '../';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WorkHub - Freelance Marketplace</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="<?php echo $base_path; ?>assets/css/style.css">
</head>
<body>