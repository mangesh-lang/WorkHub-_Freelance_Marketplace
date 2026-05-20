<header class="navbar">
    <div class="container nav-flex">
        <a href="<?php echo isset($base_path) ? $base_path : ''; ?>index.php" class="logo">Work<span>Hub</span></a>
        <button class="menu-toggle" onclick="toggleMenu()">☰</button>
        <nav id="navMenu">
            <a href="<?php echo isset($base_path) ? $base_path : ''; ?>index.php">Home</a>
            <a href="<?php echo isset($base_path) ? $base_path : ''; ?>gigs/browse.php">Browse Gigs</a>
            <a href="<?php echo isset($base_path) ? $base_path : ''; ?>projects/browse.php">Projects</a>
            <?php if(isset($_SESSION['user_id'])){ ?>
                <?php if($_SESSION['role'] == 'client'){ ?>
                    <a href="<?php echo isset($base_path) ? $base_path : ''; ?>client/dashboard.php">Dashboard</a>
                <?php }elseif($_SESSION['role'] == 'freelancer'){ ?>
                    <a href="<?php echo isset($base_path) ? $base_path : ''; ?>freelancer/dashboard.php">Dashboard</a>
                <?php }else{ ?>
                    <a href="<?php echo isset($base_path) ? $base_path : ''; ?>admin/dashboard.php">Dashboard</a>
                <?php } ?>
                <a href="<?php echo isset($base_path) ? $base_path : ''; ?>logout.php" class="join-btn">Logout</a>
            <?php }else{ ?>
                <a href="<?php echo isset($base_path) ? $base_path : ''; ?>login.php" class="login-btn">Login</a>
                <a href="<?php echo isset($base_path) ? $base_path : ''; ?>register.php" class="join-btn">Join Now</a>
            <?php } ?>
        </nav>
    </div>
</header>
