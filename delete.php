<?php

include "db.php";

$id = $_GET['id'];

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM posts WHERE id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

if (mysqli_stmt_execute($stmt)) {

    echo "Post deleted successfully";

} else {

    echo "Error: " . mysqli_error($conn);
}

?>
?>