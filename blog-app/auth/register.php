<?php
include("../config/db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $check = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
        $message = "Username already exists!";
    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(username,password)
                VALUES('$username','$hashedPassword')";

        if ($conn->query($sql) === TRUE) {
            $message = "Registration Successful!";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 shadow">
    <div class="logo">👤</div>

<h2 class="text-center mb-4">User Registration</h2>

<form method="POST">

<div class="mb-3">
<label class="form-label">Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" class="btn btn-primary w-100">
Register
</button>

</form>

<?php
if($message!=""){
    echo "<div class='alert alert-info mt-3'>$message</div>";
}
?>

<br>

<a href="login.php" class="btn btn-success w-100">
Already have an account? Login
</a>

</div>

</div>

</body>
</html>