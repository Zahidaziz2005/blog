<?php
session_start();
include 'config/db.php';

// 1. Authentication Check: Must be logged in
if (!isset($_SESSION['user_id'])) { 
    die("Error: You must be logged in to perform this action."); 
}

if (isset($_GET['id'])) {
    $post_id = (int)$_GET['id']; // Cast to int for security
    $user_id = $_SESSION['user_id'];

    // 2. Authorization Check: Does this post belong to the logged-in user?
    $check_sql = "SELECT image FROM posts WHERE id = $post_id AND author_id = $user_id";
    $result = $conn->query($check_sql);

    if ($result && $result->num_rows > 0) {
        $post = $result->fetch_assoc();

        // 3. File System Clean-up: Delete the image from the folder
        if (!empty($post['image']) && $post['image'] != 'default.jpg') {
            $file_path = "uploads/" . $post['image'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }

        // 4. Database Clean-up: Delete the post record
        $conn->query("DELETE FROM posts WHERE id = $post_id");
        
        header("Location: index.php?msg=PostDeleted");
        exit();
    } else {
        // This happens if the ID is wrong OR someone is trying to delete another person's post
        die("Unauthorized Action: You can only delete your own posts.");
    }
}

// Redirect back if no ID was provided
header("Location: index.php");
exit();
?>