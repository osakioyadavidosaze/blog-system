<?php include('../includes/auth.php'); ?>
<?php include('../config/db.php'); ?>

<?php
if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    if ($conn->query("INSERT INTO posts (title, content) VALUES ('$title', '$content')")) {
        header("Location: dashboard.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-body">
            <h3>Create New Post</h3>

            <form method="POST">
    <input class="form-control mb-3" type="text" name="title" placeholder="Title" required>
    <textarea class="form-control mb-3" name="content" rows="5" placeholder="Content" required></textarea>
    <button type="submit" name="submit" class="btn btn-success">Publish</button>
</form>
        </div>
    </div>
</div>

</body>
</html>