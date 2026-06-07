<?php

session_start();

include "db.php";

if (!isset($_SESSION['username'])) {
    die("Please login first");
}

if (isset($_POST['submit'])) {

    $title = trim($_POST['title']);
$content = trim($_POST['content']);
if (empty($title) || empty($content)) {
    die("Title and Content are required!");
}

if (strlen($title) < 5) {
    die("Title must be at least 5 characters long!");
}

if (strlen($content) < 10) {
    die("Content must be at least 10 characters long!");
}

    $stmt = mysqli_prepare(
    $conn,
    "INSERT INTO posts (title, content)
     VALUES (?, ?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "ss",
    $title,
    $content
);

if (mysqli_stmt_execute($stmt)) {

    echo "Post added successfully";

} else {

    echo "Error: " . mysqli_error($conn);
}
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
</head>
<body>

<h2>Create Blog Post</h2>

<form method="POST">

    <input type="text"
           name="title"
           placeholder="Enter Title"
           required>

    <br><br>

    <textarea name="content"
              placeholder="Enter Content"
              rows="5"
              cols="40"
              required></textarea>

    <br><br>

    <button type="submit" name="submit">
        Add Post
    </button>

</form>

</body>
</html>