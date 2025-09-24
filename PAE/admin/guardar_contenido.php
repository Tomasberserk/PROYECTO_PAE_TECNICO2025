<?php
include '../conexion.php';

$banner1 = $_POST['banner1'];
$banner2 = $_POST['banner2'];
$img_lunes = $_POST['img_lunes'];
$texto_lunes = $_POST['texto_lunes'];
$img_martes = $_POST['img_martes'];
$texto_martes = $_POST['texto_martes'];
$img_miercoles = $_POST['img_miercoles'];
$texto_miercoles = $_POST['texto_miercoles'];
$img_jueves = $_POST['img_jueves'];
$texto_jueves = $_POST['texto_jueves'];
$img_viernes = $_POST['img_viernes'];
$titulo_lunes = $_POST['titulo_lunes'];
$titulo_martes = $_POST['titulo_martes'];
$titulo_miercoles = $_POST['titulo_miercoles'];
$titulo_jueves = $_POST['titulo_jueves'];
$titulo_viernes = $_POST['titulo_viernes'];
$texto_viernes = $_POST['texto_viernes'];

$sql = "UPDATE contenido_pae SET 
  banner1='$banner1', 
  banner2='$banner2', 
  img_lunes='$img_lunes', texto_lunes='$texto_lunes',
  img_martes='$img_martes', texto_martes='$texto_martes',
  img_miercoles='$img_miercoles', texto_miercoles='$texto_miercoles',
  img_jueves='$img_jueves', texto_jueves='$texto_jueves',
  img_viernes='$img_viernes',
  titulo_lunes='$titulo_lunes', titulo_martes='$titulo_martes',
  titulo_miercoles='$titulo_miercoles', titulo_jueves='$titulo_jueves',
  titulo_viernes='$titulo_viernes', texto_viernes='$texto_viernes'
  WHERE id=1";

if (mysqli_query($conexion, $sql)) {
  echo "Contenido actualizado correctamente";
  
} else {
  echo "Error: " . mysqli_error($conexion);
}

mysqli_close($conexion);
?>
