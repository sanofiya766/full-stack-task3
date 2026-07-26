<?php
include "db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid User ID.");
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("User not found.");
}

$row = $result->fetch_assoc();

if (isset($_POST['update'])) {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    if (empty($username) || empty($email)) {
        die("All fields are required.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    $update = $conn->prepare("UPDATE users SET username=?, email=? WHERE id=?");
    $update->bind_param("ssi", $username, $email, $id);

    if ($update->execute()) {
        header("Location: manage_users.php");
        exit();
    } else {
        echo "Update Failed.";
    }

    $update->close();
}

$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

<h2>Edit User</h2>

<form method="POST">

    <label>Username</label><br>
    <input type="text" name="username" value="<?php echo htmlspecialchars($row['username']); ?>"><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>"><br><br>

    <input type="submit" name="update" value="Update">

</form>

<br>
<a href="manage_users.php">Back</a>

</body>
</html>