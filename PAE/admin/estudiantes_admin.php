<?php
include '../conexion.php';

// Buscador
$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : '';
$sql = "SELECT * FROM estudiante";
if ($busqueda) {
    $sql .= " WHERE nom_estudiante LIKE '%$busqueda%'";
}
$result = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Estudiantes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Gestión de Estudiantes</h2>
    <form method="get" class="mb-3">
        <input type="text" name="busqueda" class="form-control" placeholder="Buscar por nombre" value="<?php echo htmlspecialchars($busqueda); ?>">
        <button type="submit" class="btn btn-primary mt-2">Buscar</button>
        <a href="estudiantes_admin.php" class="btn btn-secondary mt-2">Ver todos</a>
    </form>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Documento</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Dirección</th>
                <th>Grado</th>
                <th>QR</th>
                <th>Foto</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id_estudiante']; ?></td>
                <td><?php echo $row['doc_estudiante']; ?></td>
                <td><?php echo $row['nom_estudiante']; ?></td>
                <td><?php echo $row['tel_estudiante']; ?></td>
                <td><?php echo $row['ema_estudiante']; ?></td>
                <td><?php echo $row['dir_estudiante']; ?></td>
                <td><?php echo $row['gra_estudiante']; ?></td>
                <td><?php echo $row['qr_estudiante']; ?></td>
                <td>
                    <?php if ($row['foto_estudiante']): ?>
                        <img src="img/<?php echo $row['foto_estudiante']; ?>" width="40">
                    <?php endif; ?>
                </td>
                <td>
                    <a href="editar_estudiante.php?id=<?php echo $row['id_estudiante']; ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="eliminar_estudiante.php?id=<?php echo $row['id_estudiante']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este estudiante?');">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>