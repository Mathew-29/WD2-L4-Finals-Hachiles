<?php
session_start();
// Kung naka-login na, bawal na siya dito, lipat agad sa landing
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header('Location: landing.php');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'db.php';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (isset($users[$username]) && $users[$username] === $password) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header('Location: landing.php');
        exit;
    } else {
        $message = 'Invalid credentials';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f9f9f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { background-color: white; padding: 20px; border: 2px solid black; width: 300px; box-shadow: 10px 10px 0px #000; }
        h1 { background-color: black; color: white; text-align: center; margin: -20px -20px 20px -20px; padding: 15px; font-size: 24px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid black; background-color: white; box-sizing: border-box; font-weight: bold; }
        button { width: 100%; padding: 12px; background-color: black; color: white; border: none; cursor: pointer; font-weight: bold; text-transform: uppercase; }
        button:hover { background-color: #333; }
        .message { color: white; background: red; text-align: center; padding: 5px; font-size: 14px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>LOGIN</h1>
        <?php if ($message): ?>
            <p class="message"><?php echo $message; ?></p>
        <?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Enter</button>
        </form>
    </div>
</body>
</html>