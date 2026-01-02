<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Student Portal Login</h2>
    <form method="POST">
        <input type="text" name="username" class="form-control" placeholder="Username"><br>
        <input type="password" name="password" class="form-control" placeholder="Password"><br>
        <button type="submit" name="login" class="btn btn-primary">Login</button>
    </form>
</body>
</html>

<?php
if (isset($_POST['login'])) {
    // ⚠️ Vulnerable to SQL Injection
    $username = $_POST['username'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        setcookie("user", $username); // Insecure cookie
        header("Location: dashboard.php");
    } else {
        echo "<p style='color:red;'>Invalid login</p>";
    }
}
?>
