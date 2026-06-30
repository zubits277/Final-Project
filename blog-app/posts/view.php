<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/db.php");

// Search
$search = "";
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
}

// Pagination
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$start = ($page - 1) * $limit;

// Count total records
$countSql = "SELECT COUNT(*) AS total FROM posts
             WHERE title LIKE '%$search%'
             OR content LIKE '%$search%'";
$countResult = $conn->query($countSql);
$totalPosts = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalPosts / $limit);

// Fetch posts
$sql = "SELECT * FROM posts
        WHERE title LIKE '%$search%'
        OR content LIKE '%$search%'
        ORDER BY created_at DESC
        LIMIT $start,$limit";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>View Posts</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="mb-4">All Blog Posts</h2>

<form method="GET" class="mb-3">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search by title or content..."
value="<?php echo htmlspecialchars($search); ?>">

<button class="btn btn-primary">
Search
</button>

</div>

</form>

<a href="create.php" class="btn btn-success mb-3">
+ Add New Post
</a>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Title</th>
<th>Content</th>
<th>Date</th>
<th>Actions</th>
</tr>

</thead>

<tbody>

<?php
if($result->num_rows>0){

while($row=$result->fetch_assoc()){
?>

<tr>

<td><?php echo $row["id"]; ?></td>

<td><?php echo htmlspecialchars($row["title"]); ?></td>

<td><?php echo htmlspecialchars($row["content"]); ?></td>

<td><?php echo $row["created_at"]; ?></td>

<td>

<a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this post?');">
Delete
</a>

</td>

</tr>

<?php
}
}else{
echo "<tr><td colspan='5' class='text-center'>No posts found.</td></tr>";
}
?>

</tbody>

</table>

<nav>

<ul class="pagination">

<?php
for($i=1;$i<=$totalPages;$i++){
?>

<li class="page-item <?php if($i==$page) echo 'active'; ?>">

<a class="page-link"
href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
<?php echo $i; ?>
</a>

</li>

<?php
}
?>

</ul>

</nav>

<a href="../dashboard.php" class="btn btn-secondary">
Back to Dashboard
</a>

</div>

</body>
</html>