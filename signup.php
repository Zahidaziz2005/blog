<?php 
include 'includes/header.php'; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];
    
    // Hash the password for security
    $hashed_pass = password_hash($pass, PASSWORD_BCRYPT);

    // Check if username or email already exists
    $checkUser = "SELECT * FROM users WHERE username='$user' OR email='$email'";
    $result = $conn->query($checkUser);

    if ($result->num_rows > 0) {
        $message = "<div class='alert alert-danger'>Username or Email already exists!</div>";
    } else {
        $sql = "INSERT INTO users (username, email, password) VALUES ('$user', '$email', '$hashed_pass')";
        if ($conn->query($sql) === TRUE) {
            $message = "<div class='alert alert-success'>Account created! <a href='login.php'>Login here</a></div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-5">
                <h2 class="text-success fw-bold mb-4">Create Account</h2>
                <?php echo $message; ?>
                <form action="signup.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2">Sign Up</button>
                </form>
                <div class="mt-3 text-center">
                    <small>Already have an account? <a href="login.php">Login</a></small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>