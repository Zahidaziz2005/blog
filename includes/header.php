<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Using include_once with a safe path
include_once __DIR__ . '/../config/db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechTales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="public_view.php">TechTales</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="public_view.php"><i class="bi bi-globe me-1"></i> View Site</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-info" href="dashboard.php">Dashboard</a>
                    </li>


                    <!-- <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 1): ?>
                        <li class="nav-item">
                            <a class="nav-link text-info" href="dashboard.php">Dashboard</a>
                        </li>
                    <?php endif; ?> -->
                </ul>

                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3">
                        <form action="public_view.php" method="GET" class="d-flex" role="search">
                            <div class="input-group">
                                <input type="search" name="search" class="form-control form-control-sm border-success-subtle bg-dark text-white"
                                    placeholder="Search..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                                <button class="btn btn-success btn-sm" type="submit">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </form>
                    </li>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item dropdown">
                            <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>
                                <?php echo ($_SESSION['role'] == 1) ? 'Admin' : 'User'; ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark shadow">
                                <?php if ($_SESSION['role'] == 1): ?>
                                    <li><a class="dropdown-item" href="index.php">Manage Posts</a></li>
                                    <li><a class="dropdown-item" href="categories.php">Categories</a></li>
                                    <li><a class="dropdown-item" href="users.php">Users</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                <?php endif; ?>

                                <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link small" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-success btn-sm text-white ms-lg-2 rounded-pill px-3" href="signup.php">Sign Up</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">