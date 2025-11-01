<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechNest</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <link rel="stylesheet" href="https://unpkg.com/easymde/dist/easymde.min.css">

    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
        <div class="container">
            <a href="index.php" class="logo">TechNest</a>
            
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>

                    <?php if (isset($_SESSION['user_id'])): ?>

                        <li><a href="create_post.php">Create New Post</a></li>
                        <li><a href="logout.php">Logout</a></li>

                    <?php else: ?>

                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>

                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">