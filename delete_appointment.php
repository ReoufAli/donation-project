<?php
require_once 'db.php';

$id = $_GET['id'] ?? 0;

$sql = "DELETE FROM appointments WHERE id = $id";

$conn->query($sql);

header("Location: index.php");
exit;
?>
