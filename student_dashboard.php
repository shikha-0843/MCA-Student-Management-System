<?php
session_start();
include('config.php');

if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE student_id='$student_id'");
$student = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Student Dashboard</a>
    <div class="d-flex">
      <a href="logout.php" class="btn btn-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h3>Welcome <?php echo $student['name']; ?></h3>
    <div class="card mt-3 p-3">
        <p><strong>Email:</strong> <?php echo $student['email']; ?></p>
        <p><strong>Course:</strong> <?php echo $student['course']; ?></p>
    </div>

    <h4 class="mt-4">Attendance</h4>
    <table class="table table-bordered">
        <tr><th>Date</th><th>Status</th></tr>
        <?php
        $att = mysqli_query($conn, "SELECT * FROM attendance WHERE student_id='$student_id'");
        while($row = mysqli_fetch_assoc($att)){
            echo "<tr><td>".$row['date']."</td><td>".$row['status']."</td></tr>";
        }
        ?>
    </table>

    <h4 class="mt-4">Marks</h4>
    <table class="table table-bordered">
        <tr><th>Subject</th><th>Marks</th></tr>
        <?php
        $marks = mysqli_query($conn, "SELECT * FROM marks WHERE student_id='$student_id'");
        while($row = mysqli_fetch_assoc($marks)){
            echo "<tr><td>".$row['subject']."</td><td>".$row['marks']."</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
