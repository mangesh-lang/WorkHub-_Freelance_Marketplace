<footer class="footer">
    <div class="container footer-grid">
        <div>
            <a class="logo light" href="#">Work<span>Hub</span></a>
            <p>Modern freelance marketplace built using PHP, MySQL, HTML, CSS and JavaScript.</p>
        </div>
        <div>
            <h4>Platform</h4>
            <a href="<?php echo isset($base_path) ? $base_path : ''; ?>gigs/browse.php">Browse Gigs</a>
            <a href="<?php echo isset($base_path) ? $base_path : ''; ?>projects/browse.php">Find Projects</a>
            <a href="<?php echo isset($base_path) ? $base_path : ''; ?>register.php">Create Account</a>
        </div>
        <div>
            <h4>Contact</h4>
            <p>Email: support@workhub.test</p>
            <p>Phone: +91 9876543210</p>
        </div>
    </div>
    <div class="copy">© <?php echo date('Y'); ?> WorkHub. All rights reserved.</div>
</footer>
<script src="<?php echo $base_path; ?>assets/js/main.js"></script>
</body>
</html>
