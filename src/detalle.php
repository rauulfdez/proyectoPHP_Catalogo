<?php
require_once 'db/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT p.*, f.nombre AS fabricante 
        FROM producto p 
        JOIN fabricante f ON p.id_fabricante = f.id 
        WHERE p.id = $id";

$resultado = $mysqli->query($sql);
$producto = $resultado->fetch_assoc();

if (!$producto) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($producto['nombre']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="index.php">🛒 Catálogo</a>
    <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
</nav>

<div class="container mt-4">
    <a href="index.php" class="btn btn-secondary mb-3">← Volver</a>
    <div class="row">
        <div class="col-md-4">
            <?php if ($producto['imagen']): ?>
                <img src="uploads/<?= htmlspecialchars($producto['imagen']) ?>" class="img-fluid rounded">
            <?php else: ?>
                <img src="https://via.placeholder.com/400x300?text=Sin+imagen" class="img-fluid rounded">
            <?php endif; ?>
        </div>
        <div class="col-md-8">
            <h2><?= htmlspecialchars($producto['nombre']) ?></h2>
            <p class="text-muted">Fabricante: <strong><?= htmlspecialchars($producto['fabricante']) ?></strong></p>
            <p><?= htmlspecialchars($producto['descripcion']) ?></p>
            <h4 class="text-primary"><?= number_format($producto['precio'], 2) ?> €</h4>
        </div>
    </div>
</div>
</body>
</html>