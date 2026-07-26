<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>User Login</h2>

<form action="login_process.php" method="POST" onsubmit="return validateLogin()">

    <label>Email:</label><br>
<input type="email" name="email" id="loginEmail" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" id="loginPassword" required><br><br>

    <input type="submit" value="Login">

</form>

<br>

<a href="register.php">New User? Register Here</a>
<script>
function validateLogin() {

    let email = document.getElementById("loginEmail").value.trim();
    let password = document.getElementById("loginPassword").value;

    if (email == "") {
        alert("Email is required");
        return false;
    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        alert("Enter a valid email address");
        return false;
    }

    if (password == "") {
        alert("Password is required");
        return false;
    }

    return true;
}
</script>

</body>
</html>