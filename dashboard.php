<?php include 'db.php'; ?>
<?php
$username = isset($_COOKIE['user']) ? $_COOKIE['user'] : 'Guest';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Welcome, <?php echo htmlspecialchars($username); ?></h2>
    <p><a href="search.php" class="btn btn-info">Search Students</a>
       <a href="upload.php" class="btn btn-secondary">Upload Photo</a></p>
    <hr>
    <h4>Cookies</h4>
    <pre><?php print_r($_COOKIE); ?></pre>
</body>
</html>
