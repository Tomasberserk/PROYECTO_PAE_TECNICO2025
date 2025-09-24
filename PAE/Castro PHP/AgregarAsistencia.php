<?php
$servidor = "localhost";
$usuario = "root";  // Usuario predeterminado
$contrasena = "";   // Contraseña vacía por defecto
$nombre_bd = "db-pae"; // El nombre de tu base de datos
// Conexión a la base de datos
$conexion = new mysqli($servidor, $usuario, $contrasena, $nombre_bd);

// Verifica la conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
//**************************** */

$doc_estudiante = $_POST["qr_data"];
$fechaActual = date("Y-m-d H:i:s");
$asistencia = 1;
$sql = "INSERT INTO pae VALUES (null,?,?,?)";

//CODIGO PARA OBTENER EL ID DE UN ESTUDIANTE A PARTIR DE SU DOCUMENTO DE IDENTIDAD
$sqlObtenerId = "select id_estudiante from estudiante where estudiante.doc_estudiante = '$doc_estudiante'";
$resultadoIdEstudiante = $conexion->query($sqlObtenerId)->fetch_assoc();

$idEstudiante = $resultadoIdEstudiante['id_estudiante'];
//**************************

//CONSULTA PARA AGREGAR UNA NUEVA ASISTENCIA A UN ESTUDIANTE POR SU ID
$prepararSql = $conexion->prepare($sql);

$prepararSql->bind_param("iis", $idEstudiante, $asistencia, $fechaActual);

if ($prepararSql->execute()) {
  echo "Asistencia registrada con éxito.";
  header('Location: admin.php');
} else {
  echo "Error: " . $stmt->error;
}

//CERRARMOS EL PREPATE STATEMENT Y LA CONEXION A LA BD
$prepararSql->close();
$conexion->close();

?>