<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// ទាញយកចំនួនសិស្សសរុប
$sql_student_count = "SELECT COUNT(*) AS total_students FROM Tbl_student_user WHERE role = 'student'";
$result_student_count = $conn->query($sql_student_count);
$total_students = 0; // កំណត់តម្លៃ default

if ($result_student_count) {
    $row_student_count = $result_student_count->fetch_assoc();
    if ($row_student_count) {
        $total_students = $row_student_count['total_students'];
    } else {
        echo "Error fetching student count.";
    }
} else {
    echo "Database error (student count): " . $conn->error;
}

// ទាញយកចំនួនអាណាព្យាបាលសរុប (ប្រសិនបើមានតួនាទីនេះ)
$sql_parent_count = "SELECT COUNT(*) AS total_parents FROM Tbl_student_user WHERE role = 'parent'";
$result_parent_count = $conn->query($sql_parent_count);
$total_parents = 0;

if ($result_parent_count) {
    $row_parent_count = $result_parent_count->fetch_assoc();
    if ($row_parent_count) {
        $total_parents = $row_parent_count['total_parents'];
    } else {
        echo "Error fetching parent count.";
    }
} else {
    echo "Database error (parent count): " . $conn->error;
}

// ទាញយកចំនួនគ្រូបង្រៀនសរុប
$sql_teacher_count = "SELECT COUNT(*) AS total_teachers FROM Tbl_student_user WHERE role = 'teacher'";
$result_teacher_count = $conn->query($sql_teacher_count);
$total_teachers = 0;

if ($result_teacher_count) {
    $row_teacher_count = $result_teacher_count->fetch_assoc();
    if ($row_teacher_count) {
        $total_teachers = $row_teacher_count['total_teachers'];
    } else {
        echo "Error fetching teacher count.";
    }
} else {
    echo "Database error (teacher count): " . $conn->error;
}

// ... ទាញយកទិន្នន័យផ្សេងទៀតដែលអ្នកត្រូវការ ...

?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="dashboard.css"> </head>
<body>

<div class="container-fluid">
    <div class="row">
        <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
            <div class="position-sticky">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            សិស្ស
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            អាណាព្យាបាល
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            គ្រូបង្រៀន
                        </a>
                    </li>
                    </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="card bg-primary text-white mb-3">
                        <div class="card-body">
                            <h5 class="card-title"><?= $total_students ?></h5>
                            <p class="card-text">សិស្ស</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white mb-3">
                        <div class="card-body">
                            <h5 class="card-title"><?= $total_parents ?></h5>
                            <p class="card-text">អាណាព្យាបាល</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white mb-3">
                        <div class="card-body">
                            <h5 class="card-title"><?= $total_teachers ?></h5>
                            <p class="card-text">គ្រូបង្រៀន</p>
                        </div>
                    </div>
                </div>
                </div>

            <canvas id="incomeExpenseChart"></canvas>

            <h2>វត្តមានសិស្សថ្ងៃនេះ</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>ឈ្មោះសិស្ស</th>
                        <th>ស្ថានភាព</th>
                    </tr>
                </thead>
                <tbody>
                    </tbody>
            </table>

        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // កូដ JavaScript សម្រាប់បង្កើតក្រាហ្វិក
  const incomeExpenseChart = new Chart(document.getElementById('incomeExpenseChart'), {
    type: 'line',
    data: {
      labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
      datasets: [{
        label: 'ចំណូល',
        data: [5000000, 1500000, 2000000, 1800000, 1200000, 900000, 1000000, 1100000, 1300000, 1500000, 1700000, 1900000],
        borderColor: 'blue',
        fill: true
      }, {
        label: 'ចំណាយ',
        data: [2000000, 1800000, 1000000, 1500000, 800000, 700000, 600000, 700000, 900000, 1100000, 1300000, 1500000],
        borderColor: 'red',
        fill: true
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
</script>
</body>
</html>