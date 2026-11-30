<?php

$stmt = $pdo->prepare(
"SELECT *
FROM testimonials
WHERE status=1
ORDER BY id DESC"
);

$stmt->execute();

$testimonials = $stmt->fetchAll(
PDO::FETCH_ASSOC
);

?>