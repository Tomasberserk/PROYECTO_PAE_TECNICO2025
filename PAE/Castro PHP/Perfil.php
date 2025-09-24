<?php
// === ESTA ES LA PARTE QUE FALTA ===
// Configuración de la base de datos (¡asegúrate de que los valores sean correctos!)
$servidor = "localhost";
$usuario = "root";  // Usuario predeterminado
$contrasena = "";   // Contraseña vacía por defecto
$nombre_bd = "db-pae";  // El nombre de tu base de datos

// Conexión a la base de datos
$conexion = new mysqli($servidor, $usuario, $contrasena, $nombre_bd);

// Verifica la conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
// === FIN DE LA PARTE FALTANTE ===


// Obtiene el ID del estudiante de la URL
$doc_estudiante = $_GET['id'];

if ($doc_estudiante) {
    // Prepara la consulta para evitar inyección SQL (esto es muy importante)
    $stmt = $conexion->prepare("SELECT * FROM estudiante WHERE doc_estudiante = ?");
    $stmt->bind_param("s", $doc_estudiante);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $estudiante = $resultado->fetch_assoc();
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Perfil de Estudiante</title>
        </head>
        <body>
            <h2>Información del Estudiante</h2>
            <p><strong>Nombre:</strong> <?php echo htmlspecialchars($estudiante['nom_estudiante']); ?></p>
            <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($estudiante['tel_estudiante']); ?></p>
            <p><strong>Correo Electrónico:</strong> <?php echo htmlspecialchars($estudiante['corr_estudiante']); ?></p>
            <p><strong>Grado:</strong> <?php echo htmlspecialchars($estudiante['gra_estudiante']); ?></p>
            <p><strong>Número de documento:</strong> <?php echo htmlspecialchars($doc_estudiante); ?></p>
            <p><strong>QR CODE:</strong> </p>
            <img src="<?php echo $estudiante['qr_estudiante']; ?>" alt="Código QR del estudiante">
        </body>
        </html>
        <?php
    } else {
        echo "<h2>Estudiante no encontrado.</h2>";
    }

    $stmt->close();
} else {
    echo "<h2>Error: no se recibió el ID del estudiante.</h2>";
}

$conexion->close();
?>