<?php
require 'config/database.php';

echo '<h1>Database Connection Test</h1>';

if ($pdo) {
    echo '<p style="color: green;">Database connection successful!</p>';
} else {
    echo '<p style="color: red;">Database connection failed.</p>';
}

$sql = "SELECT * FROM students";

$stmt = $pdo->query($sql);

$student = $stmt->fetchAll();

echo '<h2>Student List</h2>';

echo '<pre>';
print_r($student);
echo '</pre>';
?>