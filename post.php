<?php
include 'includes/header.php';

// 1. Get the ID from the URL and sanitize
if (isset($_GET['id'])) {
    $id = (int)$_GET['id']; // Using (int) is faster and safer for IDs

    // 2. Fetch the post, its category, and the author ID
    // Added 'author_id' to the SELECT to make the Admin Tools work
    $sql = "SELECT posts.*, categories.name AS category_name 
            FROM posts 
            LEFT JOIN categories ON posts.category_id = categories.id 
            WHERE posts.id = $id";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $post = $result->fetch_assoc();
    } else {
        echo "<div class='container mt-5'><div class='alert alert-danger'>Post not found.</div></div>";
        include 'includes/footer.php';
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>

<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="public_view.php" class="text-success text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($post['category_name'] ?? 'Uncategorized'); ?></li>
            </ol>
        </nav>

        <header class="mb-4">
            <h1 class="fw-bold text-dark mb-3"><?php echo htmlspecialchars($post['title']); ?></h1>
            <div class="d-flex align-items-center text-muted small mb-4">
                <span class="me-3"><i class="bi bi-calendar3 me-1"></i> <?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                    <i class="bi bi-tag-fill me-1"></i> <?php echo htmlspecialchars($post['category_name'] ?? 'Uncategorized'); ?>
                </span>
            </div>
        </header>

        <div class="mb-5">
            <?php if(!empty($post['image'])): ?>
                <img src="uploads/<?php echo $post['image']; ?>" class="img-fluid rounded-4 shadow-sm w-100" alt="Featured Image" style="max-height: 500px; object-fit: cover;">
            <?php endif; ?>
        </div>

        <article class="blog-content mb-5" style="font-size: 1.1rem; line-height: 1.8; color: #333;">
            <?php echo nl2br(htmlspecialchars($post['content'])); ?>
        </article>

        <hr class="my-5">

        <div class="card p-4 bg-light border-0 rounded-3 mb-5">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-gear-fill me-2 text-secondary"></i>Management Tools:</h5>

                <?php 
                // DEBUGGED LOGIC: 
                // 1. Must be logged in
                // 2. Either the User is the Author OR the User is the Super Admin (Role 1)
                $isAuthor = (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['author_id']);
                $isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] == 1);

                if ($isAuthor || $isAdmin): 
                ?>
                    <div class="btn-group">
                        <a href="edit_post.php?id=<?php echo $post['id']; ?>" class="btn btn-warning px-4">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                        </a>
                        <a href="delete_post.php?id=<?php echo $post['id']; ?>" class="btn btn-danger px-4" onclick="return confirm('Permanent action: Are you sure you want to delete this post?')">
                            <i class="bi bi-trash me-1"></i> Delete
                        </a>
                    </div>
                <?php else: ?>
                    <span class="text-muted small"><i class="bi bi-info-circle me-1"></i> You are viewing this post in read-only mode.</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="text-center mb-5">
            <a href="public_view.php" class="btn btn-outline-success px-5 py-2 rounded-pill">
                <i class="bi bi-arrow-left me-2"></i> Back to All Blogs
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>