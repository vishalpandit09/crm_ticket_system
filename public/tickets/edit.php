<?php
require_once __DIR__ . '/../../src/bootstrap.php';
require_once __DIR__ . '/../../src/auth.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid ticket ID");
}

$ticket_id = (int) $_GET['id'];
$user_id   = $_SESSION['user_id'];

$users = $pdo->query("SELECT id, name FROM users WHERE role='user'")->fetchAll();


$stmt = $pdo->prepare("SELECT * FROM tickets WHERE id = :id AND deleted_at IS NULL LIMIT 1");
$stmt->execute([':id' => $ticket_id]);
$ticket = $stmt->fetch();

if (!$ticket) {
    die("Ticket not found");
}


if ($ticket['author_id'] != $user_id && $_SESSION['role'] !== 'admin') {
    die("Access denied — only the author can edit this ticket.");
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? 'pending';
    $assignee_id = !empty($_POST['assignee_id']) ? intval($_POST['assignee_id']) : null;

    if ($name === '') $errors[] = "Ticket name is required";
    if (!in_array($status, ['pending','inprogress','completed','onhold'])) {
        $errors[] = "Invalid status";
    }

    
    $file_path = $ticket['file_path']; 

    if (!empty($_FILES['attachment']['name'])) {

        $allowed = ['jpg','jpeg','png','pdf','doc','docx'];
        $ext = strtolower(pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $errors[] = "Invalid file type";
        }

        if ($_FILES['attachment']['size'] > 5 * 1024 * 1024) {
            $errors[] = "File too large (max 5MB)";
        }

        if (empty($errors)) {
            $newFile = time() . "_" . basename($_FILES['attachment']['name']);
            $destination = __DIR__ . '/../../storage/uploads/' . $newFile;

            if (move_uploaded_file($_FILES['attachment']['tmp_name'], $destination)) {
                $file_path = "storage/uploads/" . $newFile;
            } else {
                $errors[] = "Failed to upload new file";
            }
        }
    }

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            UPDATE tickets SET 
                name = :name,
                description = :description,
                status = :status,
                assignee_id = :assignee_id,
                file_path = :file_path,
                updated_at = :updated_at
            WHERE id = :id
        ");

        $stmt->execute([
            ':name'        => $name,
            ':description' => $description,
            ':status'      => $status,
            ':assignee_id' => $assignee_id,
            ':file_path'   => $file_path,
            ':updated_at'  => date('Y-m-d H:i:s'),
            ':id'          => $ticket_id
        ]);

        header("Location: view.php?id=$ticket_id&updated=1");
        exit;
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Ticket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="p-4">

<div class="container" style="max-width: 650px;">

    <h2 class="mb-4">Edit Ticket</h2>

    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $e) echo "<div>$e</div>"; ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label class="form-label">Ticket Name</label>
            <input name="name" class="form-control" value="<?php echo htmlspecialchars($ticket['name']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4"><?php 
                echo htmlspecialchars($ticket['description']); 
            ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="pending"     <?php if($ticket['status']=='pending') echo 'selected'; ?>>Pending</option>
                <option value="inprogress"  <?php if($ticket['status']=='inprogress') echo 'selected'; ?>>In Progress</option>
                <option value="completed"   <?php if($ticket['status']=='completed') echo 'selected'; ?>>Completed</option>
                <option value="onhold"      <?php if($ticket['status']=='onhold') echo 'selected'; ?>>On Hold</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Assign To (User Name)</label>
            <select name="assignee_id" class="form-control">
                <option value="">Select User</option>
                <?php foreach ($users as $u): ?>
                    <option value="<?= $u['id'] ?>" 
                        <?= ($ticket['assignee_id'] ?? '') == $u['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($u['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Attachment</label><br>

            <?php if ($ticket['file_path']): ?>
                <small class="text-muted">Current file: <?php echo basename($ticket['file_path']); ?></small><br>
            <?php endif; ?>

            <input type="file" name="attachment" class="form-control">
        </div>

        <button class="btn btn-primary w-100">Save Changes</button>

    </form>

    <p class="mt-3"><a href="view.php?id=<?php echo $ticket_id; ?>">Back to Ticket</a></p>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>  
</body>
</html>
