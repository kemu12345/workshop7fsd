<?php
require 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sid = $_POST['student_id'];
    $name = $_POST['name'];
    $hash = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO students (student_id, name, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $sid, $name, $hash);
    if ($stmt->execute()) { header("Location: login.php"); } 
    else { echo "Error: ID might already exist."; }
}
?>
<h2>Register Student</h2>
<form method="POST">
    <input type="text" name="student_id" placeholder="ID (e.g. S101)" required><br><br>
    <input type="text" name="name" placeholder="Full Name" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Register</button>
</form>
<p>Already have an account? <a href="login.php">Login here</a></p>