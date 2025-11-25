<?php
require_once __DIR__ . '/../src/bootstrap.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';


    if($name === '') $errors[] ="Name is required";
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] ="Valid email is required";
    if(strlen($password) < 6) $errors[] ="Password must be at least 6 characters";


    if(empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");

        try {
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => $hash
            ]);

            header("Location: login.php?registered=1");
            exit;
        }

        catch (PDOException $e) {
            $errors[] = "email already exists";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="p-4">

<div class="container" style="max-width: 500px;">

    <h2 class="mb-4">Register</h2>

    <?php if(!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $e) echo "<div>$e</div>"; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST">

        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password (min 6 chars)</label>
            <input name="password" type="password" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100">Register</button>
    </form>


    <p class="mt-3">
        Already have an account? <a href="login.php">Login</a>
    </p>


</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</body>
</html>
