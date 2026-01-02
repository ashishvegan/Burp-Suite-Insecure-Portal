<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Upload File</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Upload Student Photo</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="file" class="form-control"><br>
        <button type="submit" name="upload" class="btn btn-primary">Upload</button>
    </form>
    <hr>
    <?php
    if (isset($_POST['upload'])) {
        // ⚠️ No validation - allows PHP files
        $file = $_FILES['file']['name'];
        $tmp = $_FILES['file']['tmp_name'];
        if (!is_dir('uploads')) { mkdir('uploads', 0755); }
        move_uploaded_file($tmp, "uploads/$file");
        echo "<p style='color:green;'>File uploaded successfully: $file</p>";
    }
    ?>
</body>
</html>
