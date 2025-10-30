<?php
    if(!isset($_SESSION)){
        session_start();
    }
    define('DB_NAME', 'loja');
    define('DB_USER', 'root');
    define('DB_PASSWORD', '$Nero7979');
    define('DB_HOST', 'localhost');
    define('DB_PORT', '3306');
    define('ABSPATH',dirname(__FILE__). '/');
    define('BASEURL','/projeto_v3/');
    define('HEADER','include/header.php');
    define('NAV','include/nav.php');
    define('FOOTER','include/footer.php');