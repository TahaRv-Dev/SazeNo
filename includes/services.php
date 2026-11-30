<?php

$stmt = $pdo->prepare(

"SELECT * FROM services
WHERE status = 1
ORDER BY sort_order ASC,id DESC"

);

$stmt->execute();

$services = $stmt->fetchAll(
PDO::FETCH_ASSOC
);

?>