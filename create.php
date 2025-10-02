<?php

    // Include database connection
    include "db/db_connect.php";

    $msg = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $student_no = $conn->real_escape_string($_POST['student_no']);
        $full_name = $conn->real_escape_string($_POST['full_name']);
        $course = $conn->real_escape_string($_POST['course']);
        $year_level = (int)$_POST['year_level'];

        $sql = "INSERT INTO students (student_no, full_name, course, year_level) VALUES ('$student_no', '$full_name', '$course', $year_level)";
        if ($conn->query($sql) === TRUE) {
            header("Location: index.php");
            exit();
        } else {
            $msg = "Error: " . $conn->error;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Student</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white text-center">
            <h3>Add New Student</h3>
        </div>
        <div class="card-body">
            <?php if($msg): ?>
                <div class="alert alert-danger"><?=$msg?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Student No</label>
                    <input type="text" name="student_no" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Course</label>
                    <input type="text" name="course" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Year Level</label>
                    <input type="number" name="year_level" class="form-control" required min="1">
                </div>
                <button type="submit" class="btn btn-success">Save</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
<script src="js/bootstrap.bundle.min.js"></script>
<!-- Signature -->
<footer class="text-center mt-4 mb-2 text-muted">
    Created by Wlester Neil F. Sacro
</footer>
</body>
</html>