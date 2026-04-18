<?php 
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'includes/header.php'; 

$id = $_GET['id'];
$message = "";

// 1. Fetch current data
$res = $conn->query("SELECT * FROM posts WHERE id = $id");
$post = $res->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    
    // Check if a new image is uploaded
    if (!empty($_FILES["image"]["name"])) {
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/" . $file_name);
        $sql = "UPDATE posts SET title='$title', content='$content', image='$file_name' WHERE id=$id";
    } else {
        $sql = "UPDATE posts SET title='$title', content='$content' WHERE id=$id";
    }

    if ($conn->query($sql)) {
        $message = "<div class='alert alert-success'>Post updated successfully!</div>";
        // Refresh data
        $res = $conn->query("SELECT * FROM posts WHERE id = $id");
        $post = $res->fetch_assoc();
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="text-success fw-bold">Edit Post</h2>
                <?php echo $message; ?>
                <form action="edit_post.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Title</label>
                        <input type="text" name="title" class="form-control" value="<?php echo $post['title']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block fw-bold">Current Image</label>
                        <img src="uploads/<?php echo $post['image']; ?>" width="150" class="mb-2 rounded">
                        <input type="file" name="image" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Content</label>
                        <textarea name="content" class="form-control" rows="8" required><?php echo $post['content']; ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-success px-4">Update Post</button>
                    <a href="index.php" class="btn btn-light border">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>