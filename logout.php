<?php
session_start();
session_unset();
session_destroy();

// Pinipigilan ang browser na i-cache yung page para sa security
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logout</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f9f9f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { background-color: white; padding: 20px; border: 2px solid black; width: 300px; text-align: center; box-shadow: 10px 10px 0px #000; }
        h1 { background-color: black; color: white; margin: -20px -20px 20px -20px; padding: 15px; }
        p { font-weight: bold; margin: 20px 0; }
        a { display: inline-block; padding: 10px 20px; background-color: black; color: white; text-decoration: none; font-weight: bold; }
        a:hover { background-color: #333; }
    </style>
</head>
<body>
    <div class="container">
        <h1>THANK YOU FOR USING!</h1>
        <p>Your session has ended.</p>
        <a href="login.php">LOGIN AGAIN</a>
    </div>
</body>
</html>