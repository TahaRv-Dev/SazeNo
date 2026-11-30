<?php

session_start();

define(
    'ROOT_PATH',
    dirname(__DIR__, 2)
);

require_once ROOT_PATH.'/includes/config.php';
require_once ROOT_PATH.'/includes/functions.php';
require_once ROOT_PATH.'/includes/db.php';
require_once ROOT_PATH.'/includes/site.php';

?>