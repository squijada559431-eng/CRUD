<?php
include "pdo.php";

// Check if id is provided
if (!isset($_GET['id'])) {
    header("Location: view.php");
    exit;
}

$id = $_GET['id'];

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "User not found.";
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $firstname = trim($_POST["firstname"]);
    $lastname = trim($_POST["lastname"]);

    $stmt = $pdo->prepare("UPDATE users SET firstname = ?, lastname = ? WHERE id = ?");
    $stmt->execute([$firstname, $lastname, $id]);

    header("Location: view.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card p-4 shadow-sm">
            <h3>Edit User</h3>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text" name="firstname" class="form-control"
                        value="<?php echo htmlspecialchars($user['firstname']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="lastname" class="form-control"
                        value="<?php echo htmlspecialchars($user['lastname']); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Update User</button>
                <a href="view.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>

</html>