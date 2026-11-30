<?php

function e($value)
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function asset($path)
{
    return SITE_URL.'/assets/'.$path;
}

function csrf_token()
{
    if(
        empty($_SESSION['csrf_token'])
    ){
        $_SESSION['csrf_token'] =
        bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION['csrf_token'];
}

function csrf_check()
{
    if(
        !isset($_POST['csrf_token']) ||
        $_POST['csrf_token']
        !==
        $_SESSION['csrf_token']
    ){
        die('CSRF ERROR');
    }
}

function setting($key){

    global $pdo;

    static $cache = [];

    if(isset($cache[$key])){
        return $cache[$key];
    }

    $stmt = $pdo->prepare("
    SELECT setting_value
    FROM settings
    WHERE setting_key=?
    LIMIT 1
    ");

    $stmt->execute([$key]);

    $value = $stmt->fetchColumn();

    $cache[$key] = $value;

    return $value;
}

?>