<?php

require_once '../includes/bootstrap.php';
csrf_check();

$email = trim($_POST['email'] ?? '');

$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare(
"
SELECT *
FROM users
WHERE email=?
LIMIT 1
"
);

$stmt->execute([
    $email
]);

$user = $stmt->fetch(
PDO::FETCH_ASSOC
);

if(
    !$user ||
    !password_verify(
        $password,
        $user['password']
    )
){
    header(
        "Location: ../login.php"
    );
    exit;
}

session_regenerate_id(true);

$_SESSION['admin_id'] =
$user['id'];

$_SESSION['admin_name'] =
$user['fullname'];

header(
    "Location: ../dashboard.php"
);

exit;

?>