<?php
session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if ($username == "" || $password == "") {
        $message = "All fields are required.";
    } else {
        $users = loadUsers();

        if (isset($users[$username])) {
            $message = "Username already exists.";
        } else {
            $hashedPassword = hash("sha256", $password);
            $users[$username] = $hashedPassword;
            saveUsers($users);
            $message = "Account created! You can now log in.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Sign Up</title>
</head>
<body>
<h2>Sign Up</h2>

<form method="post">
    <input type="text" name="username" placeholder="Username"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <button type="submit">Register</button>
</form>

<p style="color:red;"><?php echo $message; ?></p>
<a href="login.php">Already have an account? Login</a>

</body>
</html>
