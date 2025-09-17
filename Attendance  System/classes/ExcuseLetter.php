<?php
// classes/ExcuseLetter.php
require_once "Database.php";

class ExcuseLetter {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    /**
     * Normalize year level (e.g., "4th Year", "4th", "4") → "4"
     */
    private function normalizeYear($year) {
        $normalized = preg_replace('/\D+/', '', (string)$year); // keep only digits
        return $normalized !== '' ? $normalized : null;
    }

    /**
     * Submit an excuse letter
     */
    public function submitLetter($student_id, $course_id, $year_level, $reason, $attachment = null) {
        $year_level = $this->normalizeYear($year_level);
        if (!$year_level) {
            return false; // invalid year
        }

        $sql = "INSERT INTO excuse_letters (student_id, course_id, year_level, reason, attachment)
                VALUES (:student_id, :course_id, :year_level, :reason, :attachment)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':student_id' => $student_id,
            ':course_id'  => $course_id,
            ':year_level' => $year_level,
            ':reason'     => $reason,
            ':attachment' => $attachment
        ]);
        return true;
    }

    /**
     * Get all excuse letters of a student
     */
    public function getStudentLetters($student_id) {
        $sql = "SELECT * FROM excuse_letters WHERE student_id = :student_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':student_id' => $student_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get all excuse letters by course + year
     */
    public function getByCourseYear($course_id, $year_level) {
        $year_level = $this->normalizeYear($year_level);
        if (!$year_level) {
            return [];
        }

        $sql = "SELECT e.excuse_id, s.full_name, c.course_name, e.year_level, 
                       e.reason, e.attachment, e.status, e.created_at
                FROM excuse_letters e
                JOIN students s ON e.student_id = s.student_id
                JOIN courses c ON e.course_id = c.course_id
                WHERE e.course_id = :course_id AND e.year_level = :year_level
                ORDER BY e.created_at DESC";
        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(':course_id', (int)$course_id, PDO::PARAM_INT);
        $stmt->bindValue(':year_level', (string)$year_level, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get ALL excuse letters (no filter)
     */
    public function getAll() {
        $sql = "SELECT e.excuse_id, s.full_name, c.course_name, e.year_level, 
                       e.reason, e.attachment, e.status, e.created_at
                FROM excuse_letters e
                JOIN students s ON e.student_id = s.student_id
                JOIN courses c ON e.course_id = c.course_id
                ORDER BY e.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Update excuse letter status (Approved/Rejected)
     */
    public function updateStatus($excuse_id, $status) {
        $allowed = ['Approved', 'Rejected', 'Pending'];
        if (!in_array($status, $allowed)) {
            return false;
        }

        $sql = "UPDATE excuse_letters SET status = :status WHERE excuse_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':status' => $status,
            ':id'     => $excuse_id
        ]);
        return true;
    }
}
?>
