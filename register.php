<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>User Registration</h2>

    <form action="register_process.php" method="POST" onsubmit="return validateForm()">

    <label>Username:</label><br>
    <input type="text" name="username" id="username"><br><br>
    

    <label>Email:</label><br>
   <input type="email" name="email" id="email"><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" id="password"><br><br>
    <label>Confirm Password:</label><br>
<input type="password" id="confirmPassword"><br><br>

    <input type="submit" value="Register">

</form>

<br>

<a href="login.php">Already have an account? Login</a>
<script>
function validateForm() {

    let username = document.getElementById("username").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirmPassword").value;

    if (username == "") {
        alert("Username is required");
        return false;
    }

    if (email == "") {
        alert("Email is required");
        return false;
    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        alert("Enter a valid email address");
        return false;
    }

    if (password.length < 6) {
        alert("Password must be at least 6 characters");
        return false;
    }

    if (password != confirmPassword) {
        alert("Passwords do not match");
        return false;
    }

    return true;
}
</script>

</body>
</html>