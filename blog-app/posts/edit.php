<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/db.php");

$id = $_GET['id'];

// Fetch existing post
$sql = "SELECT * FROM posts WHERE id=$id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Post not found.");
}

$post = $result->fetch_assoc();

// Update post
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);

    $update = "UPDATE posts
               SET title='$title',
                   content='$content'
               WHERE id=$id";

    if ($conn->query($update) === TRUE) {
        header("Location: view.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow p-4">

<h2 class="mb-4">Edit Post</h2>

<form method="POST">

<div class="mb-3">
<label class="form-label">Title</label>

<input
type="text"
name="title"
class="form-control"
value="<?php echo htmlspecialchars($post['title']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">Content</label>

<textarea
name="content"
class="form-control"
rows="6"
required><?php echo htmlspecialchars($post['content']); ?></textarea>

</div>

<button class="btn btn-primary">
Update Post
</button>

<a href="view.php" class="btn btn-secondary">
Cancel
</a>

</form>

</div>

</div>

</body>
</html>