<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../db/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$resultado = $mysqli->query("SELECT * FROM producto WHERE id = $id");
$producto = $resultado->fetch_assoc();

if ($producto) {
    if ($producto['imagen'] && file_exists('../../uploads/' . $producto['imagen'])) {
        unlink('../../uploads/' . $producto['imagen']);
    }
    $mysqli->query("DELETE FROM producto WHERE id = $id");
}

header('Location: ../index.php');
exit;
?>