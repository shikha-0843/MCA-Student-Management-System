<?php
session_start();
include('config.php');

if(isset($_POST['login'])){
    $student_id = $_POST['student_id'];

    $query = "SELECT * FROM students WHERE student_id='$student_id'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $student = mysqli_fetch_assoc($result);
        $_SESSION['student_id'] = $student['student_id'];
        header("Location: student_dashboard.php");
    } else {
        $error = "Invalid Student ID";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5 bg-white p-4 shadow rounded">
            <h3 class="text-center mb-4">Student Login</h3>
            <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Student ID</label>
                    <input type="number" name="student_id" class="form-control" required>
                </div>
                <div class="d-grid">
                    <input type="submit" name="login" class="btn btn-primary" value="Login">
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
