<?php
    session_start();
    $uploadDir = 'uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $connection = mysqli_connect('db.fr-pari1.bengt.wasmernet.com:10272', 'c58b871b798580007830796d31d9', '068bc58b-871b-7acb-8000-c36e103f322b', 'file_storage_database');
    if (!$connection) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $connection->query("CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(256), password VARCHAR(256))");
    $connection->query("CREATE TABLE IF NOT EXISTS files (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(256), filename VARCHAR(256) NOT NULL, isGlobal BIT(1), upload_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
    if (isset($_REQUEST["login_button"]) && $_REQUEST["login_button"] == "true") {
        $username = $_REQUEST["username"];
        $password = $_REQUEST["password"];
        $result = $connection->query("SELECT * FROM users WHERE username='$username' AND password='$password'");
        if ($result->num_rows > 0) {
            $_SESSION["username"] = $username;
            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('Invalid username or password');</script>";
        }
    }
    if (isset($_REQUEST["register_button"]) && $_REQUEST["register_button"] == "true") {
        $username = $_REQUEST["username"];
        $password = $_REQUEST["password"];
        $connection->query("INSERT INTO users (username, password) VALUES ('$username', '$password')");
        header("Location: index.php");
    }
    if (isset($_REQUEST["logout"]) && $_REQUEST["logout"] == "true") {
        session_destroy();
        header("Location: index.php");
        exit();
    }
?>