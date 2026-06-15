<?php
require_once 'db/db.php';

$busqueda = isset($_GET['busqueda']) ? $mysqli->real_escape_string($_GET['busqueda']) : '';
$orden = isset($_GET['orden']) && $_GET['orden'] === 'desc' ? 'DESC' : 'ASC';

$where = '';
if ($busqueda) {
    $where = "WHERE p.nombre LIKE '%$busqueda%' OR p.descripcion LIKE '%$busqueda%'";
}

$sql = "SELECT p.id, p.nombre, p.descripcion, p.precio, p.imagen, f.nombre AS fabricante 
        FROM producto p 
        JOIN fabricante f ON p.id_fabricante = f.id
        $where
        ORDER BY p.precio $orden";

$resultado = $mysqli->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Productos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="index.php">🛒 Catálogo</a>
    <div>
        <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
    </div>
</nav>

<div class="container mt-4">
    <h2>Productos</h2>

    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="busqueda" class="form-control" placeholder="Buscar por nombre o descripción..." value="<?= htmlspecialchars($busqueda) ?>">
        </div>
        <div class="col-md-3">
            <select name="orden" class="form-select">
                <option value="asc" <?= $orden === 'ASC' ? 'selected' : '' ?>>Precio: menor a mayor</option>
                <option value="desc" <?= $orden === 'DESC' ? 'selected' : '' ?>>Precio: mayor a menor</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Buscar</button>
        </div>
        <div class="col-md-1">
            <a href="index.php" class="btn btn-secondary w-100">X</a>
        </div>
    </form>

    <div class="row">
        <?php if ($resultado->num_rows === 0): ?>
            <div class="alert alert-warning">No se encontraron productos.</div>
        <?php endif; ?>
        <?php while ($producto = $resultado->fetch_assoc()): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <?php if ($producto['imagen']): ?>
                    <img src="uploads/<?= htmlspecialchars($producto['imagen']) ?>" class="card-img-top" style="height:200px; object-fit:cover;">
                <?php else: ?>
                    <img src="https://via.placeholder.com/300x200?text=Sin+imagen" class="card-img-top">
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($producto['nombre']) ?></h5>
                    <p class="card-text text-muted"><?= htmlspecialchars($producto['fabricante']) ?></p>
                    <p class="card-text"><?= htmlspecialchars($producto['descripcion']) ?></p>
                    <p class="card-text fw-bold"><?= number_format($producto['precio'], 2) ?> €</p>
                    <a href="detalle.php?id=<?= $producto['id'] ?>" class="btn btn-primary btn-sm">Ver detalle</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
</body>
</html>