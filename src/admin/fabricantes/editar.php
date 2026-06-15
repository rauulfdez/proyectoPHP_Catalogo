<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../db/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$resultado = $mysqli->query("SELECT * FROM fabricante WHERE id = $id");
$fabricante = $resultado->fetch_assoc();

if (!$fabricante) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $sql = "UPDATE fabricante SET nombre='$nombre' WHERE id=$id";
    if ($mysqli->query($sql)) {
        header('Location: index.php');
        exit;
    } else {
        $error = 'Error al actualizar el fabricante';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Fabricante</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="../index.php">⚙️ Admin</a>
    <a href="index.php" class="btn btn-outline-light btn-sm">← Volver</a>
</nav>

<div class="container mt-4">
    <h2>Editar Fabricante</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($fabricante['nombre']) ?>" required>
        </div>
        <button type="submit" class="btn btn-warning">Guardar cambios</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>