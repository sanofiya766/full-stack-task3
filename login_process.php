<?php
session_start();
include "db.php";

$email = trim($_POST['email']);
$password = trim($_POST['password']);

if (empty($email) || empty($password)) {
    die("Email and Password are required.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format.");
}

$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 1) {

    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {

        $_SESSION['username'] = $row['username'];
        $_SESSION['id'] = $row['id'];

        header("Location: dashboard.php");
        exit();

    } else {

        echo "Incorrect Password.";

    }

} else {

    echo "User not found.";

}

$stmt->close();
$conn->close();
?>