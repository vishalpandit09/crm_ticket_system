<?php
require_once __DIR__ . '/../../src/bootstrap.php';
require_once __DIR__ . '/../../src/auth.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid ticket ID");
}

$ticket_id = (int) $_GET['id'];
$user_id   = $_SESSION['user_id'];


$stmt = $pdo->prepare("SELECT * FROM tickets WHERE id = :id AND deleted_at IS NULL LIMIT 1");
$stmt->execute([':id' => $ticket_id]);
$ticket = $stmt->fetch();

if (!$ticket) {
    die("Ticket not found");
}


if ($ticket['assignee_id'] != $user_id) {
    die("Access denied — only the assigned user can update status.");
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $new_status = $_POST['status'] ?? '';


    $allowed = ['pending','inprogress','completed','onhold'];
    if (!in_array($new_status, $allowed, true)) {
        $errors[] = "Invalid status selected.";
    }

    if (empty($errors)) {
        $completed_at = ($new_status === 'completed') ? date('Y-m-d H:i:s') : null;
        $updated_at   = date('Y-m-d H:i:s');

        $stmt = $pdo->prepare("
            UPDATE tickets SET
                status = :status,
                completed_at = :completed_at,
                updated_at = :updated_at
            WHERE id = :id
        ");

        $stmt->execute([
            ':status'       => $new_status,
            ':completed_at' => $completed_at,
            ':updated_at'   => $updated_at,
            ':id'           => $ticket_id
        ]);

        header("Location: view.php?id={$ticket_id}&status_updated=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Ticket Status</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="p-4">
    
<div class="container" style="max-width:480px;">

    <h2 class="mb-4">Update Status — Ticket #<?php echo $ticket['id']; ?></h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $e) echo "<div>" . htmlspecialchars($e) . "</div>"; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Current status</label>
            <input class="form-control" value="<?php echo htmlspecialchars($ticket['status']); ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Change status to</label>
            <select name="status" class="form-control" required>
                <option value="pending"    <?php if($ticket['status']=='pending') echo 'selected'; ?>>Pending</option>
                <option value="inprogress" <?php if($ticket['status']=='inprogress') echo 'selected'; ?>>In Progress</option>
                <option value="completed"  <?php if($ticket['status']=='completed') echo 'selected'; ?>>Completed</option>
                <option value="onhold"     <?php if($ticket['status']=='onhold') echo 'selected'; ?>>On Hold</option>
            </select>
        </div>

        <button class="btn btn-primary w-100">Update Status</button>
    </form>

    <p class="mt-3"><a href="view.php?id=<?php echo $ticket_id; ?>">← Back to Ticket</a></p>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>