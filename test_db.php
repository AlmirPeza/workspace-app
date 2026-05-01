<?php
require_once 'php/db.php';
echo "Database connected successfully on " . $_SERVER['SERVER_NAME'] . "!";
$conn->close();
?>