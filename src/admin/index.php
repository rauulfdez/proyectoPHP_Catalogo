<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}

require_once '../db/db.php';

$sql = "SELECT p.*, f.nombre AS fabricante 
        FROM producto p 
        JOIN fabricante f ON p.id_fabricante = f.id";
$resultado = $mysqli->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="index.php">⚙️ Admin</a>
    <div>
        <a href="../index.php" class="btn btn-outline-light btn-sm me-2">Ver catálogo</a>
        <a href="../logout.php" class="btn btn-danger btn-sm">Cerrar sesión</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Gestión de Productos</h2>
        <div>
            <a href="fabricantes/index.php" class="btn btn-secondary me-2">Gestionar Fabricantes</a>
            <a href="productos/crear.php" class="btn btn-success">+ Nuevo Producto</a>
        </div>
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Fabricante</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($producto = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= $producto['id'] ?></td>
                <td><?= htmlspecialchars($producto['nombre']) ?></td>
                <td><?= htmlspecialchars($producto['fabricante']) ?></td>
                <td><?= number_format($producto['precio'], 2) ?> €</td>
                <td>
                    <a href="productos/editar.php?id=<?= $producto['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="productos/eliminar.php?id=<?= $producto['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>