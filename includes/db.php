<?php

$host = "localhost";

$user = "tahara_sazeno_admin";

$pass = "qaSs%gh01Agh";

$db = "tahara_sazeno";

try{

    $pdo = new PDO(

        "mysql:host=$host;dbname=$db;charset=utf8mb4",

        $user,

        $pass

    );

    $pdo->setAttribute(

        PDO::ATTR_ERRMODE,

        PDO::ERRMODE_EXCEPTION

    );

}catch(PDOException $e){

    die($e->getMessage());

}

?>