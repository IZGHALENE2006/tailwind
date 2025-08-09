<?php 
$servername = "localhost";
$username="root";
$password="123456";
$dbnname="moraja3ti_db";

$conx = new mysqli($servername, $username, $password, $dbnname);

if ($conx->connect_error) {
    die("فشل الاتصال: " . $conx->connect_error);
};



?>