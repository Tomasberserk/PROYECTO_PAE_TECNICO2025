<?php
// Incluye la librería para generar códigos QR (verifica que la ruta sea correcta)
include('packages/phpqrcode/qrlib.php');

// Configuración de la base de datos (¡asegúrate de que los valores son correctos!)
$servidor = "localhost";
$usuario = "root";  // Usuario predeterminado
$contrasena = "";   // Contraseña vacía por defecto
$nombre_bd = "pae"; // El nombre de tu base de datos
// Conexión a la base de datos
$conexion = new mysqli($servidor, $usuario, $contrasena, $nombre_bd);

// Verifica la conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// 1. REVISA ESTA URL BASE
// Reemplaza 'nombre_de_tu_carpeta' con el nombre de la carpeta donde guardaste tus archivos.
$url_base = "http://localhost/PROYECTO_PAE_TECNICO2025/PAE/Castro%20PHP%20%20/Perfil.php?id="; 

// Consulta a la base de datos para obtener los IDs de los estudiantes
$sql = "SELECT doc_estudiante FROM estudiante";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    if (!file_exists('qrcodes')) {
        mkdir('qrcodes');
    }

    while($fila = $resultado->fetch_assoc()) {
        $doc_estudiante = $fila['doc_estudiante'];
        $url_qr = $url_base . $doc_estudiante;
        $ruta_archivo_qr = "qrcodes/estudiante_" . $doc_estudiante . ".png";


        // Genera el código QR
        QRcode::png($doc_estudiante, $ruta_archivo_qr);

        echo "QR generado para el estudiante con documento: " . $doc_estudiante . "<br>";
        echo '<img src="qrcodes/estudiante_' . $doc_estudiante . '.png" alt="Código QR del estudiante">';

        $sqlUpdate = "UPDATE estudiante SET `qr_estudiante` = '" . $ruta_archivo_qr . "' WHERE `doc_estudiante` = '" . $doc_estudiante . "'";

        if($conexion->query($sqlUpdate) === TRUE){
            echo "Se actualizaron correctamente!";
        }
         else {
            echo "Error al actualizar registro: " . $conn->error . "<br>";
        }

        
    }
} else {
    echo "No se encontraron estudiantes en la base de datos.";
}

$conexion->close();
?>