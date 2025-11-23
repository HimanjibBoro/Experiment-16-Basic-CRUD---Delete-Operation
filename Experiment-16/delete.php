<?php
include "db.php";

if (isset($_GET['id'])) {
    $post_id = $_GET['id'];

    $sql = "DELETE FROM posts WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $post_id);

        if (mysqli_stmt_execute($stmt)) {
            echo "<h3>Post Deleted Successfully!</h3>";
            echo "<a href='posts_list.php'>Back to Posts</a>";
        } else {
            echo "<h3>Error deleting post!</h3>";
        }

        mysqli_stmt_close($stmt);
    }
}
?>
