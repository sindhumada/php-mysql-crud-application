<?php

include "db.php";

if (isset($_POST['register'])) {

    $username = trim($_POST['username']);
$password = trim($_POST['password']);
if (empty($username) || empty($password)) {
    die("Username and Password are required!");
}

if (strlen($username) < 3) {
    die("Username must be at least 3 characters long!");
}

if (strlen($password) < 5) {
    die("Password must be at least 5 characters long!");
}
   $hashed_password = password_hash($password, PASSWORD_DEFAULT);
   $role = "editor";
$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO users (username, password, role)
     VALUES (?, ?, ?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $username,
    $hashed_password,
    $role
);

if (mysqli_stmt_execute($stmt)) {
    echo "Registration successful";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>User Registration</h2>

<form method="POST">

    <input type="text"
           name="username"
           placeholder="Enter Username"
           required>

    <br><br>

    <input type="password"
           name="password"
           placeholder="Enter Password"
           required>

    <br><br>

    <button type="submit" name="register">
        Register
    </button>

</form>

</body>
</html>