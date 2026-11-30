<?php

require_once '../includes/db.php';

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] !== 'POST')
{
    echo json_encode([
        'status'=>false
    ]);
    exit;
}

$fullname = trim($_POST['fullname'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');

if(
!preg_match(
'/^[0-9+\-\s]{8,20}$/',
$phone
)
){
    echo json_encode([
        'status'=>false,
        'message'=>'شماره تماس معتبر نیست'
    ]);
    exit;
}

if(
    empty($fullname) ||
    empty($phone)
){
    echo json_encode([
        'status'=>false,
        'message'=>'اطلاعات ناقص است'
    ]);
    exit;
}

$stmt = $pdo->prepare("
INSERT INTO consultations
(
fullname,
phone,
message
)
VALUES
(
?,
?,
?
)
");

$stmt->execute([
    $fullname,
    $phone,
    $message
]);

echo json_encode([
    'status'=>true,
    'message'=>'ثبت شد'
]);

?>