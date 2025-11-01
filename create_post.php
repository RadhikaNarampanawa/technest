<?php
require_once 'includes/config.php';

if (!isset($_SESSION["user_id"])) {
    header("location: login.php");
    exit;
}

$title = $content = '';
$errors = [];
$image_markdown = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $user_id = $_SESSION['user_id'];

    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $target_dir = "uploads/";
        $unique_name = uniqid() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $unique_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check === false) {
            $errors['image'] = "File is not an image.";
        }

        if ($_FILES["image"]["size"] > 5000000) {
            $errors['image'] = "Sorry, your file is too large.";
        }

        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            $errors['image'] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        }

        if (empty($errors['image'])) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_markdown = "![Image](" . $target_file . ")";
            } else {
                $errors['image'] = "Sorry, there was an error uploading your file.";
            }
        }
    }

    if (!empty($image_markdown)) {
        $content .= "\n\n" . $image_markdown;
    }

    if (empty($title)) { $errors['title'] = "Title is required."; }
    if (empty($content)) { $errors['content'] = "Content is required."; }

    if (empty($errors)) {
        $sql = "INSERT INTO blogPost (user_id, title, content) VALUES (?, ?, ?)";
        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "iss", $user_id, $title, $content);
            
            if (mysqli_stmt_execute($stmt)) {
                header("location: index.php");
                exit();
            } else {
                echo "Error: Could not execute the query.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="form-container">
    <h2>Create New Post</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>">
            <span class="error"><?php echo $errors['title'] ?? ''; ?></span>
        </div>

        <div class="form-group">
            <label>Content</label>
            <textarea name="content" id="markdown-editor"><?php echo htmlspecialchars($content); ?></textarea>
            <span class="error"><?php echo $errors['content'] ?? ''; ?></span>
        </div>

        <div class="form-group">
            <label>Upload an Image (Optional)</label>
            <input type="file" name="image">
            <span class="error"><?php echo $errors['image'] ?? ''; ?></span>
        </div>
        
        <div class="form-group">
            <input type="submit" class="btn" value="Publish Post">
        </div>
    </form>
</div>

<script>
    const easyMDE = new EasyMDE({element: document.getElementById('markdown-editor'), spellChecker: false});
</script>

<?php include 'includes/footer.php'; ?>