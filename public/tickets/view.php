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


if ($ticket['author_id'] != $user_id && $ticket['assignee_id'] != $user_id && $_SESSION['role'] !== 'admin') {
    die("Access denied");
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Ticket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    

<div class="container" style="max-width: 700px;">

    <h2 class="mb-4">Ticket #<?php echo $ticket['id']; ?></h2>

    <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-success">Ticket updated successfully.</div>
    <?php endif; ?>

    <?php if (isset($_GET['status_updated'])): ?>
        <div class="alert alert-success">Status updated successfully.</div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">

            <p><strong>Name:</strong><br><?php echo htmlspecialchars($ticket['name']); ?></p>


            <p><strong>Description:</strong></p>
            <p id="shortDesc"><?= substr($ticket['description'], 0, 150) ?>...</p>
            <p id="fullDesc" style="display:none;"><?= nl2br(htmlspecialchars($ticket['description'])); ?></p>
            <button id="toggleBtn" class="btn btn-link p-0">View More</button>


            <p><strong>Status:</strong> <?php echo $ticket['status']; ?></p>

            <p><strong>Author (User ID):</strong> <?php echo $ticket['author_id']; ?></p>

            <p><strong>Assignee (User ID):</strong>
                <?php echo $ticket['assignee_id'] ? $ticket['assignee_id'] : 'None'; ?>
            </p>

            <p><strong>Created At:</strong> <?php echo $ticket['created_at']; ?></p>

            <p><strong>Updated At:</strong>
                <?php echo $ticket['updated_at'] ? $ticket['updated_at'] : 'Not updated'; ?>
            </p>

            <p><strong>Completed At:</strong>
                <?php echo $ticket['completed_at'] ? $ticket['completed_at'] : 'Not completed'; ?>
            </p>

            <?php if (!empty($ticket['file_path'])): ?>
                <p><strong>Attachment:</strong><br>
                    <a href="/crm-ticket-system/<?php echo $ticket['file_path']; ?>" class="btn btn-sm btn-secondary" download>
                        Download Attachment
                    </a>
                </p>
            <?php endif; ?>

            <div class="mt-3">

                
                <?php if ($ticket['author_id'] == $user_id): ?>
                    <a href="edit.php?id=<?php echo $ticket['id']; ?>" class="btn btn-warning btn-sm">
                        Edit Ticket
                    </a>
                <?php endif; ?>

                
                <?php if ($ticket['assignee_id'] == $user_id): ?>
                    <a href="status.php?id=<?php echo $ticket['id']; ?>" class="btn btn-info btn-sm">
                        Update Status
                    </a>
                <?php endif; ?>

                <a href="list.php" class="btn btn-secondary btn-sm">
                    Back to List
                </a>

            </div>

        </div>
    </div>

</div>

<script>
const btn = document.getElementById("toggleBtn");
const full = document.getElementById("fullDesc");
const short = document.getElementById("shortDesc");

btn.onclick = () => {
    if (full.style.display === "none") {
        full.style.display = "block";
        short.style.display = "none";
        btn.innerText = "View Less";
    } else {
        full.style.display = "none";
        short.style.display = "block";
        btn.innerText = "View More";
    }
};
</script>
    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>