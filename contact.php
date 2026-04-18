<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="text-success fw-bold mb-4">Contact Us</h2>
                <p class="text-muted mb-4">Have a question or want to contribute? Send us a message.</p>
                
                <form action="#" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Your Name</label>
                        <input type="text" class="form-control" placeholder="Enter your name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Address</label>
                        <input type="email" class="form-control" placeholder="name@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Message</label>
                        <textarea class="form-control" rows="5" placeholder="How can we help you?" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-bold py-2">Send Message</button>
                </form>
                
                <hr class="my-4 opacity-10">
                
                <div class="text-center">
                    <p class="small text-muted mb-0">Location: Sheikhupura</p>
                    <p class="small text-muted">Email: info@techtales.edu</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>