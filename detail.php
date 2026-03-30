<?php
global $posts;
require 'posts.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$currentPost = null;
foreach ($posts as $post) {
    if ($post['id'] === $id) {
        $currentPost = $post;
        break;
    }
}

if (!$currentPost) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($currentPost['title']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1><?php echo htmlspecialchars($currentPost['title']); ?></h1>
    <div class="post-metadata">
        Author: <?php echo htmlspecialchars($currentPost['post_author']); ?> | Date: <?php echo htmlspecialchars($currentPost['date']); ?>
    </div>
    <div class="post-content">
        <?php echo nl2br(htmlspecialchars($currentPost['content'])); ?>
    </div>
    <p><a id="back-btn" href="index.php">← Back</a></p>
</body>
</html>