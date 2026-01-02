<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Search Students</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Search Students</h2>
    <form method="GET">
        <input type="text" name="q" class="form-control" placeholder="Search"><br>
        <button class="btn btn-success">Search</button>
    </form>
    <hr>
    <?php
    if (isset($_GET['q'])) {
        // ⚠️ Vulnerable to XSS
        $search = $_GET['q'];
        echo "<p>Results for: $search</p>"; // No sanitization

        $query = "SELECT * FROM students WHERE name LIKE '%$search%'";
        $result = mysqli_query($conn, $query);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<p>" . $row['name'] . "</p>";
        }
    }
    ?>
</body>
</html>
