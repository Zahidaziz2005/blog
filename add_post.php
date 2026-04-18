<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'includes/header.php'; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']); // CAPTURING THE CATEGORY
    $author_id = $_SESSION['user_id'];

    $target_dir = "uploads/";
    $file_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;

    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check !== false) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // UPDATED SQL: Now including category_id
            $sql = "INSERT INTO posts (title, content, image, author_id, category_id) 
                    VALUES ('$title', '$content', '$file_name', '$author_id', '$category_id')";

            if ($conn->query($sql) === TRUE) {
                $message = "<div class='alert alert-success'>Post published successfully! <a href='index.php'>View Posts</a></div>";
            } else {
                $message = "<div class='alert alert-danger'>Database Error: " . $conn->error . "</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Sorry, there was an error uploading your file.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>File is not an image.</div>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-success fw-bold mb-0">Add New Post</h2>
                    <a href="index.php" class="btn btn-outline-secondary btn-sm">Back to List</a>
                </div>

                <?php echo $message; ?>

                <form action="add_post.php" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Post Title</label>
                        <input type="text" name="title" class="form-control form-control-lg" placeholder="Enter title here" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Select Category</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Choose Category --</option>
                            <?php
                            $cats = $conn->query("SELECT * FROM categories");
                            while ($c = $cats->fetch_assoc()) {
                                echo "<option value='{$c['id']}'>{$c['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Featured Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Content</label>
                        <textarea name="content" class="form-control" rows="10" placeholder="Write your blog content here..." required></textarea>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-success px-5 py-2 fw-bold">Publish Post</button>
                    </div>
                </form>
                </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>