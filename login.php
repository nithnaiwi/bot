<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM student WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "លេខសម្ងាត់មិនត្រឹមត្រូវ!";
        }
    } else {
        $error = "ឈ្មោះអ្នកប្រើមិនមាន!";
    }
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>ចូលប្រើប្រាស់</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Khmer OS Battambang', sans-serif;
        }
        .login-container {
            max-width: 400px;
            margin: auto;
            padding-top: 60px;
        }
        .login-card {
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .avatar {
            width: 100px;
            margin-bottom: 20px;
        }
        .btn-social {
            width: 48%;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <img src="V6kA0Tmido.gif" alt="Avatar" class="avatar">
        <h5 class="mb-3">ប្រព័ន្ធសិស្សនិស្សិត IT103</h5>

        <?php if (!empty($error)) : ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3 text-start">
                <input type="text" name="username" class="form-control" placeholder="អ៊ីមែល/ឈ្មោះអ្នកប្រើ" required>
            </div>
            <div class="mb-3 text-start">
                <input type="password" name="password" class="form-control" placeholder="លេខសម្ងាត់" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">ចូលប្រើ</button>
        </form>

        <hr class="my-4">

        <div class="d-flex justify-content-between">
            <a href="https://www.facebook.com/share/15mC33xfU9/?mibextid=wwXIfr" class="btn btn-primary btn-social"><i class="bi bi-facebook"></i> FACEBOOK</a>
            <a href="https://search.brave.com/search?q=google+maps&source=newtab" class="btn btn-danger btn-social"><i class="bi bi-google"></i> GOOGLE</a>
        </div>

        <div class="mt-4 d-flex justify-content-between">
            <a href="forgot_password.php">ភ្លេចលេខសម្ងាត់?</a>
            <a href="create_account.php">បង្កើតគណនីថ្មី</a>
            
        </div>


    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</body>
</html>