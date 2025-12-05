<?php
require_once __DIR__ . '/../../src/bootstrap.php';
require_once __DIR__ . '/../../src/auth.php';

$errors = [];

$users = $pdo->query("SELECT id, name FROM users WHERE role='user'")->fetchAll();


if($_SERVER['REQUEST_METHOD'] === 'POST'){


    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? "");
    $status = $_POST['status'] ?? 'pending';
    $assignee_id = !empty($_POST['assignee_id']) ? intval($_POST['assignee_id']) : null;
    $author_id = $_SESSION['user_id'];


    if($name === '') $errors[] ="Ticket name is required";
    if(!in_array($status, ['pending', 'inprogress', 'completed','onhold'])) {
        $errors[] ="Invalid status";
    }


    $file_path = null;

    if(!empty($_FILES['attachment']['name'])) {


        $allowed = ['jpg','jpeg','png','pdf','doc','docx'];
        $ext = strtolower(pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION));

        if(!in_array($ext,$allowed)) {
            $errors[] ="Invalid file type (allowed: jpg, png, pdf, doc)";
        }

        if($_FILES['attachment']['size'] > 5*1024*1024) {
            $errors[] ="File size is too large (max 5mb)";
        }

        if(empty($errors)) {
            $fileName = time() . "_" . basename($_FILES['attachment']['name']);
            $destination = __DIR__ . '/../../storage/uploads/' . $fileName;

            if(move_uploaded_file($_FILES['attachment']['tmp_name'], $destination)) {
                $file_path = "storage/uploads/" . $fileName;
            }
            else {
                $errors[] ="Failed to upload files";
            }
        }
    }

    if(empty($errors)) {

        $stmt = $pdo->prepare("INSERT INTO tickets 
            (name, description, status, file_path, author_id, assignee_id)
            VALUES (:name, :description, :status, :file_path, :author_id, :assignee_id)");
        
        $stmt->execute([
            ':name'    => $name,
            ':description' => $description,
            ':status'     => $status,
            ':file_path'  => $file_path,
            ':author_id'  => $author_id,
            ':assignee_id' => $assignee_id
           // ':assigned_at' => $assignee_id ? date('Y-m-d H:i:s') : null

        ]);

        header("Location: list.php?created=1");
        exit;
    }
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Created Ticket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="p-4">

<div class="container" style="max-width: 650px;">

    <h2 class="mb-4">Create Ticket</h2>


    <?php if(!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $e) echo "<div>$e</div>"; ?>
        </div>
    <?php endif; ?>


    <form method="POST" action="" enctype="multipart/form-data">

        <div class="mb-3">
            <label class="form-label">Ticket Name</label>
            <input name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="pending">Pending</option>
                <option value="inprogress">In Progress</option>
                <option value="completed">Completed</option>
                <option value="onhold">On Hold</option>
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


        <div class="mb-3">
            <label class="form-label">Attachment</label>
            <input type="file" name="attachment" class="form-control">
        </div>

        <button class="btn btn-primary w-100">Create Ticket</button>

    </form>

    <p class="mt-3"><a href="list.php">Back to Ticket List</a></p>
</div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</body>
</html>