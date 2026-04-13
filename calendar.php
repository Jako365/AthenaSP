<?php
session_start();
require 'config.php';

$user_id = $_SESSION['user_id'] ?? 0;
$role = $_SESSION['role'] ?? '';

if (!$user_id) {
    header("Location: index.php");
    exit;
}

// Month navigation
$month = isset($_GET['month']) ? (int)$_GET['month'] : date('n');
$year  = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

$startDate = new DateTime("$year-$month-01");
$endDate   = (clone $startDate)->modify('last day of this month');

// Determine module_ids or course_ids based on role
$course_ids = [];
if ($role === 'student') {
    $stmt = $conn->prepare("SELECT course_id FROM students WHERE student_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $course_ids = $res ? [$res['course_id']] : [];
    $stmt->close();
} elseif ($role === 'lecturer') {
    $stmt = $conn->prepare("SELECT course_id FROM courses WHERE lecturer_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $course_ids[] = $row['course_id'];
    }
    $stmt->close();
} else { // admin - all
    $stmt = $conn->prepare("SELECT course_id FROM courses");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $course_ids[] = $row['course_id'];
    }
    $stmt->close();
}

// Fetch recurring lecture patterns for the user's courses
$recurring = [];
if (!empty($course_ids)) {
    $placeholders = implode(',', array_fill(0, count($course_ids), '?'));
    $types = str_repeat('i', count($course_ids));

    $stmt = $conn->prepare("
        SELECT lr.recurring_id, lr.module_id, lr.day_of_week, lr.start_time, lr.end_time,
               lr.location, lr.type, lr.description, lr.start_date, lr.end_date,
               m.title AS module_title, c.course_name
        FROM lectures_recurring lr
        JOIN modules m ON lr.module_id = m.module_id
        JOIN courses c ON m.course_id = c.course_id
        WHERE c.course_id IN ($placeholders)
          AND lr.start_date <= ? AND lr.end_date >= ?
          AND lr.is_active = 1
    ");
    $types .= 'ss';
    $params = array_merge($course_ids, [$endDate->format('Y-m-d'), $startDate->format('Y-m-d')]);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $recurring = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// Generate individual lecture instances for the current month
$lectures_this_month = [];
foreach ($recurring as $pattern) {
    $current = clone $startDate;
    $endMonth = clone $endDate;
    $dayNum = $pattern['day_of_week'];

    while ($current <= $endMonth) {
        if ($current->format('N') == $dayNum) {
            // Check if within pattern's start/end date
            $patternStart = new DateTime($pattern['start_date']);
            $patternEnd   = new DateTime($pattern['end_date']);
            if ($current >= $patternStart && $current <= $patternEnd) {
                $lectures_this_month[] = [
                    'date'         => $current->format('Y-m-d'),
                    'start_time'   => $pattern['start_time'],
                    'end_time'     => $pattern['end_time'],
                    'location'     => $pattern['location'],
                    'type'         => $pattern['type'],
                    'module_title' => $pattern['module_title'],
                    'course_name'  => $pattern['course_name'],
                    'description'  => $pattern['description'],
                ];
            }
        }
        $current->modify('+1 day');
    }
}

// Group lectures by date for calendar display
$calendar_events = [];
foreach ($lectures_this_month as $event) {
    $dateKey = $event['date'];
    $calendar_events[$dateKey][] = $event;
}

// SORT lectures within each day by start_time
foreach ($calendar_events as &$eventsForDay) {
    usort($eventsForDay, function ($a, $b) {
        return strtotime($a['start_time']) <=> strtotime($b['start_time']);
    });
}
unset($eventsForDay); // good practice

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar – Athena Student Portal</title>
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

<div class="module-container">
    <section class="calendar-page">
        <h1>Academic Calendar</h1>
        <p>Your scheduled lectures and sessions</p>

        <!-- Month Navigation -->
        <div class="month-nav">
            <a href="?month=<?php echo $month - 1; ?>&year=<?php echo $month == 1 ? $year - 1 : $year; ?>" class="nav-arrow">&larr; Previous</a>
            <span class="current-month"><?php echo $startDate->format('F Y'); ?></span>
            <a href="?month=<?php echo $month + 1; ?>&year=<?php echo $month == 12 ? $year + 1 : $year; ?>" class="nav-arrow">Next &rarr;</a>
        </div>

        <!-- Weekday Headers -->
        <div class="calendar-grid">
            <div class="calendar-day-header">Monday</div>
            <div class="calendar-day-header">Tuesday</div>
            <div class="calendar-day-header">Wednesday</div>
            <div class="calendar-day-header">Thursday</div>
            <div class="calendar-day-header">Friday</div>
            <div class="calendar-day-header">Saturday</div>
            <div class="calendar-day-header">Sunday</div>

            <?php
            // Fill empty days before month start
            $firstDayOfMonth = (int)$startDate->format('N'); // 1 = Mon, 7 = Sun
            for ($i = 1; $i < $firstDayOfMonth; $i++) {
                echo '<div class="calendar-day empty"></div>';
            }

            // Display days of the month
            $current = clone $startDate;
            while ($current <= $endDate) {
                $dateKey = $current->format('Y-m-d');
                $dayClass = isset($calendar_events[$dateKey]) ? 'has-event' : '';
                echo '<div class="calendar-day ' . $dayClass . '">';
                echo '<span class="day-number">' . $current->format('j') . '</span>';

                if (isset($calendar_events[$dateKey])) {
                    foreach ($calendar_events[$dateKey] as $event) {
                        echo '<div class="calendar-event" title="' . htmlspecialchars($event['description'] ?? '') . '">';
                        echo '<strong>' . date('H:i', strtotime($event['start_time'])) . ' - ' . date('H:i', strtotime($event['end_time'])) . '</strong><br>';
                        echo htmlspecialchars($event['module_title']) . '<br>';
                        echo htmlspecialchars($event['location'] ?? 'TBC') . ' (' . $event['type'] . ')';
                        echo '</div>';
                    }
                }

                echo '</div>';
                $current->modify('+1 day');
            }

            // Fill remaining days to complete grid
            $lastDayOfMonth = (int)$endDate->format('N');
            for ($i = $lastDayOfMonth + 1; $i <= 7; $i++) {
                echo '<div class="calendar-day empty"></div>';
            }
            ?>
        </div>
    </section>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>