<?php

session_start();

include "db.php";

echo "<h3>Welcome, " . $_SESSION['username'] . "</h3>";
echo "<h4>Role: " . $_SESSION['role'] . "</h4>";

if ($_SESSION['role'] == 'admin') {
    echo "<h4 style='color:red;'>Admin Access</h4>";
} else {
    echo "<h4 style='color:green;'>Editor Access</h4>";
}



include "db.php";
$posts_per_page = 3;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$start = ($page - 1) * $posts_per_page;
if(isset($_GET['search']))
{
    $search = $_GET['search'];

    $sql = "SELECT * FROM posts
            WHERE title LIKE '%$search%'
            OR content LIKE '%$search%'
            ORDER BY created_at DESC";
}
else
{
   $sql = "SELECT * FROM posts
        ORDER BY created_at DESC
        LIMIT $start, $posts_per_page";
}

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>All Posts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Blog Posts</h2>
<a href="create.php" class="create-btn">
    ➕ Create New Post
</a>

<br><br>
<form method="GET">

    <input type="text"
           name="search"
           placeholder="Search posts">

    <button type="submit">
        Search
    </button>

</form>

<br>
<?php

while ($row = mysqli_fetch_assoc($result)) {

?>

<div class="post">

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

</div>

<?php

}

?>
<?php

$count_query = "SELECT COUNT(*) as total FROM posts";

$count_result = mysqli_query($conn, $count_query);

$total_posts = mysqli_fetch_assoc($count_result)['total'];

$total_pages = ceil($total_posts / $posts_per_page);

echo "<br><br>";

for($i = 1; $i <= $total_pages; $i++)
{
    echo "<a href='index.php?page=$i'>$i</a> ";
}

?>
</body>
</html>