<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contraseña = $_POST['contraseña'];

    // Verificar si ya existe
    $check = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $check->bind_param("s", $usuario);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>alert('El usuario ya existe'); window.location.href='acceso.html';</script>";
    } else {
        $hash = password_hash($contraseña, PASSWORD_DEFAULT);
        $insert = $conn->prepare("INSERT INTO usuarios (usuario, contraseña) VALUES (?, ?)");
        $insert->bind_param("ss", $usuario, $hash);
        if ($insert->execute()) {
            echo "<script>alert('Usuario registrado exitosamente'); window.location.href='acceso.html';</script>";
        } else {
            echo "<script>alert('Error al registrar'); window.location.href='acceso.html';</script>";
        }
    }

    $check->close();
    $conn->close();
}
?>
