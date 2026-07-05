<?php
session_start();

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === 'Ajay' && $password === '2252') {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid Admin Username or Password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Admin Login</h1>
</header>

<nav>
    <a href="index.html">Home</a>
</nav>

<section>
    <h2>Login to Admin Panel</h2>
    <?php if ($error != "") echo "<p style='color:red;'>$error</p>"; ?>
    <form action="admin_login.php" method="post">
        <input type="text" name="username" placeholder="Admin Username" required><br><br>
        <input type="password" name="password" placeholder="Admin Password" required><br><br>
        <button type="submit">Login</button>
    </form>
</section>

</body>
</html>
