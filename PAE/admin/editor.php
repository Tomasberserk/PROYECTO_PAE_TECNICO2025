<?php
include '../conexion.php';

// Consulta para obtener los datos actuales
$sql = "SELECT * FROM contenido_pae WHERE id=1";
$result = mysqli_query($conexion, $sql);
$contenido = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editor de Contenido PAE</title>
  <style>
    body {
      background-color: #555;
      font-family: Arial, sans-serif;
      color: white;
      padding: 20px;
    }
    input, textarea {
      width: 100%;
      padding: 8px;
      margin-bottom: 15px;
    }
    label {
      font-weight: bold;
    }
    button {
      background-color: #4CAF50;
      color: white;
      padding: 10px;
      border: none;
      cursor: pointer;
    }
    #alerta {
      display: none;
      background: #4CAF50;
      color: white;
      padding: 10px;
      margin-top: 10px;
      border-radius: 5px;
      text-align: center;
    }
  </style>

</head>
<body>
  <h1>Editor de Contenido - Admin PAE</h1>
  <form id="formContenido" action="guardar_contenido.php" method="POST">

    <label>Banner 1</label>
    <input type="text" name="banner1" value="<?php echo htmlspecialchars($contenido['banner1'] ?? ''); ?>">

    <label>Banner 2</label>
    <input type="text" name="banner2" value="<?php echo htmlspecialchars($contenido['banner2'] ?? ''); ?>">

    <label>Img lunes</label>
    <input type="text" name="img_lunes" value="<?php echo htmlspecialchars($contenido['img_lunes'] ?? ''); ?>">

    <label>Texto lunes</label>
    <textarea name="texto_lunes"><?php echo htmlspecialchars($contenido['texto_lunes'] ?? ''); ?></textarea>

    <label>Img martes</label>
    <input type="text" name="img_martes" value="<?php echo htmlspecialchars($contenido['img_martes'] ?? ''); ?>">

    <label>Texto martes</label>
    <textarea name="texto_martes"><?php echo htmlspecialchars($contenido['texto_martes'] ?? ''); ?></textarea>

    <label>Img miercoles</label>
    <input type="text" name="img_miercoles" value="<?php echo htmlspecialchars($contenido['img_miercoles'] ?? ''); ?>">

    <label>Texto miercoles</label>
    <textarea name="texto_miercoles"><?php echo htmlspecialchars($contenido['texto_miercoles'] ?? ''); ?></textarea>

    <label>Img jueves</label>
    <input type="text" name="img_jueves" value="<?php echo htmlspecialchars($contenido['img_jueves'] ?? ''); ?>">

    <label>Texto jueves</label>
    <textarea name="texto_jueves"><?php echo htmlspecialchars($contenido['texto_jueves'] ?? ''); ?></textarea>

    <label>Img viernes</label>
    <input type="text" name="img_viernes" value="<?php echo htmlspecialchars($contenido['img_viernes'] ?? ''); ?>">

    <label>Titulo lunes</label>
    <input type="text" name="titulo_lunes" value="<?php echo htmlspecialchars($contenido['titulo_lunes'] ?? ''); ?>">

    <label>Titulo martes</label>
    <input type="text" name="titulo_martes" value="<?php echo htmlspecialchars($contenido['titulo_martes'] ?? ''); ?>">

    <label>Titulo miercoles</label>
    <input type="text" name="titulo_miercoles" value="<?php echo htmlspecialchars($contenido['titulo_miercoles'] ?? ''); ?>">

    <label>Titulo jueves</label>
    <input type="text" name="titulo_jueves" value="<?php echo htmlspecialchars($contenido['titulo_jueves'] ?? ''); ?>">

    <label>Titulo viernes</label>
    <input type="text" name="titulo_viernes" value="<?php echo htmlspecialchars($contenido['titulo_viernes'] ?? ''); ?>">

    <label>Texto viernes</label>
    <textarea name="texto_viernes"><?php echo htmlspecialchars($contenido['texto_viernes'] ?? ''); ?></textarea>

    <button type="button" onclick="guardarContenido()">Guardar Cambios</button>  
  </form>
  <div id="alerta" style="display:none; background: #4CAF50; color: white; padding: 10px; margin-top: 10px; border-radius: 5px; text-align: center;">
    Contenido actualizado correctamente. Redirigiendo...
  </div>
    <script>
function guardarContenido() {
  var form = document.getElementById('formContenido');
  var formData = new FormData(form);

  fetch('guardar_contenido.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.text())
  .then(resp => {
    if(resp.includes("Contenido actualizado correctamente")) {
      document.getElementById('alerta').style.display = 'block';
      setTimeout(function() {
        window.location.href = 'admin.php';
      }, 3000);
    } else {
      alert(resp);
    }
  });
}
</script>
</body>
</html>
