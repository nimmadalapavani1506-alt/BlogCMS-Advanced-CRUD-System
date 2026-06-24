```php
<?php
session_start();
include 'dp.php';

if(!isset($_SESSION['username']))
{
    header("Location: login.php");
    exit();
}

$search = isset($_GET['search']) ?
mysqli_real_escape_string($conn,$_GET['search']) : '';

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

if($search != '')
{
    $query = "SELECT * FROM posts
              WHERE title LIKE '%$search%'
              OR content LIKE '%$search%'
              ORDER BY id DESC
              LIMIT $start,$limit";

    $count_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM posts
     WHERE title LIKE '%$search%'
     OR content LIKE '%$search%'");
}
else
{
    $query = "SELECT * FROM posts
              ORDER BY id DESC
              LIMIT $start,$limit";

    $count_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM posts");
}

$result = mysqli_query($conn,$query);

$total_row = mysqli_fetch_assoc($count_query);
$total_pages = ceil($total_row['total']/$limit);
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard | BlogCMS</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    background:
    linear-gradient(rgba(0,0,0,.4),rgba(0,0,0,.4)),
    url('https://images.unsplash.com/photo-1499750310107-5fef28a66643');
    background-size:cover;
    background-position:center;
    padding:30px;
}

.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 40px;
    background:rgba(255,255,255,.15);
    backdrop-filter:blur(10px);
    border-radius:15px;
    margin-bottom:25px;
}

.logo{
    color:white;
    font-size:30px;
    font-weight:700;
}

.logout-btn{
    text-decoration:none;
    background:#ef4444;
    color:white;
    padding:12px 20px;
    border-radius:8px;
    font-weight:600;
}

.welcome{
    background:rgba(255,255,255,.15);
    backdrop-filter:blur(10px);
    padding:35px;
    border-radius:20px;
    color:white;
    margin-bottom:25px;
}

.welcome h1{
    margin-bottom:15px;
}

.add-btn{
    display:inline-block;
    text-decoration:none;
    background:#14b8a6;
    color:white;
    padding:12px 20px;
    border-radius:8px;
    margin-top:10px;
    font-weight:600;
}

.table-box{
    background:rgba(255,255,255,.15);
    backdrop-filter:blur(10px);
    border-radius:20px;
    padding:25px;
}

.table-box h2{
    color:white;
    margin-bottom:20px;
}

.search-form{
    display:flex;
    justify-content:center;
    gap:10px;
    margin-bottom:20px;
}

.search-form input{
    width:350px;
    padding:12px;
    border:none;
    border-radius:8px;
}

.search-form button{
    padding:12px 20px;
    border:none;
    border-radius:8px;
    background:#14b8a6;
    color:white;
    cursor:pointer;
    font-weight:600;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:15px;
    overflow:hidden;
}

th{
    background:#14b8a6;
    color:white;
    padding:15px;
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f1f5f9;
}

.edit{
    color:#2563eb;
    text-decoration:none;
    font-weight:600;
}

.delete{
    color:#ef4444;
    text-decoration:none;
    font-weight:600;
}

.pagination{
    text-align:center;
    margin-top:25px;
}

.pagination a{
    display:inline-block;
    background:#14b8a6;
    color:white;
    text-decoration:none;
    padding:10px 15px;
    margin:5px;
    border-radius:8px;
}

.pagination a:hover{
    background:#0f766e;
}

</style>

</head>
<body>

<div class="navbar">

    <div class="logo">
        📝 BlogCMS
    </div>

    <a href="logout.php" class="logout-btn">
        Logout
    </a>

</div>

<div class="welcome">

    <h1>
        Welcome,
        <?php echo $_SESSION['username']; ?> 👋
    </h1>

    <p>
        Manage your blog posts easily from your dashboard.
    </p>

    <a href="create.php" class="add-btn">
        ➕ Add New Post
    </a>

</div>

<div class="table-box">

    <h2>📚 All Blog Posts</h2>

    <form method="GET" class="search-form">

        <input
        type="text"
        name="search"
        placeholder="Search blog posts..."
        value="<?php echo $search; ?>">

        <button type="submit">
            🔍 Search
        </button>

    </form>

    <table>

        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Content</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php while($row=mysqli_fetch_assoc($result)) { ?>

        <tr>

            <td><?php echo $row['id']; ?></td>

            <td><?php echo $row['title']; ?></td>

            <td><?php echo substr($row['content'],0,80); ?>...</td>

            <td><?php echo $row['created_at']; ?></td>

            <td>

                <a class="edit"
                href="edit.php?id=<?php echo $row['id']; ?>">
                Edit
                </a>

                |

                <a class="delete"
                href="delete.php?id=<?php echo $row['id']; ?>">
                Delete
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

    <div class="pagination">

    <?php
    for($i=1;$i<=$total_pages;$i++){
    ?>

    <a href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>">
        <?php echo $i; ?>
    </a>

    <?php
    }
    ?>

    </div>

</div>

</body>
</html>
```
