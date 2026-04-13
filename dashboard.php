<?php
session_start();
require 'config.php';

// Redirect if not logged in
if (empty($_SESSION['role'])) {
    header("Location: index.php");
    exit();
}

$role     = $_SESSION['role'];
$user_id  = (int)($_SESSION['user_id'] ?? 0);
$username = $_SESSION['username'] ?? 'User';

// Get unread notification count
$stmt = $conn->prepare("SELECT COUNT(*) AS unread FROM notifications WHERE user_id = ? AND is_read = 0");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$notif_count = $stmt->get_result()->fetch_assoc()['unread'] ?? 0;
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Athena Student Portal</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Google Translate Widget -->
    <div id="google_translate_element"></div>
    <script type="text/javascript">
    function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'cy,fr,es,zh-CN,ar',  // Welsh, French, Spanish, Mandarin, Arabic
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
        autoDisplay: false
    }, 'google_translate_element');
    }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="hero-divider">
    <img src="istockphoto-1386452753-612x612.jpg" alt="Athena Student Portal Hero" loading="lazy">
    <div class="hero-overlay">
        <div class="hero-content">
            <h1>Welcome to AthenaSP</h1>
            <p>Your intelligent student companion — powered by wisdom and progress</p>
        </div>
    </div>
</div>

<div class="container dashboard-container">

    <!-- Leaderboard -->
    <div class="leaderboard-section card">
        <h2>🏆 Student Leaderboard</h2>
        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Student</th>
                    <th>Total Points</th>
                </tr>
            </thead>
            <tbody>
            <?php
            // Fetch top 5
            $stmt = $conn->prepare("
                SELECT s.student_id, CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                       COALESCE(SUM(sp.points), 0) AS total_points
                FROM students s
                LEFT JOIN student_points sp ON s.student_id = sp.student_id
                GROUP BY s.student_id
                ORDER BY total_points DESC
                LIMIT 5
            ");
            $stmt->execute();
            $result = $stmt->get_result();
            $rank = 1;
            $user_found = false;
            while ($row = $result->fetch_assoc()):
                $current = $row['student_id'] == $user_id ? 'current-user' : '';
                if ($current) $user_found = true;
            ?>
                <tr class="<?= $current ?>">
                    <td class="rank"><?= $rank ?></td>
                    <td><?= htmlspecialchars($row['student_name']) ?></td>
                    <td><?= $row['total_points'] ?></td>
                </tr>
            <?php 
                $rank++;
            endwhile;
            $stmt->close();

            // If user not in top 5, fetch and display their position
            if (!$user_found) {
                // Get user's total points
                $stmt = $conn->prepare("
                    SELECT COALESCE(SUM(sp.points), 0) AS total_points
                    FROM students s
                    LEFT JOIN student_points sp ON s.student_id = sp.student_id
                    WHERE s.student_id = ?
                ");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $user_points = $stmt->get_result()->fetch_assoc()['total_points'];
                $stmt->close();

                // Get user's rank (count how many have more points +1)
                $stmt = $conn->prepare("
                    SELECT COUNT(*) + 1 AS user_rank
                    FROM (
                        SELECT ss.student_id, COALESCE(SUM(spp.points), 0) AS tp
                        FROM students ss LEFT JOIN student_points spp ON ss.student_id = spp.student_id
                        GROUP BY ss.student_id
                        HAVING tp > ?
                    ) AS higher
                ");
                $stmt->bind_param("i", $user_points);
                $stmt->execute();
                $user_rank = $stmt->get_result()->fetch_assoc()['user_rank'];
                $stmt->close();

                $user_name = $_SESSION['first_name'] . ' ' . $_SESSION['last_name']; // Assuming session has names
            ?>
                <tr class="current-user">
                    <td class="rank"><?= $user_rank ?></td>
                    <td><?= htmlspecialchars($user_name) ?></td>
                    <td><?= $user_points ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Quick Links -->
    <div class="quick-links-section card">
        <h2>Quick Links</h2>
        <?php if ($role === 'student'): ?>
            <a href="calendar.php">Calendar</a>
            <a href="tasks.php">Upcoming Deadlines</a>
            <a href="gamification.php">Points & Badges</a>
            <a href="your_lecturers.php">Your Lecturers</a>
        <?php elseif ($role === 'lecturer'): ?>
            <a href="calendar.php">Calendar</a>
            <a href="tasks.php">Upcoming Deadlines</a>
            <a href="award_points.php">Award Points/Badges</a>
            <a href="your_students.php">My Students</a>
            <a href="mark_attendance.php">Mark Attendance</a>
        <?php elseif ($role === 'admin'): ?>
            <a href="calendar.php">Calendar</a>
            <a href="admin_department.php">Department Management</a>
            <a href="mark_attendance.php">Attednance Management</a>
            <a href="award_points.php">Gamification Management</a>
            <a href="tasks.php">Task Management</a>
        <?php endif; ?>
    </div>

    <!-- Personal Notes -->
    <div class="notes-section card">
        <h2>Personal Notes</h2>
        <textarea id="notes" placeholder="Write your notes here..."></textarea>
        <div class="buttons">
            <button class="btn-blue" onclick="saveNotes()">Save</button>
            <button class="btn-blue" onclick="clearNotes()">Clear</button>
        </div>
    </div>
</div>

<script>
const notes = document.getElementById('notes');
const key = `athena_notes_<?= json_encode($user_id) ?>`;
notes.value = localStorage.getItem(key) || '';

function saveNotes() {
    localStorage.setItem(key, notes.value);
    alert('Notes saved!');
}

function clearNotes() {
    if (confirm('Delete all notes?')) {
        notes.value = '';
        localStorage.removeItem(key);
    }
}
</script>

<?php include 'partials/footer.php'; ?>

</body>
</html>