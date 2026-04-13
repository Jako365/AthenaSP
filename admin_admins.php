<?php
session_start();
require 'config.php';

// Only admins can access
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Handle delete (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = (int)$_POST['delete_id'];

    $stmt = $conn->prepare("DELETE FROM admins WHERE admin_id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_admins.php?success=deleted");
    exit;
}

// Fetch all items
$stmt = $conn->prepare("
    SELECT a.admin_id, CONCAT(u.first_name, ' ', u.last_name) AS name,
           u.email, a.created_at
    FROM admins a
    JOIN users u ON a.admin_id = u.user_id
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
    <title>Manage Admins – Athena Admin</title>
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

<div class="container admin-page">
    <h1>Manage Admins</h1>
    <p class="subtitle">View, edit, or delete admins</p>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert success">
            <?php if ($_GET['success'] === 'deleted'): echo "Admin deleted successfully."; endif; ?>
            <?php if ($_GET['success'] === 'saved'): echo "Admin saved successfully."; endif; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <!-- Search + Create Button -->
        <div class="section-header">
            <input type="text" id="searchInput" placeholder="Search by name, email..." class="search-bar">
            <a href="create_admin.php" class="btn-blue">
                <i class="fas fa-plus"></i> Create New Admin
            </a>
        </div>

        <?php if (empty($items)): ?>
            <p class="no-content">No admins found.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="itemTable">
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td><?= htmlspecialchars($item['email']) ?></td>
                            <td><?= htmlspecialchars($item['created_at'] ?? 'N/A') ?></td>
                            <td class="actions">
                                <a href="edit_admin.php?id=<?= $item['admin_id'] ?>" class="btn-blue">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="" method="post" style="display:inline;" onsubmit="return confirm('Delete this admin? This cannot be undone.');">
                                    <input type="hidden" name="delete_id" value="<?= $item['admin_id'] ?>">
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
// Client-side search filter
document.getElementById('searchInput').addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#itemTable tr');

    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

<?php include 'partials/footer.php'; ?>

</body>
</html>