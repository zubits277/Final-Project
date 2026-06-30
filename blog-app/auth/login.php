<?php
session_start();
include("../config/db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            $_SESSION["username"] = $user["username"];

            header("Location: ../dashboard.php");
            exit();

        } else {
            $message = "Incorrect Password!";
        }

    } else {
        $message = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="..style.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow p-4">
<div class="logo">🔐</div>
<h2 class="text-center mb-4">User Login</h2>

<form method="POST">

<div class="mb-3">
<label class="form-label">Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-primary w-100">
Login
</button>

</form>

<?php
if($message!=""){
    echo "<div class='alert alert-danger mt-3'>$message</div>";
}
?>

<br>

<a href="register.php" class="btn btn-success w-100">
Create New Account
</a>

</div>

</div>

</body>
</html>