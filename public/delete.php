<?php
require '../db.php';

$id = $_GET['id'] ;

if (!$id) {
    die("Invalid student ID");
}

$stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
$stmt->execute([$id]);
echo "<script>alert('Deleted Successfully!');</script>";


