<?php
session_start();
if (!isset($_SESSION['logged_in'])) { header("Location: login.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $val = $_POST['theme'];
    setcookie('theme', $val, time() + (86400 * 30), "/"); 
    header("Location: dashboard.php");
}
?>
<h2>Change Theme Preference</h2>
<form method="POST">
    <select name="theme">
        <option value="light">Light Mode</option>
        <option value="dark">Dark Mode</option>
    </select>
    <button type="submit">Apply Theme</button>
</form>
<a href="dashboard.php">Back to Dashboard</a>