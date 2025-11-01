<?php
require_once 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("location: login.php");
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("location: index.php");
    exit;
}

$post_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

$sql = "DELETE FROM blogPost WHERE id = ? AND user_id = ?";

if ($stmt = mysqli_prepare($conn, $sql)) {
    mysqli_stmt_bind_param($stmt, "ii", $post_id, $user_id);

    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            header("location: index.php");
            exit();
        } else {
            die("Authorization Error: You do not have permission to delete this post.");
        }
    } else {
        echo "Oops! Something went wrong. Please try again later.";
    }
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>