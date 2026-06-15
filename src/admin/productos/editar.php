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

if (!$producto) {
    header('Location: ../index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $id_fabricante = $_POST['id_fabricante'];
    $imagen = $producto['imagen'];

    if ($_FILES['imagen']['name']) {
        $imagen = basename($_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], '../../uploads/' . $imagen);
    }

    $sql = "UPDATE producto SET 
                nombre='$nombre', 
                descripcion='$descripcion', 
                precio='$precio', 
                imagen='$imagen', 
                id_fabricante='$id_fabricante' 
            WHERE id=$id";

    if ($mysqli->query($sql)) {
        header('Location: ../index.php');
        exit;
    } else {
        $error = 'Error al actualizar el producto';
    }
}

$fabricantes = $mysqli->query("SELECT * FROM fabricante");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="../index.php">⚙️ Admin</a>
    <a href="../index.php" class="btn btn-outline-light btn-sm">← Volver</a>
</nav>

<div class="container mt-4">
    <h2>Editar Producto</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Precio</label>
            <input type="number" name="precio" step="0.01" class="form-control" value="<?= $producto['precio'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Fabricante</label>
            <select name="id_fabricante" class="form-select" required>
                <?php while ($f = $fabricantes->fetch_assoc()): ?>
                    <option value="<?= $f['id'] ?>" <?= $f['id'] == $producto['id_fabricante'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($f['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Imagen actual</label><br>
            <?php if ($producto['imagen']): ?>
                <img src="../../uploads/<?= htmlspecialchars($producto['imagen']) ?>" style="height:80px;" class="mb-2 d-block">
            <?php else: ?>
                <span class="text-muted">Sin imagen</span><br>
            <?php endif; ?>
            <input type="file" name="imagen" class="form-control mt-2" accept="image/*">
        </div>
        <button type="submit" class="btn btn-warning">Guardar cambios</button>
        <a href="../index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>