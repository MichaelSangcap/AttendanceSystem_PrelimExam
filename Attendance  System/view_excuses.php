<?php
session_start();
require_once "classes/ExcuseLetter.php";
require_once "classes/Student.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: index.php");
    exit;
}

$student = new Student();
$student_id = $student->getStudentIdByUser($_SESSION['user_id']);

$excuse = new ExcuseLetter();
$letters = $excuse->getStudentLetters($student_id);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Excuse Letters</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/excuses.css">
</head>
<body>
<div class="container mt-5">
    <h3>My Excuse Letters</h3>
    <a href="student_dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Reason</th>
                <th>Attachment</th>
                <th>Status</th>
                <th>Submitted</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($letters)): ?>
                <?php foreach ($letters as $l): ?>
                <tr>
                    <td><?= htmlspecialchars($l['reason']) ?></td>
                    <td>
                        <?php if ($l['attachment']): ?>
                            <a href="<?= $l['attachment'] ?>" target="_blank" class="btn btn-info btn-sm">View</a>
                        <?php else: ?>
                            No File
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($l['status'] == "Approved"): ?>
                            <span class="badge bg-success">Approved</span>
                        <?php elseif ($l['status'] == "Rejected"): ?>
                            <span class="badge bg-danger">Rejected</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">Pending</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $l['created_at'] ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4">No excuse letters submitted yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>
