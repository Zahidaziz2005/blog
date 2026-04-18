<?php include 'includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-success fw-bold">Manage Posts</h2>
    <select class="form-select w-auto">
        <option>-- All Categories --</option>
        <?php
        $cat_list = $conn->query("SELECT * FROM categories");
        while($cat = $cat_list->fetch_assoc()) {
            echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
        }
        ?>
    </select>
</div>

<div class="row g-4">
    <?php
    // Query includes category name and author_id
    $sql = "SELECT posts.*, categories.name AS category_name 
            FROM posts 
            LEFT JOIN categories ON posts.category_id = categories.id 
            ORDER BY posts.created_at DESC";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
    ?>
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 blog-card shadow-sm border-0">
                <img src="uploads/<?php echo $row['image']; ?>" class="card-img-top" alt="post image" style="height: 200px; object-fit: cover;">
                
                <div class="card-body">
                    <span class="badge rounded-pill bg-light text-success border border-success mb-2" style="font-size: 0.7rem;">
                        <i class="bi bi-tag-fill me-1"></i>
                        <?php echo $row['category_name'] ?? 'Uncategorized'; ?>
                    </span>

                    <h5 class="card-title text-success fw-bold"><?php echo $row['title']; ?></h5>
                    <p class="card-text text-muted small">
                        <?php echo substr(strip_tags($row['content']), 0, 100); ?>...
                    </p>
                </div>
                
                <div class="card-footer bg-light border-0 d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                        <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['author_id']): ?>
                            <a href="edit_post.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-warning btn-sm" title="Edit My Post">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                        <?php endif; ?>
                        
                        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 1): ?>
                            <a href="delete_post.php?id=<?php echo $row['id']; ?>" 
                               class="btn btn-outline-danger btn-sm" 
                               onclick="return confirm('Confirm delete?')" title="Admin Delete">
                                <i class="bi bi-trash"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <a href="post.php?id=<?php echo $row['id']; ?>" class="btn btn-link btn-sm text-success text-decoration-none fw-bold">
                        View <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    <?php 
        }
    } else {
        echo "<div class='col-12 text-center py-5'><div class='alert alert-light border'>No posts available.</div></div>";
    }
    ?>
</div>

<nav class="mt-5">
    <ul class="pagination justify-content-center">
        <li class="page-item active"><a class="page-link bg-success border-success" href="#">1</a></li>
    </ul>
</nav>

<?php include 'includes/footer.php'; ?>