<?php

require_once 'includes/bootstrap.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM portfolio WHERE id=?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if($item && $item['image']){

unlink('../uploads/portfolio/'.$item['image']);

}

$stmt = $pdo->prepare("DELETE FROM portfolio WHERE id=?");
$stmt->execute([$id]);

header("Location: portfolio.php");
exit;

?>