<?php
include '../includes/db.php';

$category = isset($_GET['category']) ? $_GET['category'] : '';
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<section class="browse-page">
    <div class="container">

        <h1>
    <?php 
    if($category != ''){
        echo $category . " Services";
    }else{
        echo "All Services";
    }
    ?>
</h1>

        <div class="gig-grid">

            <?php
           if($category != ''){
    $sel = mysqli_query($conn, "SELECT * FROM gigs WHERE category='$category'");
}else{
    $sel = mysqli_query($conn, "SELECT * FROM gigs");
}

            if(mysqli_num_rows($sel) > 0){

                while($row = mysqli_fetch_assoc($sel)){
            ?>

            <div class="gig-card">

                <img src="<?php echo $row['image']; ?>" alt="">

                <div class="gig-content">
                    <h3><?php echo $row['title']; ?></h3>

                    <p>
                        ₹<?php echo $row['price']; ?>
                    </p>

                    <a href="detail.php?id=<?php echo $row['id']; ?>">
                        View Details
                    </a>
                </div>

            </div>

            <?php
                }
            }else{
                echo "<p>No gigs found in this category.</p>";
            }
            ?>

        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>