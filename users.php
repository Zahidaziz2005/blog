<?php 
include 'includes/header.php'; 

// 1. Single Security Gatekeeper: Strictly Admin Only
if (!isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    echo "<div class='container mt-5'>
            <div class='alert alert-danger border-0 shadow-sm'>
                <i class='bi bi-shield-lock-fill me-2'></i>
                <strong>Access Denied:</strong> This page is reserved for the Head of Institution only.
            </div>
          </div>";
    include 'includes/footer.php';
    exit();
}
?>

<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="text-success fw-bold mb-0">Staff Management</h2>
                <p class="text-muted small">Overview of registered faculty and administrative accounts</p>
            </div>
            <span class="badge bg-light text-dark border p-2">
                <i class="bi bi-people-fill text-success me-1"></i> 
                Total Staff: <?php echo $conn->query("SELECT id FROM users")->num_rows; ?>
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light text-muted">
                    <tr>
                        <th class="ps-3">Staff ID</th>
                        <th>Username</th>
                        <th>Email Address</th>
                        <th>Access Level</th>
                        <th>Joined Date</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM users ORDER BY role DESC, id ASC");
                    
                    if ($res->num_rows > 0) {
                        while($u = $res->fetch_assoc()) {
                            // UI Logic for Roles
                            if ($u['role'] == 1) {
                                $roleLabel = '<span class="badge bg-success-subtle text-success border border-success-subtle px-3">Administrator</span>';
                                $statusDot = '<span class="text-success">● Active</span>';
                            } else {
                                $roleLabel = '<span class="badge bg-light text-secondary border px-3">Faculty / Staff</span>';
                                $statusDot = '<span class="text-primary">● Active</span>';
                            }

                            echo "<tr>
                                <td class='ps-3 fw-bold text-muted'>#{$u['id']}</td>
                                <td>
                                    <div class='fw-bold'>{$u['username']}</div>
                                </td>
                                <td><a href='mailto:{$u['email']}' class='text-decoration-none text-dark'>{$u['email']}</a></td>
                                <td>$roleLabel</td>
                                <td class='small'>" . date('d M, Y', strtotime($u['created_at'])) . "</td>
                                <td class='text-center small fw-bold'>$statusDot</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center py-4'>No users registered in the system.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>