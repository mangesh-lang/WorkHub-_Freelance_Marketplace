<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="badge">India's Modern Freelance Marketplace</span>
            <h1>Hire expert freelancers for any job, anytime.</h1>
            <p>WorkHub connects clients with talented freelancers for web development, design, marketing, writing and business services.</p>
            <form class="search-box" action="gigs/browse.php" method="GET">
                <input type="text" name="search" placeholder="Search services like logo design, PHP developer...">
                <button>Search</button>
            </form>
            <div class="hero-actions">
                <a href="register.php" class="primary-btn">Get Started</a>
                <a href="gigs/browse.php" class="secondary-btn">Browse Gigs</a>
            </div>
            <div class="stats">
                <div><h3>10K+</h3><p>Freelancers</p></div>
                <div><h3>5K+</h3><p>Projects</p></div>
                <div><h3>98%</h3><p>Success Rate</p></div>
            </div>
        </div>
        <div class="profile-card">
            <div class="profile-top"><div class="avatar">W</div><div><h3>Top PHP Developer</h3><p class="muted">Available Now</p></div></div>
            <p>I will build a complete dynamic PHP website with admin panel.</p>
            <div class="skill-tags"><span>PHP</span><span>MySQL</span><span>Admin Panel</span><span>Bootstrap</span></div>
            <div class="price-box"><p>Starting from</p><h2>₹999</h2></div>
            <a href="gigs/browse.php" class="primary-btn" style="width:100%;text-align:center">Hire Freelancer</a>
        </div>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Popular Categories</h2><p>Explore services from talented freelancers.</p></div>
        <div class="grid-3">
            <a href="gigs/browse.php?category=Web Development" class="category-card">
    💻 Web Development
</a>

<a href="gigs/browse.php?category=Graphic Design" class="category-card">
    🎨 Graphic Design
</a>

<a href="gigs/browse.php?category=App Development" class="category-card">
    📱 App Development
</a>

<a href="gigs/browse.php?category=Digital Marketing" class="category-card">
    📢 Digital Marketing
</a>

<a href="gigs/browse.php?category=Content Writing" class="category-card">
    ✍️ Content Writing
</a>

<a href="gigs/browse.php?category=Video Editing" class="category-card">
    🎬 Video Editing
</a>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
