<?php
require_once __DIR__ . '/../../src/bootstrap.php';
require_once __DIR__ . '/../../src/admin_auth.php';


$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();


$totalTickets = $pdo->query("SELECT COUNT(*) FROM tickets")->fetchColumn();


$openTickets = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status != 'completed' AND deleted_at IS NULL")->fetchColumn();


$completedTickets = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status = 'completed'")->fetchColumn();
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">
    <h2 class="mb-4">Admin Dashboard</h2>

    <div class="mb-3 d-flex gap-2">
        <a href="/crm-ticket-system/public/admin/users.php" class="btn btn-primary">Manage Users</a>
        <a href="/crm-ticket-system/public/admin/tickets.php" class="btn btn-success">Manage Tickets</a>
        <a href="/crm-ticket-system/public/logout.php" class="btn btn-danger">Logout</a>
    </div>

    <div class="row">
        <div class="col-md-3"><div class="card p-3"><h4><?php echo $totalUsers; ?></h4>Users</div></div>
        <div class="col-md-3"><div class="card p-3"><h4><?php echo $totalTickets; ?></h4>Total Tickets</div></div>
        <div class="col-md-3"><div class="card p-3"><h4><?php echo $openTickets; ?></h4>Open Tickets</div></div>
        <div class="col-md-3"><div class="card p-3"><h4><?php echo $completedTickets; ?></h4>Completed</div></div>
    </div>
</div>

</body>
</html>
