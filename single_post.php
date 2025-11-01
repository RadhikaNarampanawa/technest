<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

if (!isset($_GET['id']) || empty($_GET['id'])) { header("location: index.php"); exit(); }
$post_id = intval($_GET['id']);
$sql = "SELECT bp.id, bp.title, bp.content, bp.created_at, bp.user_id, u.username 
        FROM blogPost bp JOIN users u ON bp.user_id = u.id WHERE bp.id = ?";
if ($stmt = mysqli_prepare($conn, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $post_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($result) == 1) { $post = mysqli_fetch_assoc($result); } else { header("location: index.php"); exit(); }
    mysqli_stmt_close($stmt);
}
?>
<div class="single-post">
    <h1><?php echo htmlspecialchars($post['title']); ?></h1>
    <p class="post-meta">By <?php echo htmlspecialchars($post['username']); ?> on <?php echo date('F j, Y', strtotime($post['created_at'])); ?></p>
    <div class="post-content">
        <?php
            require_once 'Parsedown.php';
            $Parsedown = new Parsedown();
            echo $Parsedown->text($post['content']);
        ?>
    </div>
    <?php
    if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['user_id']) {
        echo "<div class='post-actions'>";
        echo "<a href='edit_post.php?id=" . $post['id'] . "' class='btn'>Edit Post</a>";
        echo "<a href='delete_post.php?id=" . $post['id'] . "' class='btn btn-danger' onclick='return confirm(\"Are you sure?\");'>Delete Post</a>";
        echo "</div>";
    }
    ?>
</div>
<?php include 'includes/footer.php'; ?>