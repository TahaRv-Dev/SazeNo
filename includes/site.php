<?php

require_once __DIR__.'/db.php';

$stmt = $pdo->query(
"SELECT * FROM settings LIMIT 1"
);

$site = $stmt->fetch(
PDO::FETCH_ASSOC
);

?>