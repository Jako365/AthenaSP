<?php
session_start();
require 'config.php';

// Only allow students to access this page
$user_id = $_SESSION['user_id'] ?? 0;
$role = $_SESSION['role'] ?? '';

if (!$user_id || $role !== 'student') {
    header("Location: index.php");
    exit;
}

// Fetch total points
$stmt = $conn->prepare("SELECT COALESCE(SUM(points), 0) AS total_points FROM student_points WHERE student_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_points = $stmt->get_result()->fetch_assoc()['total_points'];
$stmt->close();

// Fetch badges
$stmt = $conn->prepare("
    SELECT b.name, b.description, b.icon_url, sb.earned_at
    FROM student_badges sb
    JOIN badge_types b ON sb.badge_type_id = b.badge_type_id
    WHERE sb.student_id = ?
    ORDER BY sb.earned_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$badges = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Fetch leaderboard (top 5 + user's rank)
$stmt = $conn->prepare("
    SELECT s.student_id, CONCAT(s.first_name, ' ', s.last_name) AS name,
           COALESCE(SUM(sp.points), 0) AS total_points
    FROM students s
    LEFT JOIN student_points sp ON s.student_id = sp.student_id
    GROUP BY s.student_id
    ORDER BY total_points DESC
    LIMIT 5
");
$stmt->execute();
$leaderboard = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Find user's rank
$user_rank = 1;
$user_total_points = 0;
foreach ($leaderboard as $entry) {
    if ($entry['student_id'] == $user_id) {
        $user_total_points = $entry['total_points'];
        break;
    }
    $user_rank++;
}

// Get user's full rank (if outside top 5)
if ($user_rank > 5) {
    $stmt = $conn->prepare("
        SELECT COUNT(DISTINCT student_id) + 1 AS rank
        FROM student_points
        GROUP BY student_id
        HAVING SUM(points) > (SELECT SUM(points) FROM student_points WHERE student_id = ?)
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user_rank = $stmt->get_result()->fetch_assoc()['rank'] ?? $user_rank;
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gamification – Athena Student Portal</title>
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

<div class="gamification-container">
    <h1>Gamification Dashboard</h1>
    <p class="page-subtitle">Your progress, points, badges, and leaderboard position</p>

    <div class="gamification-grid">
        <!-- Points Tally -->
        <div class="gamification-card points-card">
            <h2>Total Points</h2>
            <div class="points-display"><?php echo number_format($user_points); ?></div>
        </div>

        <!-- Leaderboard -->
        <div class="gamification-card leaderboard-card">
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
            // Fetch all students' points ordered
            $stmt = $conn->prepare("
                SELECT s.student_id, CONCAT(s.first_name,' ',s.last_name) AS student_name,
                       COALESCE(SUM(sp.points),0) AS total_points
                FROM students s
                LEFT JOIN student_points sp ON s.student_id = sp.student_id
                GROUP BY s.student_id
                ORDER BY total_points DESC, s.student_id ASC  /* Tiebreaker */
            ");
            $stmt->execute();
            $result = $stmt->get_result();
            $all_students = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            // Find user's position
            $user_position = -1;
            foreach ($all_students as $index => $row) {
                if ($row['student_id'] == $user_id) {
                    $user_position = $index;
                    break;
                }
            }

            if ($user_position !== -1) {
                // Calculate start and end indices for display: max(0, user_pos - 2) to min(total-1, user_pos + 2)
                $start = max(0, $user_position - 2);
                $end = min(count($all_students) - 1, $user_position + 2);

                // Assign ranks, handling ties
                $current_rank = 1;
                $prev_points = null;
                for ($i = 0; $i < count($all_students); $i++) {
                    if ($i > 0 && $all_students[$i]['total_points'] < $prev_points) {
                        $current_rank = $i + 1;
                    }
                    $all_students[$i]['rank'] = $current_rank;
                    $prev_points = $all_students[$i]['total_points'];
                }

                // Display the slice
                for ($i = $start; $i <= $end; $i++) {
                    $row = $all_students[$i];
                    $is_current_user = ($row['student_id'] == $user_id);
            ?>
                <tr class="<?php echo $is_current_user ? 'current-user' : ''; ?>">
                    <td class="rank"><?php echo $row['rank']; ?></td>
                    <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                    <td><?php echo $row['total_points']; ?></td>
                </tr>
            <?php 
                }
            } else {
                // User not found (edge case)
            ?>
                <tr>
                    <td colspan="3">No leaderboard data available.</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
            <?php if ($user_rank > 5): ?>
                <p class="user-rank-info">
                    Your current rank: <strong>#<?php echo $user_rank; ?></strong> (<?php echo number_format($user_points); ?> points)
                </p>
            <?php endif; ?>
        </div>

        <!-- Badges Earned -->
        <div class="gamification-card badges-card">
            <h2>Your Badges</h2>
            <?php if (empty($badges)): ?>
                <p class="no-badges">You haven't earned any badges yet. Keep participating!</p>
            <?php else: ?>
                <div class="badges-list">
                    <?php foreach ($badges as $badge): ?>
                        <div class="badge-card">
                            <?php if (!empty($badge['icon_url'])): ?>
                                <img src="<?php echo htmlspecialchars($badge['icon_url']); ?>" alt="<?php echo htmlspecialchars($badge['name']); ?>" class="badge-icon">
                            <?php else: ?>
                                <div class="badge-placeholder">🏆</div>
                            <?php endif; ?>
                            <div class="badge-info">
                                <h3><?php echo htmlspecialchars($badge['name']); ?></h3>
                                <p><?php echo htmlspecialchars($badge['description'] ?? 'No description'); ?></p>
                                <small>Earned: <?php echo date('d M Y', strtotime($badge['earned_at'])); ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>