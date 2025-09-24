<?php
include '../conexion.php';

// Recibir datos del formulario
$doc   = $_POST['doc_estudiante'];
$nom   = $_POST['nom_estudiante'];
$tel   = $_POST['tel_estudiante'];
$corr  = $_POST['corr_estudiante'];
$gra   = $_POST['gra_estudiante'];
$fecha = date('Y-m-d H:i:s');

// Carpeta destino
$carpetaDestino = __DIR__ . '/img/';
if (!is_dir($carpetaDestino)) {
    mkdir($carpetaDestino, 0777, true);
}

// Inicializar variables
$qr = '';

// QR del estudiante
if (isset($_FILES['qr_estudiante']) && $_FILES['qr_estudiante']['error'] == 0) {
    $nombreQR = basename($_FILES['qr_estudiante']['name']);
    $rutaQR = $carpetaDestino . $nombreQR;
    if (move_uploaded_file($_FILES['qr_estudiante']['tmp_name'], $rutaQR)) {
        $qr = $nombreQR;
    }
}

// Verificar si el documento ya existe
$sql_check_doc = "SELECT id_estudiante FROM estudiante WHERE doc_estudiante = ?";
$stmt_doc = $conexion->prepare($sql_check_doc);
$stmt_doc->bind_param("s", $doc);
$stmt_doc->execute();
$stmt_doc->store_result();
if ($stmt_doc->num_rows > 0) {
    echo "<script>
        alert('El documento ya está registrado. Intenta con otro.');
        window.location.href='admin.php';
    </script>";
    $stmt_doc->close();
    $conexion->close();
    exit;
}
$stmt_doc->close();

// Verificar si el teléfono ya existe
$sql_check_tel = "SELECT id_estudiante FROM estudiante WHERE tel_estudiante = ?";
$stmt_tel = $conexion->prepare($sql_check_tel);
$stmt_tel->bind_param("s", $tel);
$stmt_tel->execute();
$stmt_tel->store_result();
if ($stmt_tel->num_rows > 0) {
    echo "<script>
        alert('El teléfono ya está registrado. Intenta con otro.');
        window.location.href='admin.php';
    </script>";
    $stmt_tel->close();
    $conexion->close();
    exit;
}
$stmt_tel->close();

// Verificar si el correo ya existe
$sql_check = "SELECT id_estudiante FROM estudiante WHERE corr_estudiante = ?";
$stmt = $conexion->prepare($sql_check);
$stmt->bind_param("s", $corr);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Correo ya registrado
    echo "<script>
        alert('El correo ya está registrado. Intenta con otro.');
        window.location.href='admin.php';
    </script>";
    $stmt->close();
    $conexion->close();
    exit;
}
$stmt->close();

// Insertar en la BD
$sql = "INSERT INTO estudiante 
(doc_estudiante, nom_estudiante, tel_estudiante, corr_estudiante, gra_estudiante, qr_estudiante)
VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ssssss", $doc, $nom, $tel, $corr, $gra, $qr);

if ($stmt->execute()) {
    echo "<script>alert('Estudiante registrado correctamente'); window.location.href='admin.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
