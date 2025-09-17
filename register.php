<?php
session_start();
require "config.php";

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $pass = md5($_POST['pass']);
    $role = $_POST['role'];

    // Cek apakah username sudah ada
    $check = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
        header("Location: register.php?msg=exists");
        exit;
    } else {
        $insert = "INSERT INTO users (username, pass, role) VALUES ('$username', '$pass', '$role')";
        if ($conn->query($insert) === TRUE) {

            // login otomatis
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;
            $_SESSION['status'] = "y";

            // redirect sesuai role
            header("Location: index.php");
            exit;
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>REGISTER</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>

<!-- pesan -->
<?php 
if (isset($_GET['msg']) && $_GET['msg'] == "exists") {
?>
<div class="alert alert-danger text-center">
    Username sudah terdaftar. Silakan pakai yang lain.
</div>
<?php } ?>

<div class="container-fluid" style="margin-top:150px">
    <div class="row">
        <div class="col-lg-4 offset-lg-4">
            <form method="POST">
                <div class="card border-dark">
                    <div class="card-header bg-primary text-light border-dark">
                        <strong>FORM REGISTRASI</strong>
                    </div>
                    <div class="card-body border">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="pass" class="form-control" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" class="form-control" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin">Admin</option>
                                <option value="pasien">Pasien</option>
                            </select>
                        </div>
                        <input type="submit" name="submit" class="btn btn-primary btn-block" value="Daftar">
                        <div class="text-center mt-3">
                            <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="assets/js/jquery-3.7.0.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
</body>
</html>