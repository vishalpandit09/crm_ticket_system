<?php
require_once __DIR__ . '/../../src/bootstrap.php';
require_once __DIR__ . '/../../src/admin_auth.php';

$tickets = $pdo->query("
    SELECT t.*, u.name AS author_name
    FROM tickets t
    JOIN users u ON t.author_id = u.id
    WHERE t.deleted_at IS NULL
    ORDER BY t.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Tickets</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">
    <h2>All Tickets</h2>

    <a href="/crm-ticket-system/public/admin/dashboard.php" class="btn btn-secondary mb-3">Back</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Status</th><th>Author</th><th>Assignee</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($tickets as $t): ?>
            <tr>
                <td><?php echo $t['id']; ?></td>
                <td><?php echo htmlspecialchars($t['name']); ?></td>
                <td><?php echo $t['status']; ?></td>
                <td><?php echo $t['author_name']; ?></td>
                <td><?php echo $t['assignee_id'] ?: 'None'; ?></td>
                <td>
                    <a href="/crm-ticket-system/public/tickets/view.php?id=<?php echo $t['id']; ?>" class="btn btn-info btn-sm">View</a>
                    <a href="/crm-ticket-system/public/tickets/edit.php?id=<?php echo $t['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
