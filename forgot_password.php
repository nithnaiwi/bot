<?php
include 'db.php'; // រួមបញ្ចូលឯកសារភ្ជាប់មូលដ្ឋានទិន្នន័យរបស់អ្នក

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // 1. ពិនិត្យមើលថាតើអ៊ីមែលដែលបានផ្តល់ឱ្យមាននៅក្នុងមូលដ្ឋានទិន្នន័យដែរឬទេ
    $sql = "SELECT * FROM student WHERE username='$email'"; // សន្មតថា 'username' រក្សាទុកអ៊ីមែល
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $user_id = $row['id']; // សន្មតថាអ្នកមានជួរឈរ ID អ្នកប្រើប្រាស់

        // 2. បង្កើតលេខសម្ងាត់កំណត់ឡើងវិញតែមួយគត់ (token)
        $token = bin2hex(random_bytes(32));
        $expiry = date("Y-m-d H:i:s", time() + (60 * 30)); // token ផុតសុពលភាពក្នុងរយៈពេល 30 នាទី

        // 3. រក្សាទុក token នៅក្នុងមូលដ្ឋានទិន្នន័យដែលភ្ជាប់ជាមួយអ្នកប្រើប្រាស់
        $update_sql = "UPDATE student SET reset_token='$token', reset_expiry='$expiry' WHERE id='$user_id'";
        if ($conn->query($update_sql) === TRUE) {
            // 4. ផ្ញើអ៊ីមែលទៅអ្នកប្រើប្រាស់ជាមួយនឹងតំណភ្ជាប់ដែលមាន token កំណត់ឡើងវិញ
            $reset_link = "http://yourdomain.com/reset_password.php?token=$token&email=$email"; // ជំនួសដោយដែន និងទំព័រកំណត់លេខសម្ងាត់ថ្មីពិតប្រាកដរបស់អ្នក

            $to = $email;
            $subject = "ស្នើសុំកំណត់លេខសម្ងាត់ថ្មី";
            $message = "ជំរាបសួរ,\n\nអ្នកបានស្នើសុំកំណត់លេខសម្ងាត់ថ្មីសម្រាប់គណនីរបស់អ្នក។\n\nសូមចុចលើតំណភ្ជាប់ខាងក្រោមដើម្បីកំណត់លេខសម្ងាត់ថ្មី៖\n\n" . $reset_link . "\n\nតំណភ្ជាប់នេះនឹងផុតសុពលភាពក្នុងរយៈពេល 30 នាទី។\n\nប្រសិនបើអ្នកមិនបានស្នើសុំការកំណត់លេខសម្ងាត់ថ្មីទេ សូមមិនអើពើនឹងអ៊ីមែលនេះ។\n\nសូមអរគុណ,\nប្រព័ន្ធសិស្សនិស្សិត TVET";
            $headers = "From: noreply@yourdomain.com"; // ជំនួសដោយអ៊ីមែលអ្នកផ្ញើរបស់អ្នក

            // នៅក្នុងកម្មវិធីពិតប្រាកដ អ្នកនឹងប្រើបណ្ណាល័យផ្ញើអ៊ីមែលត្រឹមត្រូវ
            // សម្រាប់ឧទាហរណ៍នេះ យើងគ្រាន់តែបង្ហាញសារជោគជ័យដែលបង្ហាញថាអ៊ីមែលត្រូវបានផ្ញើ
            // mail($to, $subject, $message, $headers);

            $success = "តំណភ្ជាប់សម្រាប់កំណត់លេខសម្ងាត់ថ្មីត្រូវបានផ្ញើទៅកាន់អ៊ីមែលរបស់អ្នក។ សូមពិនិត្យមើលប្រអប់សាររបស់អ្នក។";
        } else {
            $error = "មានកំហុសក្នុងការរក្សាទុក token កំណត់ឡើងវិញទៅក្នុងមូលដ្ឋានទិន្នន័យ: " . $conn->error;
        }
    } else {
        $error = "អាសយដ្ឋានអ៊ីមែលនេះមិនត្រូវបានរកឃើញទេ។";
    }
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>ភ្លេចលេខសម្ងាត់</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Khmer OS Battambang', sans-serif;
        }
        .forgot-password-container {
            max-width: 400px;
            margin: auto;
            padding-top: 60px;
        }
        .forgot-password-card {
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            text-align: center;
        }
    </style>
</head>
<body>

<div class="forgot-password-container">
    <div class="forgot-password-card">
        <h5 class="mb-3">ភ្លេចលេខសម្ងាត់</h5>
        <p class="mb-3">បញ្ចូលអ៊ីមែលរបស់អ្នកដើម្បីកំណត់លេខសម្ងាត់ថ្មី។</p>

        <?php if (!empty($error)) : ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php elseif (!empty($success)) : ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3 text-start">
                <label for="email" class="form-label">អ៊ីមែល</label>
                <input type="email" name="email" class="form-control" id="email" placeholder="អ៊ីមែលរបស់អ្នក" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">ផ្ញើសំណើកំណត់លេខសម្ងាត់</button>
        </form>

        <hr class="my-4">
        <p class="text-center">
            ត្រលប់ទៅ <a href="login.php">ចូលប្រើ</a> វិញ
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>