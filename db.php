<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = 'sql100.infinityfree.com';
$user = 'if0_40569130';
$password = '5EMbHmzsEAf9wcY';
$dbname = 'if0_40569130_nyamnyan'; 

$conn = new mysqli($host, $user, $password, $dbname);

// Проверка подключения
if ($conn->connect_error) {
    die("Ошибка подключения к БД: " . $conn->connect_error);
}
?>
