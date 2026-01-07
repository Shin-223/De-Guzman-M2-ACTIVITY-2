<?php
session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $users = loadUsers();

    if (isset($users[$username])) {
        $hashedPassword = hash("sha256", $password);

        if ($users[$username] === $hashedPassword) {
            $_SESSION["user"] = $username;
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Incorrect password.";
        }
    } else {
        $message = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>
<body>
<h2>Login</h2>

<form method="post">
    <input type="text" name="username" placeholder="Username"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <button type="submit">Login</button>
</form>

<p style="color:red;"><?php echo $message; ?></p>
<a href="signup.php">Create an account</a>

</body>
</html>
