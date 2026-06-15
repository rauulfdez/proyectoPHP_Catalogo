<?php
$host = 'mysql';
$dbname = 'catalogo';
$username = 'root';
$password = 'root';

$mysqli = new mysqli($host, $username, $password, $dbname);

if ($mysqli->connect_error) {
    die('Error de conexión: ' . $mysqli->connect_error);
}

$mysqli->set_charset('utf8');
?>