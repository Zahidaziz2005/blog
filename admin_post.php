<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block sidebar">
            <div class="pt-3 px-3">
                <h3 class="text-success fw-bold">TechTales</h3>
            </div>
            <ul class="nav flex-column mt-4">
                <li><a href="#"><i class="bi bi-house"></i> Dashboard</a></li>
                <li><a href="#" class="active"><i class="bi bi-file-text"></i> Manage Posts</a></li>
                <li><a href="#"><i class="bi bi-folder"></i> Manage Categories</a></li>
                <li><a href="#"><i class="bi bi-people"></i> Manage Users</a></li>
                <li><a href="#" class="text-danger mt-5">Logout</a></li>
            </ul>
        </nav>

        <main class="col-md-10 ms-sm-auto px-md-4 py-4">
            <h2 class="mb-4">📝 Manage Posts</h2>
            <button class="btn btn-success mb-3">+ Add New Post</button>
            
            <div class="table-responsive bg-white p-3 rounded shadow-sm">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th><th>Title</th><th>Category</th><th>Author</th><th>Date</th><th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>10</td>
                            <td>Jakarta Data</td>
                            <td>Databases</td>
                            <td>munziraziz</td>
                            <td>2025-10-01</td>
                            <td>
                                <button class="btn btn-warning btn-sm">Edit</button>
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>