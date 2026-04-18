<footer class="bg-dark text-white pt-5 mt-5">
    <div class="container pb-4">
        <div class="row g-4">
            
            <div class="col-lg-4">
                <h4 class="fw-bold text-success mb-3">TechTales</h4>
                <p class="text-secondary small" style="line-height: 1.8;">
                    The premier platform for staff and students to share technical knowledge, 
                    school news, and educational resources. Empowering the next generation through digital storytelling.
                </p>
                <div class="mt-4">
                    <a href="#" class="btn btn-outline-success btn-sm rounded-circle me-2"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-outline-success btn-sm rounded-circle me-2"><i class="bi bi-github"></i></a>
                    <a href="#" class="btn btn-outline-success btn-sm rounded-circle"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-4">
                <h6 class="text-uppercase fw-bold mb-4" style="letter-spacing: 1px;">Explore</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="public_view.php" class="text-secondary text-decoration-none footer-link">Home</a></li>
                    <li class="mb-2"><a href="about.php" class="text-secondary text-decoration-none footer-link">About Us</a></li>
                    <li class="mb-2"><a href="contact.php" class="text-secondary text-decoration-none footer-link">Contact</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-4">
                <h6 class="text-uppercase fw-bold mb-4" style="letter-spacing: 1px;">Categories</h6>
                <ul class="list-unstyled">
                    <?php
                    $footer_cats = $conn->query("SELECT * FROM categories LIMIT 4");
                    while($fc = $footer_cats->fetch_assoc()) {
                        echo "<li class='mb-2'><a href='public_view.php?cat={$fc['id']}' class='text-secondary text-decoration-none footer-link'>{$fc['name']}</a></li>";
                    }
                    ?>
                </ul>
            </div>

            <div class="col-lg-3 col-md-4">
                <h6 class="text-uppercase fw-bold mb-4" style="letter-spacing: 1px;">Get Involved</h6>
                <p class="text-secondary small mb-4">Are you a staff member? Join our community to start sharing your stories.</p>
                <a href="signup.php" class="btn btn-success w-100 fw-bold shadow-sm py-2">
                    <i class="bi bi-person-plus-fill me-2"></i>Sign Up
                </a>
            </div>

        </div>
    </div>

    <div class="bg-black py-3">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 text-secondary small">
                        &copy; 2026 . All Rights Reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0 text-secondary small">
                        Developed by <span class="text-danger">&hearts;</span> **Zahid Aziz**
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    /* Professional Hover Effects */
    .footer-link {
        transition: all 0.3s ease;
    }
    .footer-link:hover {
        color: #198754 !important;
        padding-left: 8px;
    }
    .bg-black {
        background-color: #000000 !important;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>