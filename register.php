<!-- ឯកសារឈ្មោះ: register.php -->
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>ចុះឈ្មោះ</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-lg shadow-md p-8 w-full max-w-md">
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">ចុះឈ្មោះ</h2>
        <?php
        include 'db.php';

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = $_POST['username'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role = $_POST['role'];

            $sql = "INSERT INTO student (username, password, role)
                    VALUES ('$username', '$password', '$role')";

            if ($conn->query($sql) === TRUE) {
                echo "<p class='text-green-500 text-sm mt-4'>ចុះឈ្មោះជោគជ័យ! <a class='text-blue-500' href='login.php'>ចូលប្រើ</a></p>";
            } else {
                echo "<p class='text-red-500 text-sm mt-4'>កំហុស: " . $conn->error . "</p>";
            }
        }
        ?>
        <form method="POST" class="space-y-4">
            <div>
                <label for="username" class="block text-gray-700 text-sm font-bold mb-2">ឈ្មោះអ្នកប្រើប្រាស់</label>
                <input type="text" name="username" id="username" placeholder="ឈ្មោះអ្នកប្រើប្រាស់" required
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div>
                <label for="password" class="block text-gray-700 text-sm font-bold mb-2">ពាក្យសម្ងាត់</label>
                <input type="password" name="password" id="password" placeholder="ពាក្យសម្ងាត់" required
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div>
                <label for="role" class="block text-gray-700 text-sm font-bold mb-2">តួនាទី</label>
                <select name="role" id="role" required
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="student">សិស្ស</option>
                    <option value="admin">អ្នកគ្រប់គ្រង</option>
                </select>
            </div>
            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full">ចុះឈ្មោះ</button>
        </form>
        <p class="text-sm mt-4 text-center">
            មានគណនីរួចហើយ?
            <a href="login.php" class="text-blue-500 hover:underline">ចូលប្រើ</a>
        </p>
    </div>
</body>
</html>
