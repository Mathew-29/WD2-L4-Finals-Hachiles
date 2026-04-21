<?php
session_start();
// Security Check: Kung hindi naka-login, balik sa login.php
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}
$name = $_SESSION['username'];
$session_id = session_id();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Landing Page</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f9f9f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { background-color: white; padding: 20px; border: 2px solid black; width: 400px; text-align: center; box-shadow: 10px 10px 0px #000; }
        h1 { background-color: black; color: white; margin: -20px -20px 20px -20px; padding: 15px; }
        .info { text-align: left; background: #eee; padding: 15px; border: 1px dashed black; margin-bottom: 20px; word-break: break-all; }
        a { display: inline-block; padding: 10px 25px; background-color: black; color: white; text-decoration: none; font-weight: bold; border: 2px solid black; }
        a:hover { background-color: white; color: black; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome, <?php echo htmlspecialchars($name); ?>!</h1>
        <div class="info">
            <p><strong>Status:</strong> Session Active</p>
            <p><strong>User:</strong> <?php echo htmlspecialchars($name); ?></p>
            <p><strong>Session ID:</strong><br> <?php echo htmlspecialchars($session_id); ?></p>
        </div>
        <a href="logout.php">LOGOUT</a>
    </div>
</body>
</html>