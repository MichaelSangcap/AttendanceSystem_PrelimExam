<?php
session_start();
require_once "classes/ExcuseLetter.php";
require_once "classes/Student.php";
require_once "classes/Database.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: index.php");
    exit;
}

$student = new Student();
$student_id = $student->getStudentIdByUser($_SESSION['user_id']);
if (!$student_id) {
    die("Student record not found.");
}

// fetch the student's course_id and year_level from DB (so hidden inputs are correct)
$conn = Database::getInstance()->getConnection();
$stmt = $conn->prepare("SELECT course_id, year_level FROM students WHERE student_id = :sid LIMIT 1");
$stmt->execute([':sid' => $student_id]);
$stu = $stmt->fetch(PDO::FETCH_ASSOC);

$course_id = $stu ? $stu['course_id'] : '';
$year_level = $stu ? $stu['year_level'] : '';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reason = trim($_POST['reason']);
    $course_id = intval($_POST['course_id']);
    $year_level = trim($_POST['year_level']);
    $attachment = null;

    if (!empty($_FILES['attachment']['name'])) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $filename = time() . "_" . basename($_FILES['attachment']['name']);
        $attachment = $uploadDir . $filename;
        move_uploaded_file($_FILES['attachment']['tmp_name'], $attachment);
    }

    $excuse = new ExcuseLetter();
    $excuse->submitLetter($student_id, $course_id, $year_level, $reason, $attachment);
    $message = "Excuse letter submitted successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Submit Excuse Letter</title>
    <a href="student_dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/excuses.css">
</head>
<body>
<div class="container mt-5">
    <h3>Submit Excuse Letter</h3>
    <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-2">
            <label>Reason</label>
            <textarea name="reason" class="form-control" placeholder="Enter your reason..." required></textarea>
        </div>

        <!-- use actual student course/year -->
        <input type="hidden" name="course_id" value="<?= htmlspecialchars($course_id) ?>">
        <input type="hidden" name="year_level" value="<?= htmlspecialchars($year_level) ?>">

        <div class="mb-2">
            <label>Attachment (optional)</label>
            <input type="file" name="attachment" class="form-control" onchange="previewFile(this,'previewImg')">
            <img id="previewImg" style="max-width:200px; margin-top:10px; display:none;">
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
