<?php
session_start();
require_once "classes/ExcuseLetter.php";
require_once "classes/Course.php";
require_once "classes/Database.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$excuse = new ExcuseLetter();
$courseObj = new Course();
$courses = $courseObj->getAllCourses();

$records = [];
$conn = Database::getInstance()->getConnection();

$selectedCourse = null;
$selectedYear = null;

// ✅ Default: show all
$sql = "SELECT e.excuse_id, s.full_name, c.course_name, e.year_level, e.reason, e.attachment, e.status, e.created_at
        FROM excuse_letters e
        JOIN students s ON e.student_id = s.student_id
        JOIN courses c ON e.course_id = c.course_id
        ORDER BY e.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ✅ If Show button clicked → filter by course & year
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['show'])) {
    $selectedCourse = intval($_POST['course_id']);
    $selectedYear = trim($_POST['year_level']);
    $records = $excuse->getByCourseYear($selectedCourse, $selectedYear);
}

// ✅ Approve / Reject
if (isset($_GET['approve'])) {
    $excuse->updateStatus((int)$_GET['approve'], 'Approved');
    header("Location: manage_excuses.php");
    exit;
}
if (isset($_GET['reject'])) {
    $excuse->updateStatus((int)$_GET['reject'], 'Rejected');
    header("Location: manage_excuses.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Excuse Letters</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/excuses.css">
</head>
<body>
<div class="container mt-5">
    <h3>Manage Excuse Letters</h3>
    <a href="admin_dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

    <!-- Show Form -->
    <form method="POST" class="mb-3">
        <div class="row g-2">
            <div class="col-md-5">
                <select name="course_id" class="form-control" required>
                    <option value="">-- Select Program --</option>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?= $c['course_id'] ?>"
                            <?= ($selectedCourse !== null && $selectedCourse == $c['course_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['course_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="year_level" class="form-control" required>
                    <option value="">-- Year Level --</option>
                    <?php for ($y=1;$y<=4;$y++): ?>
                        <option value="<?= $y ?>" <?= ($selectedYear !== null && $selectedYear == (string)$y) ? 'selected' : '' ?>>
                            <?= $y ?><?= $y==1 ? 'st' : ($y==2? 'nd': ($y==3? 'rd' : 'th')) ?> Year
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" name="show" class="btn btn-primary w-100">Show</button>
            </div>
        </div>
    </form>

    <!-- Results Table -->
    <?php if (!empty($records)): ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Student</th>
                <th>Course</th>
                <th>Year</th>
                <th>Reason</th>
                <th>Attachment</th>
                <th>Status</th>
                <th>Submitted</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($records as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['full_name']) ?></td>
                <td><?= htmlspecialchars($r['course_name']) ?></td>
                <td><?= htmlspecialchars($r['year_level']) ?></td>
                <td><?= htmlspecialchars($r['reason']) ?></td>
                <td>
                    <?php if (!empty($r['attachment'])): ?>
                        <a href="<?= htmlspecialchars($r['attachment']) ?>" target="_blank" class="btn btn-info btn-sm">View</a>
                    <?php else: ?>
                        No File
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($r['status'] == "Approved"): ?>
                        <span class="badge bg-success">Approved</span>
                    <?php elseif ($r['status'] == "Rejected"): ?>
                        <span class="badge bg-danger">Rejected</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Pending</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($r['created_at']) ?></td>
                <td>
                    <a href="manage_excuses.php?approve=<?= $r['excuse_id'] ?>"
                       onclick="return confirm('Approve this excuse letter?')"
                       class="btn btn-success btn-sm">Approve</a>
                    <a href="manage_excuses.php?reject=<?= $r['excuse_id'] ?>"
                       onclick="return confirm('Reject this excuse letter?')"
                       class="btn btn-danger btn-sm">Reject</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <div class="alert alert-info">No excuse letters found.</div>
    <?php endif; ?>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>
