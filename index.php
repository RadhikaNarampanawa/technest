<?php include 'includes/header.php'; ?>

<h1 data-aos="fade-down">Latest Blog Posts</h1>

<div class="blog-list">
    <?php
    $sql = "SELECT bp.id, bp.title, bp.content, bp.created_at, u.username 
            FROM blogPost bp 
            JOIN users u ON bp.user_id = u.id 
            ORDER BY bp.created_at DESC";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $delay = 0;
        while($row = mysqli_fetch_assoc($result)) {
            echo "<div class='blog-post-summary' data-aos='fade-up' data-aos-delay='" . $delay . "'>";
            echo "<h2><a href='single_post.php?id=" . $row['id'] . "'>" . htmlspecialchars($row['title']) . "</a></h2>";
            echo "<p class='post-meta'>By " . htmlspecialchars($row['username']) . " on " . date('F j, Y', strtotime($row['created_at'])) . "</p>";
            echo "<p>" . substr(strip_tags($row['content']), 0, 200) . "...</p>";
            echo "<a href='single_post.php?id=" . $row['id'] . "' class='btn btn-read-more'>Read More</a>";
            echo "</div>";
            $delay += 100;
        }
    } else {
        echo "<p>No blog posts found yet. Be the first to create one!</p>";
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>