<?php
include "config.php";
if (isset($_REQUEST["download"])) {
    $file = $_REQUEST["download"];
    $filePath = $uploadDir . '/' . $file;
    if (file_exists($filePath)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit();
    } else {
        echo "<script>alert('File not found.');</script>";
    }
}
if (isset($_REQUEST["delete"])) {
    $file = $_REQUEST["delete"];
    $filePath = $uploadDir . '/' . $file;
    if (file_exists($filePath)) {
        unlink($filePath);
        $username = $_SESSION["username"];
        $connection->query("DELETE FROM files WHERE username='$username' AND filename='$file'");
        header("Location: index.php");
    } else {
        echo "<script>alert('File not found.');</script>";
    }
}
if (isset($_FILES["fileToUpload"])) {
    if (!isset($_SESSION["username"])) {
        header("Location: index.php");
        exit();
    }
    $targetFile = $uploadDir . '/' . basename($_FILES["fileToUpload"]["name"]);
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $targetFile)) {
        $username = $_SESSION["username"];
        $filename = basename($_FILES["fileToUpload"]["name"]);
        $isGlobalFile = isset($_POST["isGlobalFile"]) ? 1 : 0;
        $connection->query("INSERT INTO files (username, filename, isGlobal) VALUES ('$username', '$filename', $isGlobalFile)");
        header("Location: index.php");
    } else {
        echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
    }
}
?>
<html>

<head>
    <title>File Storage</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</head>

<body data-bs-theme="dark">
    <div class="container mt-5">
        <header class="d-flex justify-content-between align-items-center">
            <h1 class="mb-4">File Storage</h1>
            <?php if (isset($_SESSION["username"]))
                echo "<a href = \"index.php?logout=true\" class = \"btn btn-danger mb-4\">Log Out</a>"; ?>
        </header>
        <?php if (isset($_SESSION["username"])) { ?>
            <form action="index.php" method="post" enctype="multipart/form-data" class="mb-4">
                <div class="mb-3">
                    <input type="file" name="fileToUpload" class="form-control" required>
                </div>
                <div class="mb-3 d-flex align-items-center">
                    <input type="checkbox" class="form-check-input" id="isGlobalFile" name="isGlobalFile">
                    <label class="form-check-label" for="isGlobalFile">Make File Global</label>
                </div>
                <button type="submit" class="btn btn-primary">Upload File</button>
            </form>
            <h2 class="mb-4">Uploaded Files</h2>
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th scope="col">Filename</th>
                        <th scope="col">Size (bytes)</th>
                        <th scope="col">Uploaded By</th>
                        <th scope="col">Uploaded On</th>
                        <th scope="col">Is Global</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $username = $_SESSION["username"];
                    $files = $connection->query("SELECT username, filename, upload_time FROM files WHERE username = '$username' OR isGlobal = 1 ORDER BY id DESC");
                    while ($file = $files->fetch_assoc()) {
                        $filename = $file["filename"];
                        $filePath = $uploadDir . '/' . $filename;
                        $fileSize = filesize($filePath);
                        $fileusername = $file["username"];
                        $uploadtime = $file["upload_time"];
                        $ifGlobalFile = ($file["username"] == $username) ? "No" : "Yes";
                        echo "<tr><td>$filename</td><td>$fileSize</td><td>$fileusername</td><td>$uploadtime</td><td>$isGlobalFile</td><td><a href='index.php?download=$filename' class='btn btn-success btn-sm'>Download</a>";
                        if ($fileusername == $username) echo "<a href='index.php?delete=$filename' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure you want to delete this file?');\">Delete</a>";
                        echo "</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        <?php } else { ?>
            <div class="alert alert-warning" role="alert">
                Please <button class="btn alert-link" data-bs-toggle="modal" data-bs-target="#loginModal">log in</button> to
                upload and manage your files.
            </div>
        <?php } ?>
    </div>
    <div class="modal" id="loginModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="index.php" method="post">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <input type="hidden" name="login_button" value="true">
                        <button type="submit" class="btn btn-primary">Log In</button>
                    </form>
                </div>
                <div class="modal-footer">
                    <span>Don't have an account? <button class="btn btn-link" data-bs-target="#registerModal"
                            data-bs-toggle="modal">Register here</button></span>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="registerModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Register</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="index.php" method="post">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <input type="hidden" name="register_button" value="true">
                        <button type="submit" class="btn btn-primary">Register</button>
                    </form>
                </div>
                <div class="modal-footer">
                    <span>Already have an account? <button class="btn btn-link" data-bs-target="#loginModal"
                            data-bs-toggle="modal">Log in here</button></span>
                </div>
            </div>
        </div>
    </div>
    <footer>
        <div class="container mt-5">
            <p class="text-center text-muted">&copy; File Storage App<br>Made by Aaditya Parashar</p>
        </div>
    </footer>
</body>

</html>