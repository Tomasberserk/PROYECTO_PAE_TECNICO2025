<?php
session_start();
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contraseña = $_POST['contraseña'];

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $fila = $resultado->fetch_assoc();
        if (password_verify($contraseña, $fila['contraseña'])) {
            $_SESSION['usuario'] = $fila['usuario'];
            echo "<script>alert('Bienvenido, $usuario'); window.location.href='../admin/admin.php';</script>";
        } else {
            echo "<script>alert('Contraseña incorrecta'); window.location.href='acceso.html';</script>";
        }
    } else {
        echo "<script>alert('Usuario no encontrado'); window.location.href='acceso.html';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
