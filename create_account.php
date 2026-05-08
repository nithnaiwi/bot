<?php
include 'db.php'; // រួមបញ្ចូលឯកសារភ្ជាប់មូលដ្ឋានទិន្នន័យរបស់អ្នក

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];
    $gmail = $_POST['gmail']; // ◄--- បន្ថែមបន្ទាត់នេះដើម្បីទទួលយកតម្លៃ gmail

    // ពិនិត្យមើលថាតើពាក្យសម្ងាត់ត្រូវគ្នាដែរឬទេ
    if ($password !== $confirm_password) {
        $error = "ពាក្យសម្ងាត់មិនត្រូវគ្នាទេ។";
    } else {
        // Hash ពាក្យសម្ងាត់មុនពេលរក្សាទុក
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // ពិនិត្យមើលថាតើឈ្មោះអ្នកប្រើប្រាស់មានរួចហើយឬនៅ
        $check_sql = "SELECT username FROM student WHERE username='$username'";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            $error = "ឈ្មោះអ្នកប្រើប្រាស់នេះមានរួចហើយ។ សូមជ្រើសរើសឈ្មោះផ្សេងទៀត។";
        } else {
            // បញ្ចូលទិន្នន័យអ្នកប្រើប្រាស់ថ្មីទៅក្នុងមូលដ្ឋានទិន្នន័យ
            // ◄--- កែសម្រួល query INSERT ដើម្បីរួមបញ្ចូល 'email'
            $insert_sql = "INSERT INTO student (username, password, role, email) VALUES ('$username', '$hashed_password', '$role', '$gmail')";

            if ($conn->query($insert_sql) === TRUE) {
                $success = "គណនីរបស់អ្នកត្រូវបានបង្កើតដោយជោគជ័យ! <a href='login.php'>ចូលប្រើ</a>";
            } else {
                $error = "មានកំហុសក្នុងការបង្កើតគណនី: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>បង្កើតគណនីថ្មី</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Khmer OS Battambang', sans-serif;
        }
        .register-container {
            max-width: 400px;
            margin: auto;
            padding-top: 60px;
        }
        .register-card {
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            text-align: center;
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-card">
        <h5 class="mb-3">បង្កើតគណនីថ្មី</h5>

        <?php if (!empty($error)) : ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php elseif (!empty($success)) : ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
        <div class="mb-3 text-start">
    <label for="username" class="form-label">ឈ្មោះអ្នកប្រើប្រាស់</label>
    <input type="text" name="username" class="form-control" id="username" placeholder="បញ្ចូលឈ្មោះអ្នកប្រើប្រាស់" required>
</div>
<div class="mb-3 text-start">
    <label for="password" class="form-label">លេខសម្ងាត់</label>
    <input type="password" name="password" class="form-control" id="password" placeholder="បញ្ចូលលេខសម្ងាត់" required>
</div>
<div class="mb-3 text-start">
    <label for="confirm_password" class="form-label">បញ្ជាក់លេខសម្ងាត់</label>
    <input type="password" name="confirm_password" class="form-control" id="confirm_password" placeholder="បញ្ជាក់លេខសម្ងាត់" required>
</div>
<div class="mb-3 text-start">
    <label for="gmail" class="form-label">Gmail</label>
    <input type="email" name="gmail" class="form-control" id="gmail" placeholder="បញ្ចូលអាសយដ្ឋាន Gmail" required>
</div>
            <div class="mb-3 text-start">
                <label for="role" class="form-label">តួនាទី</label>
                <select name="role" class="form-control" id="role">
                    <option value="student">សិស្ស</option>
                    <option value="admin">អ្នកគ្រប់គ្រង</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">បង្កើតគណនី</button>
        </form>

        <hr class="my-4">
        <p class="text-center">
            មានគណនីរួចហើយ? <a href="login.php">ចូលប្រើ</a>
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>