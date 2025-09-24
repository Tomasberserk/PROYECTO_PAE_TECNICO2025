<?php
include '../conexion.php';
// Consulta para obtener estudiantes sin asistir
$result = $conexion->query("SELECT nombre, grado FROM estudiantes WHERE asistencia = 0");
$estudiantes = [];
while ($row = $result->fetch_assoc()) {
    $estudiantes[] = [
        'nombre' => $row['nombre'],
        'grado' => $row['grado']
    ];
}
header('Content-Type: application/json');
echo json_encode($estudiantes);
?>
