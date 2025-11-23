<?php
require_once __DIR__ . '/../../src/bootstrap.php';
require_once __DIR__ . '/../../src/auth.php';

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM tickets WHERE deleted_at IS NULL AND (author_id = :uid OR assignee_id = :uid) ORDER BY created_at DESC");

$stmt->execute([':uid' => $user_id]);

$tickets = $stmt->fetchAll();

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Tickets</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<div class="container">

    <h2 class="mb-4">Your Tickets</h2>

    <div class="mb-3">
        <a href="create.php" class="btn btn-primary">Create Ticket</a>
        <a href="../logout.php" class="btn btn-danger">Logout</a>
    </div>

    <?php if(isset($_GET['created'])): ?>
        <div class="alert alert-success">Ticket created successfully.</div>
    <?php endif; ?>

    <?php if(empty($tickets)): ?>
        <div class="alert alert-info">You currently have no tickets.</div>
    <?php else: ?>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Status</th>
                <th>Author</th>
                <th>Assignee</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

            <?php foreach ($tickets as $t): ?>
            <tr>
                <td><?php echo $t['id']; ?></td>
                <td><?php echo htmlspecialchars($t['name']); ?></td>
                <td><?php echo $t['status']; ?></td>
                <td><?php echo $t['author_id']; ?></td>
                <td><?php echo $t['assignee_id'] ?: 'None'; ?></td>
                <td>

                    <a href="view.php?id=<?php echo $t['id']; ?>" class="btn btn-sm btn-info">View</a>

                    <?php if ($t['author_id'] == $user_id): ?>
                        <a href="edit.php?id=<?php echo $t['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <?php endif; ?>

                </td>
            </tr>
            <?php endforeach; ?>

        </tbody>
    </table>

    <?php endif; ?>

</div>
    

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</body>
</html>