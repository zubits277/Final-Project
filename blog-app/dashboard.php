<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Blog Management System</span>

        <div>
            <span class="text-white me-3">
                Welcome, <?php echo $_SESSION["username"]; ?>
            </span>

            <a href="auth/logout.php" class="btn btn-danger">
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="container mt-5">

<div class="card shadow p-4">

<h2 class="mb-4">Dashboard</h2>

<div class="d-grid gap-3">

<a href="posts/create.php" class="btn btn-primary">
➕ Create New Post
</a>

<a href="posts/view.php" class="btn btn-success">
📄 View All Posts
</a>

</div>

</div>

</div>

</body>
</html>