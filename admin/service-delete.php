<?php

require_once 'includes/bootstrap.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("
DELETE FROM services
WHERE id=?
");

$stmt->execute([$id]);

header("Location: services.php");
exit;

?>