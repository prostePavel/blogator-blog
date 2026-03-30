<?php
global $posts;
require 'posts.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Blogator</h1>
<?php foreach ($posts

as $post): ?>
<a class="post-a" href="detail.php?id=<?php echo $post['id']; ?>">
    <div class="post">
        <div class="post-title">
            <?php echo htmlspecialchars($post['title']); ?>
        </div>
        <div class="post-meta">
            Author: <?php echo htmlspecialchars($post['post_author']); ?> |
            Date: <?php echo htmlspecialchars($post['date']); ?>
        </div>
    </div>
    <?php endforeach; ?>
</a>
<footer>Veronika Dudešková</footer>
</body>
</html>