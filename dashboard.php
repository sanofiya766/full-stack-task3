<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
       <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>

<p>Login Successful.</p>

<br>

<a href="manage_users.php">Manage Users</a>
<br><br>
<a href="logout.php">Logout</a>

</body>
</html>