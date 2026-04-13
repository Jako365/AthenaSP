<?php
session_start();
require 'config.php';

// Redirect if not logged in
if (empty($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$role    = $_SESSION['role'] ?? '';
$slug = $_GET['slug'] ?? '';  // Use slug instead of id

if (empty($slug)) {
    die("Invalid module.");
}

// Fetch module + course + lecturer by slug
$stmt = $conn->prepare("
    SELECT m.module_id, m.title AS module_title, m.description AS module_description,
           c.course_name, c.banner_image, c.description AS course_description,
           CONCAT(l.first_name, ' ', l.last_name) AS lecturer_name,
           c.lecturer_id, c.course_id  /* Added for checks */
    FROM modules m
    JOIN courses c ON m.course_id = c.course_id
    JOIN lecturers l ON c.lecturer_id = l.lecturer_id
    WHERE m.slug = ?
");
$stmt->bind_param("s", $slug);  // String param
$stmt->execute();
$module = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$module) {
    die("Module not found.");
}

$module_id = $module['module_id'];  // Extract ID for internal use

// Permission check (keep as-is, using $module['course_id'])
$allowed = false;

if ($role === 'admin') {
    $allowed = true;
} elseif ($role === 'lecturer') {
    if ($module['lecturer_id'] == $user_id) {
        $allowed = true;
    }
} elseif ($role === 'student') {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM students WHERE student_id = ? AND course_id = ?");
    $stmt->bind_param("ii", $user_id, $module['course_id']);
    $stmt->execute();
    $enrolled_count = $stmt->get_result()->fetch_row()[0];
    $stmt->close();
    if ($enrolled_count > 0) {
        $allowed = true;
    }
}

if (!$allowed) {
    die("You do not have permission to access this module.");
}

// Fetch materials (rest of your code continues here...)
$stmt = $conn->prepare("
    SELECT title, description, file_url, uploaded_at
    FROM module_materials
    WHERE module_id = ?
    ORDER BY uploaded_at ASC
");
$stmt->bind_param("i", $module_id);
$stmt->execute();
$materials = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Fetch tasks
$stmt = $conn->prepare("
    SELECT task_id, title, description, file_url, due_date, max_marks
    FROM tasks
    WHERE module_id = ?
    ORDER BY due_date ASC
");
$stmt->bind_param("i", $module_id);
$stmt->execute();
$tasks = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Fetch student submissions (only for students)
$sub_map = [];
if ($role === 'student') {
    $stmt = $conn->prepare("
        SELECT s.task_id, s.file_url, s.grade, s.feedback
        FROM submissions s
        WHERE s.student_id = ? AND s.task_id IN (
            SELECT task_id FROM tasks WHERE module_id = ?
        )
    ");
    $stmt->bind_param("ii", $user_id, $module_id);
    $stmt->execute();
    $subs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    foreach ($subs as $sub) {
        $sub_map[$sub['task_id']] = $sub;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($module['module_title']) ?> – Athena Student Portal</title>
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

<!-- Hero -->
<section class="hero-divider">
    <img src="<?= htmlspecialchars($module['banner_image'] ?? 'images/default-banner.jpg') ?>" 
         alt="<?= htmlspecialchars($module['course_name']) ?> Banner" loading="lazy">
    <div class="hero-overlay">
        <div class="hero-content">
            <h1><?= htmlspecialchars($module['module_title']) ?></h1>
            <p><?= htmlspecialchars($module['course_name']) ?></p>
        </div>
    </div>
</section>

<main class="module-page">
    <div class="container">

        <!-- Course Overview -->
        <section class="course-overview">
            <h2>Course Overview</h2>
            <div class="overview-grid">
                <div>
                    <p><strong>Course:</strong> <?= htmlspecialchars($module['course_name']) ?></p>
                    <p><strong>Lecturer:</strong> <?= htmlspecialchars($module['lecturer_name'] ?? 'Not assigned') ?></p>
                </div>
                <p><?= nl2br(htmlspecialchars($module['course_description'] ?: 'No course description available.')) ?></p>
            </div>
        </section>

        <!-- Materials & Assignments split -->
        <div class="split-layout">
            <!-- Materials -->
            <section class="split-left">
                <h2>Learning Materials</h2>
                <?php if (empty($materials)): ?>
                    <p class="no-content">No materials uploaded yet.</p>
                <?php else: ?>
                    <div class="materials-grid">
                        <?php foreach ($materials as $mat): ?>
                            <div class="card">
                                <div class="card-content">
                                    <h3><?= htmlspecialchars($mat['title']) ?></h3>
                                    <p><?= htmlspecialchars($mat['description'] ?: 'No description') ?></p>
                                </div>
                                <div class="card-actions">
                                    <a href="download.php?file=<?= urlencode($mat['file_url']) ?>" target="_blank" class="btn-blue">
                                        Open Material
                                    </a>
                                    <span class="uploaded-info">
                                        Uploaded: <?= date('d M Y', strtotime($mat['uploaded_at'])) ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Assignments -->
            <section class="split-right">
                <div class="section-header">
                    <h2>Assignments</h2>
                    <?php if (in_array($role, ['lecturer', 'admin'])): ?>
                        <a href="create_assignment.php?module_id=<?= $module_id ?>" class="btn-blue">
                            <i class="fas fa-plus"></i> Create Assignment
                        </a>
                    <?php endif; ?>
                    <button id="filter-upcoming" class="btn-blue">Show Upcoming Only</button>
                </div>

                <?php if (empty($tasks)): ?>
                    <p class="no-content">No assignments posted yet.</p>
                <?php else: ?>
                    <div class="module-grid" id="module-container">
                        <?php foreach ($tasks as $task): ?>
                            <div class="card" data-due="<?= $task['due_date'] ?>">
                                <div class="module-content">
                                    <h3><?= htmlspecialchars($task['title']) ?></h3>
                                    <p><?= htmlspecialchars($task['description']) ?></p>
                                </div>
                                <div class="task-meta">
                                    <span>Due: <?= date('d M Y', strtotime($task['due_date'])) ?></span>
                                    <span>Max Marks: <?= $task['max_marks'] ?></span>
                                </div>

                                <?php if ($role === 'student'): ?>
                                    <?php if (isset($sub_map[$task['task_id']])): 
                                        $sub = $sub_map[$task['task_id']];
                                    ?>
                                        <div class="submission-status">
                                            <?php if ($sub['grade'] === null): ?>
                                                <p class="status-awaiting">Submitted - Awaiting Grade</p>
                                            <?php else: ?>
                                                <p class="status-graded">Grade: <?= htmlspecialchars($sub['grade']) ?></p>
                                            <?php endif; ?>

                                            <?php if (!empty($sub['file_url'])): ?>
                                                <a href="download.php?file=<?= urlencode($sub['file_url']) ?>" 
                                                    target="_blank" 
                                                    class="btn-blue">
                                                    <i class="fas fa-eye"></i> View Submission
                                                </a>
                                            <?php endif; ?>

                                            <?php if ($sub['feedback']): ?>
                                                <p><strong>Feedback:</strong> <?= htmlspecialchars($sub['feedback']) ?></p>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <form action="submit_task.php" method="post" enctype="multipart/form-data" class="submission-form">
                                            <input type="hidden" name="task_id" value="<?= $task['task_id'] ?>">
                                            <input type="hidden" name="module_id" value="<?= $module_id ?>">
                                            <div class="file-upload-wrapper">
                                                <label for="file-<?= $task['task_id'] ?>" class="file-label">
                                                    <span class="file-icon">📎</span>
                                                    <span class="file-text" id="name-<?= $task['task_id'] ?>">Choose File</span>
                                                </label>
                                                <input type="file" id="file-<?= $task['task_id'] ?>" name="submission" class="file-input" required accept=".pdf,.doc,.docx,.ppt,.pptx,.zip,.rar">
                                            </div>
                                            <button type="submit" class="btn-blue">Submit</button>
                                        </form>
                                    <?php endif; ?>
                                <?php elseif (in_array($role, ['lecturer', 'admin'])): ?>
                                    <div class="lecturer-actions">
                                        <a href="edit_task.php?task_id=<?= $task['task_id'] ?>" class="btn-blue">Edit</a>
                                        <a href="grade_task.php?task_id=<?= $task['task_id'] ?>" class="btn-blue">Grade</a>
                                 </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</main>

<?php include 'partials/footer.php'; ?>

<script>
// Filter upcoming assignments
document.getElementById('filter-upcoming')?.addEventListener('click', e => {
    const btn = e.target;
    const today = new Date().toISOString().split('T')[0];
    const cards = document.querySelectorAll('.task-card');

    if (btn.textContent.includes('Upcoming')) {
        btn.textContent = 'Show All';
        cards.forEach(c => c.style.display = c.dataset.due >= today ? 'block' : 'none');
    } else {
        btn.textContent = 'Show Upcoming Only';
        cards.forEach(c => c.style.display = 'block');
    }
});

// File name preview
document.querySelectorAll('.file-input').forEach(input => {
    input.addEventListener('change', e => {
        const name = e.target.files[0]?.name || 'Choose File';
        const id = input.id.split('-')[1];
        document.getElementById('name-' + id).textContent = name;
    });
});
</script>

</body>
</html>