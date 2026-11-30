<?php

$stmt = $pdo->prepare(
"SELECT *
FROM portfolio
WHERE status = 1
ORDER BY id DESC"
);

$stmt->execute();

$portfolioItems = $stmt->fetchAll(
PDO::FETCH_ASSOC
);

?>