<?php

include "db.php";

$sql = "SELECT * FROM posts ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>All Posts</title>
</head>
<body>

<h2>Blog Posts</h2>

<?php

while ($row = mysqli_fetch_assoc($result)) {

?>

    <h3><?php echo $row['title']; ?></h3>

    <p><?php echo $row['content']; ?></p>

    <small>
        Created at:
        <?php echo $row['created_at']; ?>
    </small>
    <br>

    <a href="edit.php?id=<?php echo $row['id']; ?>">
    Edit
    </a>
    |

    <a href="delete.php?id=<?php echo $row['id']; ?>">
    Delete
    </a>

    <hr>

<?php

}

?>

</body>
</html>