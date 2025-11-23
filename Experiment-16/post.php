<?php
include "db.php";
$sql = "
SELECT posts.id, posts.title, users.username AS author 
FROM posts
JOIN users ON posts.author_id = users.id
ORDER BY posts.id DESC
";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Posts</title>
    <style>
        table { width: 70%; border-collapse: collapse; margin: 20px; }
        th, td { border: 1px solid white; padding: 10px; }
        th { background: white; }
        .del-btn {
            color: white;
            background: red;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>

    <script>
        function confirmDelete(postId) {
            if (confirm("Are you sure you want to delete this post?")) {
                window.location = "delete_post.php?id=" + postId;
            }
        }
    </script>
</head>

<body>
<h2>Blog Posts</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['author']) ?></td>
            <td>
                <a href="javascript:void(0)"
                   class="del-btn"
                   onclick="confirmDelete(<?= $row['id'] ?>)">
                   Delete
                </a>
            </td>
        </tr>
    <?php endwhile; ?>

</table>
</body>
</html>
