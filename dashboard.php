<?php 
include 'includes/header.php'; 

// Security Gate: Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch some quick stats from the database
$postCount = $conn->query("SELECT COUNT(*) as total FROM posts")->fetch_assoc()['total'];
$userCount = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
// Assuming you have a categories table, otherwise set to 0 for now
$catCount = 0; 
$catQuery = $conn->query("SHOW TABLES LIKE 'categories'");
if($catQuery->num_rows > 0) {
    $catCount = $conn->query("SELECT COUNT(*) as total FROM categories")->fetch_assoc()['total'];
}
?>

<div class="mb-4">
    <h2 class="text-success fw-bold">Welcome, <?php echo $_SESSION['username']; ?>!</h2>
    <p class="text-muted">Here is what's happening with TechTales today.</p>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="card-body">
                <div class="display-5 text-success mb-2"><i class="bi bi-file-earmark-post"></i></div>
                <h4 class="fw-bold"><?php echo $postCount; ?></h4>
                <p class="text-muted mb-0">Total Posts</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="card-body">
                <div class="display-5 text-primary mb-2"><i class="bi bi-folder"></i></div>
                <h4 class="fw-bold"><?php echo $catCount; ?></h4>
                <p class="text-muted mb-0">Categories</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="card-body">
                <div class="display-5 text-warning mb-2"><i class="bi bi-people"></i></div>
                <h4 class="fw-bold"><?php echo $userCount; ?></h4>
                <p class="text-muted mb-0">Registered Users</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="bg-white p-4 rounded shadow-sm border-start border-success border-4">
            <h5 class="fw-bold mb-3">Quick Actions</h5>
            <div class="d-flex gap-2">
                <a href="add_post.php" class="btn btn-success"><i class="bi bi-plus-lg"></i> Create New Post</a>
                <a href="index.php" class="btn btn-outline-success"><i class="bi bi-list-task"></i> Manage Existing Posts</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>