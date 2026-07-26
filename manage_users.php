<?php
include "db.php";

$result = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Manage Users</h2>

<a href="dashboard.php">Back</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>

    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['username']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td>
            <a href="edit_user.php?id=<?php echo $row['id']; ?>">Edit</a> |
            <a href="delete_user.php?id=<?php echo $row['id']; ?>">Delete</a>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>