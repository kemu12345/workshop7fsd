<?php
session_start();
if (!isset($_SESSION['logged_in'])) { header("Location: login.php"); exit(); }


$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : "light";
$bg = ($theme == "dark") ? "#222" : "#f4f4f4";
$color = ($theme == "dark") ? "#fff" : "#333";
?>
<html>
<body style="background-color: <?php echo $bg; ?>; color: <?php echo $color; ?>; font-family: sans-serif;">
    <h1>Welcome, <?php echo $_SESSION['user_name']; ?>!</h1>
    <nav>
        <a href="dashboard.php" style="color:orange">Dashboard</a> | 
        <a href="preference.php" style="color:orange">Settings (Theme)</a> | 
        <a href="logout.php" style="color:red">Logout</a>
    </nav>
    <hr>
    <h3>Your Academic Overview</h3>
    <p>This is your private portal. Use the settings to change the look and feel.</p>
</body>
</html>