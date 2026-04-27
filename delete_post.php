<?php
session_start();
include 'config/db.php';

// 1. Authentication Check: Must be logged in
if (!isset($_SESSION['user_id'])) { 
    die("Error: You must be logged in to perform this action."); 
}

if (isset($_GET['id'])) {
    $post_id = (int)$_GET['id'];
    $current_user_id = $_SESSION['user_id'];
    $current_user_role = $_SESSION['role'];

    // 2. Fetch post data (including author_id and image name)
    $post_query = $conn->query("SELECT author_id, image FROM posts WHERE id = $post_id");
    $post = $post_query->fetch_assoc();

    if ($post) {
        // 3. THE CRITICAL CHECK: Allow if User is Owner OR User is Admin (Role 1)
        if ($post['author_id'] == $current_user_id || $current_user_role == 1) {
            
            // 4. File System Clean-up: Delete the image from the uploads folder
            if (!empty($post['image']) && $post['image'] != 'default.jpg') {
                $file_path = "uploads/" . $post['image'];
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
            }

            // 5. Database Clean-up: Delete the post record
            if ($conn->query("DELETE FROM posts WHERE id = $post_id")) {
                header("Location: dashboard.php?msg=PostDeleted");
                exit();
            } else {
                echo "Error deleting record: " . $conn->error;
            }

        } else {
            // Unauthorized for regular users trying to delete others' content
            die("Unauthorized Action: You can only delete your own posts.");
        }
    } else {
        die("Post not found.");
    }
}

// Redirect back if no ID was provided
header("Location: dashboard.php");
exit();
?>