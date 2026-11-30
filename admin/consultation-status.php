<?php

require_once 'includes/bootstrap.php';

$id = $_GET['id'] ?? 0;
$status = $_GET['status'] ?? 'new';

$stmt = $pdo->prepare("
UPDATE consultations
SET status=?
WHERE id=?
");

$stmt->execute([$status, $id]);

header("Location: consultations.php");
exit;
?>