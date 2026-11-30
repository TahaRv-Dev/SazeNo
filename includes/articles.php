<?php

$stmt = $pdo->prepare(
"SELECT *
FROM articles
WHERE status=1
ORDER BY id DESC
LIMIT 3"
);

$stmt->execute();

$articles = $stmt->fetchAll(
PDO::FETCH_ASSOC
);

?>