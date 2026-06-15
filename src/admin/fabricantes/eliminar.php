<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../db/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$mysqli->query("DELETE FROM fabricante WHERE id = $id");

header('Location: index.php');
exit;
?>