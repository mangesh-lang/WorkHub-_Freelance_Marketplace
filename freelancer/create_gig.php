<?php
include '../includes/db.php';
include '../includes/header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'freelancer'){
    header("location: ../login.php");
    exit();
}

$message = "";

if(isset($_POST['create_gig'])){

    $user_id = $_SESSION['user_id'];

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $image = mysqli_real_escape_string($conn, $_POST['image']);

    $insert = mysqli_query($conn, "
        INSERT INTO gigs(user_id,title,category,price,description,image)
        VALUES('$user_id','$title','$category','$price','$description','$image')
    ");

    if($insert){
        $message = "Gig created successfully";
    }else{
        $message = "Something went wrong";
    }
}
?>

<?php include '../includes/navbar.php'; ?>

<section class="dashboard-page">

    <div class="container">

        <div class="dashboard-header">
            <h1>Create New Gig</h1>
            <p>Create and publish your freelance service.</p>
        </div>

        <?php if($message != ''){ ?>
            <div class="success-msg">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="POST" class="gig-form">

            <div class="form-group">
                <label>Gig Title</label>
                <input type="text" name="title" required>
            </div>

            <div class="form-group">
                <label>Category</label>

                <select name="category" required>
                    <option value="">Select Category</option>
                    <option>Web Development</option>
                    <option>Graphic Design</option>
                    <option>App Development</option>
                    <option>Digital Marketing</option>
                    <option>Content Writing</option>
                    <option>Video Editing</option>
                </select>
            </div>

            <div class="form-group">
                <label>Price</label>
                <input type="number" name="price" required>
            </div>

            <div class="form-group">
                <label>Image URL</label>
                <input type="text" name="image" placeholder="https://images.unsplash.com/..." required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="6"></textarea>
            </div>

            <button name="create_gig" class="create-btn">
                Publish Gig
            </button>

        </form>

    </div>

</section>

<?php include '../includes/footer.php'; ?>