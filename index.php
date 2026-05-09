<?php include('../config/db.php'); ?>

<!DOCTYPE html>
<html>
<head>
    <title>My Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h1 class="text-center mb-5">📝 My Blog</h1>

    <?php
    $result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");

    while ($row = $result->fetch_assoc()) {
    ?>
        <div class="card mb-4 shadow-lg">
            <div class="card-body">
                <h3 class="card-title"><?= $row['title'] ?></h3>
                <p class="card-text"><?= $row['content'] ?></p>
                <small class="text-muted"><?= $row['created_at'] ?></small>
            </div>
        </div>
    <?php } ?>

</div>

</body>
</html>