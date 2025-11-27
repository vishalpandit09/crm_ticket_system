<?php
require_once __DIR__ . '/../../src/bootstrap.php';
require_once __DIR__ . '/../../src/auth.php';

$user_id = $_SESSION['user_id'];

$stmt1 = $pdo->prepare("SELECT * FROM tickets WHERE deleted_at IS NULL AND author_id = :uid ORDER BY created_at DESC");
$stmt1->execute([':uid' => $user_id]);
$created_tickets = $stmt1->fetchAll();



$stmt2 = $pdo->prepare("SELECT * FROM tickets WHERE deleted_at IS NULL AND assignee_id = :uid ORDER BY created_at DESC");
$stmt2->execute([':uid' => $user_id]);
$assigned_tickets = $stmt2->fetchAll();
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

    <h2 class="mb-4">Dashboard</h2>

    <div class="mb-3 d-flex gap-2">
        <a href="create.php" class="btn btn-primary">Create Ticket</a>
        <a href="../logout.php" class="btn btn-danger">Logout</a>
    </div>

   
    <?php if (isset($_GET['created'])): ?>
        <div class="alert alert-success">Ticket created successfully.</div>
    <?php endif; ?>

    <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-success">Ticket updated successfully.</div>
    <?php endif; ?>

    <?php if (isset($_GET['status_updated'])): ?>
        <div class="alert alert-success">Status updated successfully.</div>
    <?php endif; ?>

    <!-- 1—Tickets Assigned BY Me -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <strong>Tickets Assigned BY You (You Are the Author)</strong>
        </div>
        <div class="card-body">

            <?php if (empty($created_tickets)): ?>
                <div class="alert alert-info">No tickets created by you yet.</div>
            <?php else: ?>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Assignee</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php foreach ($created_tickets as $t): ?>
                        <tr>
                            <td><?php echo $t['id']; ?></td>
                            <td><?php echo htmlspecialchars($t['name']); ?></td>
                            <td><?php echo $t['status']; ?></td>
                            <td><?php echo $t['assignee_id'] ?: 'None'; ?></td>
                            <td>
                                <a href="view.php?id=<?php echo $t['id']; ?>" 
                                   class="btn btn-sm btn-info">View</a>

                                
                                <a href="edit.php?id=<?php echo $t['id']; ?>" 
                                   class="btn btn-sm btn-warning">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    </tbody>
                </table>

            <?php endif; ?>

        </div>
    </div>

        <!-- 2—Tickets Assigned to Me-->
    <div class="card">
        <div class="card-header bg-success text-white">
            <strong>Tickets Assigned TO You (You Are the Assignee)</strong>
        </div>
        <div class="card-body">

            <?php if (empty($assigned_tickets)): ?>
                <div class="alert alert-info">No tickets assigned to you.</div>
            <?php else: ?>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Author</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php foreach ($assigned_tickets as $t): ?>
                        <tr>
                            <td><?php echo $t['id']; ?></td>
                            <td><?php echo htmlspecialchars($t['name']); ?></td>
                            <td><?php echo $t['status']; ?></td>
                            <td><?php echo $t['author_id']; ?></td>
                            <td>
                                <a href="view.php?id=<?php echo $t['id']; ?>" 
                                   class="btn btn-sm btn-info">View</a>

                                
                                <a href="status.php?id=<?php echo $t['id']; ?>" 
                                   class="btn btn-sm btn-success">Update Status</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    </tbody>
                </table>

            <?php endif; ?>

        </div>
    </div>

</div>
    

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</body>
</html>