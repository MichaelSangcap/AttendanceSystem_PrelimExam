<?php
session_start();
require_once "classes/Student.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: index.php");
    exit;
}

$student = new Student();
$history = $student->getAttendanceHistory($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css"> <!-- global -->
    <link rel="stylesheet" href="assets/css/student_dashboard.css"> <!-- student-specific -->
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center">
        <h2>Welcome, Student</h2>
        <a href="logout.php" class="btn btn-danger" onclick="return confirmLogout();">Logout</a>
    </div>

    <!-- File Attendance -->
    <div class="card mt-3 p-3">
        <form method="POST" action="attendance.php">
            <div class="row">
                <div class="col-md-4">
                    <select name="status" class="form-control" required>
                        <option value="Present">Present</option>
                        <option value="Late">Late</option>
                        <option value="Absent">Absent</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" name="file_attendance" class="btn btn-success w-100">File Attendance</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Attendance History -->
    <h4 class="mt-4">Attendance History</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Date</th>
                <th>Time In</th>
                <th>Status</th>
                <th>Course</th>
                <th>Year</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($history)): ?>
                <?php foreach ($history as $row): ?>
                <tr>
                    <td><?= $row['date'] ?></td>
                    <td><?= $row['time_in'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['course_name'] ?></td>
                    <td><?= $row['year_level'] ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">No records found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Excuse Letter Module -->
    <h4 class="mt-4">Excuse Letters</h4>
    <div class="mb-2">
        <a href="submit_excuse.php" class="btn btn-primary">Submit Excuse Letter</a>
        <a href="view_excuses.php" class="btn btn-info">View My Excuse Letters</a>
    </div>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>
