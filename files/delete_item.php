<?php
require 'db.php';
require 'auth.php';
checkAdmin();

$id = $_GET['id'] ?? '';
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM items WHERE id = ?");
    $stmt->execute([$id]);
}
header("Location: items.php");
exit;
?>