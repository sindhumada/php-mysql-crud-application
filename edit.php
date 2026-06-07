<?php

include "db.php";

$id = $_GET['id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM posts WHERE id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$post = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = mysqli_prepare(
    $conn,
    "UPDATE posts
     SET title = ?, content = ?
     WHERE id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "ssi",
    $title,
    $content,
    $id
);

if (mysqli_stmt_execute($stmt)) {

        echo "Post updated successfully";

    } else {

        echo "Error: " . mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>

<h2>Edit Post</h2>

<form method="POST">

    <input type="text"
           name="title"
           value="<?php echo $post['title']; ?>"
           required>

    <br><br>

    <textarea name="content"
              rows="5"
              cols="40"
              required><?php echo $post['content']; ?></textarea>

    <br><br>

    <button type="submit" name="update">
        Update Post
    </button>

</form>

</body>
</html>