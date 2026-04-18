<?php 
include 'includes/header.php'; 

// 1. Single Security Gatekeeper: Must be logged in AND be an Admin (Role 1)
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    echo "<div class='container mt-5'><div class='alert alert-danger shadow-sm'>
            <i class='bi bi-exclamation-octagon-fill me-2'></i> 
            <strong>Access Denied:</strong> Only Administrators can manage categories.
          </div></div>";
    include 'includes/footer.php';
    exit();
}

$message = "";

// 2. Handle Adding Category
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_category'])) {
    $cat_name = mysqli_real_escape_string($conn, trim($_POST['cat_name']));
    
    if (!empty($cat_name)) {
        $sql = "INSERT INTO categories (name) VALUES ('$cat_name')";
        if ($conn->query($sql)) {
            $message = "<div class='alert alert-success py-2'>Category added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger py-2'>Error: Name might already exist.</div>";
        }
    }
}

// 3. Handle Deleting Category
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete']; // Cast to integer for security
    $conn->query("DELETE FROM categories WHERE id = $id");
    echo "<script>window.location.href='categories.php';</script>"; // Cleaner redirect
    exit();
}
?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="fw-bold text-success mb-3"><i class="bi bi-plus-circle me-2"></i>New Category</h5>
                <hr class="mb-4 opacity-10">
                
                <?php echo $message; ?>
                
                <form action="categories.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Category Name</label>
                        <input type="text" name="cat_name" class="form-control" placeholder="e.g. School News" required>
                    </div>
                    <button type="submit" name="add_category" class="btn btn-success w-100 fw-bold">
                        Save Category
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Existing Categories</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light text-muted small uppercase">
                            <tr>
                                <th style="width: 80px;">ID</th>
                                <th>Category Name</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
                            if($result->num_rows > 0):
                                while($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td class="text-muted">#<?php echo $row['id']; ?></td>
                                        <td class="fw-bold text-dark"><?php echo $row['name']; ?></td>
                                        <td class="text-end">
                                            <a href="categories.php?delete=<?php echo $row['id']; ?>" 
                                               class="btn btn-outline-danger btn-sm border-0" 
                                               onclick="return confirm('Deleting this category may affect existing posts. Continue?')">
                                                <i class="bi bi-trash3"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; 
                            else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">No categories created yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>