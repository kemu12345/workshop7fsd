<?php
$conn = new mysqli("localhost", "root", "", "portal_grades");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
?>