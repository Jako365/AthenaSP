<?php
session_start();
require 'config.php';

// Only admins can access
if (($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: index.php");
    exit;
}

// Handle delete (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = (int)$_POST['delete_id'];

    $stmt = $conn->prepare("DELETE FROM lecturers WHERE lecturer_id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_lecturers.php?success=deleted");
    exit;
}

// Fetch lecturers + their course
$stmt = $conn->prepare("
    SELECT 
        l.lecturer_id,
        CONCAT(u.first_name, ' ', u.last_name) AS name,
        u.email,
        c.course_name AS course_name
    FROM lecturers l
    JOIN users u ON u.user_id = l.lecturer_id
    JOIN courses c ON c.course_id = l.course_id
    ORDER BY u.first_name, u.last_name
");
$stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Lecturers – Athena Admin</title>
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
            includedLanguages: 'cy,fr,es,zh-CN,ar',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay: false
        }, 'google_translate_element');
    }
    </script>
    <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="container admin-page">
    <h1>Manage Lecturers</h1>
    <p class="subtitle">View, edit, or delete lecturers</p>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert success">
            <?php if ($_GET['success'] === 'deleted'): ?>
                Lecturer deleted successfully.
            <?php elseif ($_GET['success'] === 'saved'): ?>
                Lecturer saved successfully.
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="section-header">
            <input type="text" id="searchInput" placeholder="Search by name, email, course..." class="search-bar">
            <a href="create_lecturer.php" class="btn-blue">
                <i class="fas fa-plus"></i> Create New Lecturer
            </a>
        </div>

        <?php if (empty($items)): ?>
            <p class="no-content">No lecturers found.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="itemTable">
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td><?= htmlspecialchars($item['email']) ?></td>
                            <td><?= htmlspecialchars($item['course_name']) ?></td>
                            <td class="actions">
                                <a href="admin_lecturer_edit.php?id=<?= $item['lecturer_id'] ?>" class="btn-blue">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form method="post" style="display:inline;" onsubmit="return confirm('Delete this lecturer? This cannot be undone.');">
                                    <input type="hidden" name="delete_id" value="<?= $item['lecturer_id'] ?>">
                                    <button type="submit" class="btn-blue">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <a href="dashboard.php" class="btn-blue">Back to Dashboard</a>
</div>

<script>
document.getElementById('searchInput').addEventListener('input', function () {
    const filter = this.value.toLowerCase();
    document.querySelectorAll('#itemTable tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
    });
});
</script>

<?php include 'partials/footer.php'; ?>

</body>
</html>
