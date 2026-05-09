<?php include('../includes/auth.php'); ?>
<?php include('../config/db.php'); ?>

<?php
$id = $_GET['id'];
$post = $conn->query("SELECT * FROM posts WHERE id=$id")->fetch_assoc();

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $conn->query("UPDATE posts SET title='$title', content='$content' WHERE id=$id");
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-body">
            <h3>Edit Post</h3>

            <form method="POST">
    <input class="form-control mb-3" type="text" name="title" value="<?= $post['title'] ?>" required>
    <textarea class="form-control mb-3" name="content" rows="5" required><?= $post['content'] ?></textarea>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
</form>

        </div>
    </div>
</div>

</body>
</html>