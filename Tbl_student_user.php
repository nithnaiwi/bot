<?php

// កំណត់ព័ត៌មានលម្អិតនៃការតភ្ជាប់
$servername = "localhost";
$username = "your_username";
$password = "your_password";
$dbname = "your_database_name";

// បង្កើតការតភ្ជាប់
$conn = new mysqli($servername, $username, $password, $dbname);

// ពិនិត្យមើលការតភ្ជាប់
if ($conn->connect_error) {
    die("ការតភ្ជាប់បរាជ័យ: " . $conn->connect_error);
}

// SQL query
$sql = "SELECT Id, `Full Name`, Gender, Dob, Email, Address, age FROM Tbl_student_user";
$result = $conn->query($sql);

// បង្ហាញទិន្នន័យ
if ($result->num_rows > 0) {
    echo "<table border='1'>"; // បន្ថែម border សម្រាប់ភាពងាយស្រួលមើល
    echo "<tr><th>ID</th><th>ឈ្មោះពេញ</th><th>ភេទ</th><th>ថ្ងៃខែឆ្នាំកំណើត</th><th>អ៊ីមែល</th><th>អាសយដ្ឋាន</th><th>អាយុ</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>" . htmlspecialchars($value) . "</td>"; // ការពារ XSS
        }
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "មិនមានទិន្នន័យនៅក្នុងតារាង Tbl_student_user ទេ។";
}

// បិទការតភ្ជាប់
$conn->close();

?>