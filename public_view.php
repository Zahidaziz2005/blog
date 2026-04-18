<?php 
// 1. Load Header (Must include db connection)
include 'includes/header.php'; 

// 2. SEARCH & FILTER LOGIC (Must be at the top)
$where_clauses = [];

// Handle Category Filter
if (isset($_GET['cat']) && !empty($_GET['cat'])) {
    $cat_id = (int)$_GET['cat'];
    $where_clauses[] = "posts.category_id = $cat_id";
}

// Handle Search Query
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $where_clauses[] = "(posts.title LIKE '%$search%' OR posts.content LIKE '%$search%')";
}

// Construct the final WHERE clause
$final_where = "";
if (count($where_clauses) > 0) {
    $final_where = " WHERE " . implode(" AND ", $where_clauses);
}

// Final Optimized Query
$sql = "SELECT posts.*, categories.name AS category_name, users.username AS author 
        FROM posts 
        LEFT JOIN categories ON posts.category_id = categories.id 
        LEFT JOIN users ON posts.author_id = users.id 
        $final_where
        ORDER BY posts.created_at DESC";

$result = $conn->query($sql);
?>

<div class="py-4 mb-4 rounded-4 shadow-sm text-white" 
     style="background: linear-gradient(135deg, #198754 0%, #146c43 100%); border-bottom: 5px solid #ffc107;">
    <div class="container text-center">
        <h1 class="display-6 fw-bold mb-2">Welcome to TechTales</h1>
        <p class="lead mb-0 opacity-75 small text-uppercase fw-semibold" style="letter-spacing: 2px;">
            Exploring Technology & Innovation
        </p>
    </div>
</div>

<?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
    <div class="container mb-3 text-center">
        <h4 class="text-muted">Search results for: <span class="text-success">"<?php echo htmlspecialchars($_GET['search']); ?>"</span></h4>
        <a href="public_view.php" class="btn btn-sm btn-outline-secondary rounded-pill text-decoration-none">Clear Search</a>
    </div>
<?php endif; ?>

<div class="text-center mb-4">
    <form method="GET" action="public_view.php" id="filterForm">
        <?php if(isset($_GET['search'])): ?>
            <input type="hidden" name="search" value="<?php echo htmlspecialchars($_GET['search']); ?>">
        <?php endif; ?>
        
        <select name="cat" class="form-select w-auto d-inline-block shadow-sm border-success-subtle" onchange="this.form.submit()">
            <option value="">-- All Categories --</option>
            <?php
            $cats = $conn->query("SELECT * FROM categories");
            while($c = $cats->fetch_assoc()) {
                $selected = (isset($_GET['cat']) && $_GET['cat'] == $c['id']) ? 'selected' : '';
                echo "<option value='{$c['id']}' $selected>{$c['name']}</option>";
            }
            ?>
        </select>
    </form>
</div>

<div class="text-center mb-4">
    <h2 class="text-success fw-bold">Latest Blogs</h2>
</div>

<div class="row g-4">
    <?php
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
    ?>
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm overflow-hidden blog-card position-relative">
                <img src="uploads/<?php echo $row['image']; ?>" class="card-img-top" alt="Blog Image" style="height: 200px; object-fit: cover;">
                
                <div class="card-body">
                    <span class="badge bg-success-subtle text-success mb-2">
                        <?php echo htmlspecialchars($row['category_name'] ?? 'General'); ?>
                    </span>
                    <h5 class="card-title fw-bold text-success"><?php echo htmlspecialchars($row['title']); ?></h5>
                    <p class="card-text text-muted small">
                        <?php echo substr(strip_tags($row['content']), 0, 120); ?>...
                    </p>
                    <div class="mt-3 small text-muted">By <?php echo htmlspecialchars($row['author'] ?? 'Admin'); ?></div>
                </div>
                
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="post.php?id=<?php echo $row['id']; ?>" class="btn btn-success w-100 rounded-pill stretched-link">
                        Read Article
                    </a>
                </div>
            </div>
        </div>
    <?php 
        }
    } else {
        echo "<div class='col-12 text-center py-5'>
                <p class='text-muted'>No posts match your search or category. Try clearing filters!</p>
              </div>";
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>