<?php
session_start();
require 'config.php';
require 'helpers/notifications.php';

$user_id = $_SESSION['user_id'] ?? 0;
$role = $_SESSION['role'] ?? '';

if (!$user_id || ($role !== 'lecturer' && $role !== 'admin')) {
    header("Location: index.php");
    exit;
}

// Get lecturer's courses
$course_ids = [];
if ($role === 'lecturer') {
    $stmt = $conn->prepare("SELECT course_id FROM courses WHERE lecturer_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $course_ids[] = $row['course_id'];
    }
    $stmt->close();
} else { // admin
    $stmt = $conn->prepare("SELECT course_id FROM courses");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $course_ids[] = $row['course_id'];
    }
    $stmt->close();
}

// Fetch recurring patterns with valid dates
$recurring = [];
if (!empty($course_ids)) {
    $placeholders = implode(',', array_fill(0, count($course_ids), '?'));
    $types = str_repeat('i', count($course_ids));

    $stmt = $conn->prepare("
        SELECT lr.recurring_id, lr.day_of_week, lr.start_time, lr.end_time, lr.location, lr.type,
               lr.start_date, lr.end_date,
               m.title AS module_title, m.module_id, c.course_name
        FROM lectures_recurring lr
        JOIN modules m ON lr.module_id = m.module_id
        JOIN courses c ON m.course_id = c.course_id
        WHERE c.course_id IN ($placeholders)
          AND lr.start_date IS NOT NULL
          AND lr.end_date IS NOT NULL
          AND lr.end_date >= CURDATE()
    ");
    $stmt->bind_param($types, ...$course_ids);
    $stmt->execute();
    $recurring = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// Generate sessions for next 7 days from recurring patterns
$sessions = [];
$today = new DateTime('today');
$end_date = (clone $today)->modify('+7 days');

foreach ($recurring as $pattern) {
    $pattern_start = new DateTime($pattern['start_date']);
    $pattern_end   = new DateTime($pattern['end_date']);

    $current = clone $today;
    while ($current <= $end_date) {
        if ($current->format('N') == $pattern['day_of_week']) {
            $session_date_str = $current->format('Y-m-d');

            if ($current >= $pattern_start && $current <= $pattern_end) {
                // Find or create session
                $stmt = $conn->prepare("
                    SELECT session_id
                    FROM attendance_sessions
                    WHERE recurring_id = ? AND session_date = ?
                ");
                $stmt->bind_param("is", $pattern['recurring_id'], $session_date_str);
                $stmt->execute();
                $existing = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                $session_id = $existing['session_id'] ?? null;

                if (!$session_id) {
                    $stmt = $conn->prepare("
                        INSERT INTO attendance_sessions (recurring_id, session_date, start_time, end_time, location)
                        VALUES (?, ?, ?, ?, ?)
                    ");
                    $stmt->bind_param("issss", $pattern['recurring_id'], $session_date_str, $pattern['start_time'], $pattern['end_time'], $pattern['location']);
                    $stmt->execute();
                    $session_id = $conn->insert_id;
                    $stmt->close();
                }

                $sessions[] = [
                    'session_id'    => $session_id,
                    'session_date'  => $session_date_str,
                    'start_time'    => $pattern['start_time'],
                    'end_time'      => $pattern['end_time'],
                    'location'      => $pattern['location'],
                    'type'          => $pattern['type'],
                    'module_title'  => $pattern['module_title'],
                    'course_name'   => $pattern['course_name'],
                    'module_id'     => $pattern['module_id']
                ];
            }
        }
        $current->modify('+1 day');
    }
}

// Sort sessions
usort($sessions, function($a, $b) {
    return strcmp($a['session_date'] . ' ' . $a['start_time'], $b['session_date'] . ' ' . $b['start_time']);
});

// Handle attendance submission
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['session_id'])) {
    $session_id = (int)$_POST['session_id'];
    $attendances = $_POST['attendance'] ?? [];

    $conn->begin_transaction();
    try {
        foreach ($attendances as $student_id => $status) {
            $student_id = (int)$student_id;
            $status = in_array($status, ['present', 'absent', 'late']) ? $status : 'absent';

            // Check if already marked
            $stmt = $conn->prepare("SELECT status FROM attendance_records WHERE session_id = ? AND student_id = ?");
            $stmt->bind_param("ii", $session_id, $student_id);
            $stmt->execute();
            $existing = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($existing) {
                if ($existing['status'] !== $status) {
                    $stmt = $conn->prepare("UPDATE attendance_records SET status = ?, recorded_at = NOW() WHERE session_id = ? AND student_id = ?");
                    $stmt->bind_param("sii", $status, $session_id, $student_id);
                    $stmt->execute();
                    $stmt->close();
                }
            } else {
                $stmt = $conn->prepare("INSERT INTO attendance_records (session_id, student_id, status) VALUES (?, ?, ?)");
                $stmt->bind_param("iis", $session_id, $student_id, $status);
                $stmt->execute();
                $stmt->close();
            }

            // Award points only if newly marked present
            if ($status === 'present' && (!$existing || $existing['status'] !== 'present')) {
                $points = 10;
                $reason = "Present at lecture session #$session_id";
                $stmt = $conn->prepare("INSERT INTO student_points (student_id, points, reason, awarded_by) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iisi", $student_id, $points, $reason, $user_id);
                $stmt->execute();
                $stmt->close();

                $msg = "You received 10 points for attending lecture session #$session_id!";
                create_notification($conn, $student_id, $msg);
            }
        }

        $conn->commit();
        $success = "Attendance saved successfully!";
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Error saving attendance: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance – Athena Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="container attendance-page">
    <h1>Mark Attendance</h1>
    <p>Upcoming lectures in the next 7 days (generated from recurring patterns)</p>

    <?php if ($success): ?>
        <div class="alert success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if (empty($sessions)): ?>
        <p class="no-content">No upcoming lectures found in the next 7 days for your courses.</p>
        <p>Check that recurring patterns have valid start/end dates and are linked to your taught modules.</p>
    <?php else: ?>
        <?php foreach ($sessions as $session): ?>
            <div class="session-card">
                <h3><?php echo htmlspecialchars($session['module_title']); ?> – <?php echo $session['session_date']; ?> <?php echo $session['start_time']; ?>–<?php echo $session['end_time']; ?></h3>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($session['location'] ?: 'TBC'); ?></p>

                <?php
                $stmt = $conn->prepare("
                    SELECT s.student_id, CONCAT(s.first_name, ' ', s.last_name) AS name,
                           ar.status AS attendance_status
                    FROM students s
                    JOIN modules m ON s.course_id = m.course_id
                    LEFT JOIN attendance_records ar ON ar.session_id = ? AND ar.student_id = s.student_id
                    WHERE m.module_id = ?
                    ORDER BY s.first_name, s.last_name
                ");
                $stmt->bind_param("ii", $session['session_id'], $session['module_id']);
                $stmt->execute();
                $students = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $stmt->close();
                ?>

                <form action="mark_attendance.php" method="post">
                    <input type="hidden" name="session_id" value="<?php echo $session['session_id']; ?>">

                    <table class="attendance-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Present</th>
                                <th>Late</th>
                                <th>Absent</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): 
                                $status = $student['attendance_status'] ?? null;
                                $row_class = $status ? $status : '';
                            ?>
                                <tr class="<?php echo $row_class; ?>">
                                    <td>
                                        <?php echo htmlspecialchars($student['name']); ?>
                                        <?php if ($status): ?>
                                            <small>(<?php echo ucfirst($status); ?>)</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <input type="radio" name="attendance[<?php echo $student['student_id']; ?>]" value="present" 
                                               <?php echo $status ? 'disabled' : ''; ?> required>
                                    </td>
                                    <td>
                                        <input type="radio" name="attendance[<?php echo $student['student_id']; ?>]" value="late" 
                                               <?php echo $status ? 'disabled' : ''; ?>>
                                    </td>
                                    <td>
                                        <input type="radio" name="attendance[<?php echo $student['student_id']; ?>]" value="absent" 
                                               <?php echo $status ? 'disabled' : ''; ?>>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <button type="submit" class="btn-blue">Save Attendance</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <a href="dashboard.php" class="btn-blue">Back to Dashboard</a>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>