<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);

    $sql = "INSERT INTO posts (title, content)
            VALUES ('$title', '$content')";

    if ($conn->query($sql) === TRUE) {
        $message = "Post added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow p-4">

<h2 class="text-center mb-4">Create New Post</h2>

<?php
if($message!=""){
    echo "<div class='alert alert-success'>$message</div>";
}
?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Post Title</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Post Content</label>
<textarea name="content" rows="6" class="form-control" required></textarea>
</div>

<button type="submit" class="btn btn-primary">
Add Post
</button>

<a href="../dashboard.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</div>

</body>
</html>