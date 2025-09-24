<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_estudiante'];
    $doc = $_POST['doc_estudiante'];
    $nombre = $_POST['nom_estudiante'];
    $tel = $_POST['tel_estudiante'];
    $correo = $_POST['corr_estudiante'];
    $grado = $_POST['gra_estudiante'];
    $qr = $_FILES['qr_estudiante']['name'] ?? '';
    $fecha_servicio = $_POST['fecha_servicio'];

    // Obtener QR actual si no se sube uno nuevo
    $sql_actual = "SELECT qr_estudiante FROM estudiante WHERE id_estudiante = ?";
    $stmt_actual = $conexion->prepare($sql_actual);
    $stmt_actual->bind_param("i", $id);
    $stmt_actual->execute();
    $stmt_actual->bind_result($qr_actual);
    $stmt_actual->fetch();
    $stmt_actual->close();

    if ($qr) {
        move_uploaded_file($_FILES['qr_estudiante']['tmp_name'], "img/" . $qr);
    } else {
        $qr = $qr_actual;
    }

    $sql = "UPDATE estudiante SET doc_estudiante=?, nom_estudiante=?, tel_estudiante=?, corr_estudiante=?, gra_estudiante=?, qr_estudiante=?, fecha_servicio=? WHERE id_estudiante=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("issssssi", $doc, $nombre, $tel, $correo, $grado, $qr, $fecha_servicio, $id);

    if ($stmt->execute()) {
        echo "ok";
    } else {
        echo "Error en execute: " . $stmt->error;
    }
    $stmt->close();
    exit;
}
?>