<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-panel {
            border: 1px solid #04BF55;
            border-radius: 10px;
            padding: 10px;
            text-align: center;
            background: #f9f9f9;
            float: none;
            margin-right: 0;
            margin-bottom: 10px;
            display: inline-block;
            vertical-align: top;
            min-width: 180px;
            max-width: 220px;
        }

        .numero {
            font-size: 2rem;
            font-weight: bold;
            margin-top: 10px;
            color: #999;
        }

        .boton-inicio {
            margin-top: 40px;
        }
        
        .boton-QR {
            margin-top: 40px;
        }

        .boton-inicio button {
            border-radius: 30px;
            background-color: #ddd;
            border: none;
            padding: 10px 25px;
            font-weight: bold;
        }

        .logout {
            position: absolute;
            top: 20px;
            right: 30px;
        }

        .logout a {
            color: white;
            background: #dc3545;
            padding: 8px 15px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
        }
    

        .form-container {
            width: 30%;
            padding: 20px;
            background-color: #f4f4f4;
            border-right: 4px solid #ccc;
            position: absolute;
            left: 0;
            top: 300px; /* Ajusta este valor si el título "PANEL ADMIN" cambia de posición */
            min-height: 400px;
        }
        .form-container h2 {
            text-align: center;
        }
        .form-container input, 
        .form-container textarea, 
        .form-container button {
            width: 100%;
            margin-bottom: 10px;
            padding: 8px;
        }
        .container.mt-4 {
    position: absolute;
    right: 0;
    top: 300px; /* Ajusta según la altura de tu header */
    width: 63%;
    padding: 20px;
    background: #fff;
    min-height: 400px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
    border-radius: 10px;
}   

.row.justify-content-center.gap-3 {
    display: flex !important;
    justify-content: center !important; /* Centra las cards */
    gap: 30px;
}
    </style>
</head>

<body class="d-flex flex-column align-items-center  min-vh-100" style="
    width: 1600px;"
>

<!-- Menú -->
<div style="background-color: #04BF55; padding: 20px 1200px; display: flex; align-items: center; justify-content: space-between;">
    <a href="./inicio.php" style="font-size: 28px; color: white; text-decoration: none;">
        <i class="bi bi-house-fill"></i>
    </a>
    <div style="display: flex; gap: 0;">
        <a href="../inicio.php" style="background-color: #04B24F; color: white; padding: 10px 20px; border-radius: 25px 0 0 25px; text-decoration: none; font-weight: 600;">Inicio</a>
        <a href="../acceso/acceso.html" style="background-color: #04B24F; color: white; padding: 10px 20px; border-radius: 0 25px 25px 0; text-decoration: none; font-weight: 600;">Acceso</a>
    </div>
</div>

    <div class="logout">
        <a href="./inicio.php">Cerrar sesión</a>
    </div>

    <h4 class="mb-4">PANEL ADMIN</h4>

    <div class="container text-center mb-2">
        
        <div class="row justify-content-center gap-3"> 
            <div class="col-md-2 card-panel">
                <p class="m-0">Cantidad de almuerzos<br>consumidos</p>
                <div class="numero">230</div>
            </div>
            <div class="col-md-2 card-panel">
                <p class="m-0">Estudiantes sin asistir</p>
                <div class="numero">20</div>
                <button class="btn btn-success btn-sm mt-2" id="verEstudiantesBtn">Ver lista</button>
            </div>
        </div>
    </div>

  <!-- Modal para editar estudiante -->
<div class="modal fade" id="editarEstudianteModal" tabindex="-1" aria-labelledby="editarEstudianteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" id="formEditarEstudiante" method="POST" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title" id="editarEstudianteModalLabel">Editar Estudiante</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id_estudiante" id="edit_id_estudiante">
        <input type="number" name="doc_estudiante" id="edit_doc_estudiante" placeholder="Documento" required class="form-control mb-2">
        <input type="text" name="nom_estudiante" id="edit_nom_estudiante" placeholder="Nombre" required class="form-control mb-2">
        <input type="text" name="tel_estudiante" id="edit_tel_estudiante" placeholder="Teléfono" required class="form-control mb-2">
        <input type="email" name="corr_estudiante" id="edit_corr_estudiante" placeholder="Correo" required class="form-control mb-2">
        <input type="number" name="gra_estudiante" id="edit_gra_estudiante" placeholder="Grado" class="form-control mb-2">
        <label>QR (imagen):</label>
        <input type="file" name="qr_estudiante" accept="image/*" class="form-control mb-2">
        <label>Foto:</label>
        <input type="file" name="foto_estudiante" accept="image/*" class="form-control mb-2">
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Guardar cambios</button>
      </div>
    </form>
  </div>
</div>

<!-- Aquí va el editor de estudiantes -->
<div class="container mt-4" style="
        right: 42px;
        top: 275px;

        ">
    <h2>Gestión de Estudiantes</h2>
    <form method="get" class="mb-3" action="admin.php">
        <input type="text" name="busqueda" class="form-control" placeholder="Buscar por nombre" value="<?php echo isset($_GET['busqueda']) ? htmlspecialchars($_GET['busqueda']) : ''; ?>">
        <button type="submit" class="btn btn-primary mt-2">Buscar</button>
        <a href="admin.php" class="btn btn-secondary mt-2">Ver todos</a>
    </form>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Documento</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>Grado</th>
                <th>QR</th>
                <th>Fecha Servicio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php
        include '../conexion.php';
        $busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : '';
        $sql = "SELECT * FROM estudiante";
        if ($busqueda) {
            $sql .= " WHERE nom_estudiante LIKE '%$busqueda%'";
        }
        $result = $conexion->query($sql);
        while($row = $result->fetch_assoc()):
        ?>
            <tr>
                <td><?php echo $row['id_estudiante']; ?></td>
                <td><?php echo $row['doc_estudiante']; ?></td>
                <td><?php echo $row['nom_estudiante']; ?></td>
                <td><?php echo $row['tel_estudiante']; ?></td>
                <td><?php echo $row['corr_estudiante']; ?></td>
                <td><?php echo $row['gra_estudiante']; ?></td>
                <td><?php echo $row['qr_estudiante']; ?></td>
                <td><?php echo $row['fecha_servicio']; ?></td>
                <td>
                    <a href="#" class="btn btn-warning btn-sm"
   onclick="editarEstudiante(
       '<?php echo $row['id_estudiante']; ?>',
       '<?php echo $row['doc_estudiante']; ?>',
       '<?php echo htmlspecialchars($row['nom_estudiante'], ENT_QUOTES); ?>',
       '<?php echo $row['tel_estudiante']; ?>',
       '<?php echo $row['corr_estudiante']; ?>',
       '<?php echo $row['gra_estudiante']; ?>'
   ); return false;">Editar</a>
                    <a href="eliminar_estudiante.php?id=<?php echo $row['id_estudiante']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este estudiante?');">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <div class="boton-inicio">
        <a href="./editor.php">
            <button>Editor contenido</button>
        </a>
    </div>
</div>

<!-- Modal Bootstrap -->
<div class="modal fade" id="estudiantesModal" tabindex="-1" aria-labelledby="estudiantesModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="estudiantesModalLabel">Estudiantes sin asistir</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="estudiantesLista">
                <div class="text-center text-muted">Cargando...</div>
            </div>
        </div>
    </div>
</div>

<div class="form-container" style="
            left: 50px;
            border-right-width: 1px;
            border-left-width: 1px;
            ">
        <h2>Registrar Estudiante</h2>
        <form action="registrar.php" method="POST" enctype="multipart/form-data">
            <input type="number" name="doc_estudiante" placeholder="Documento" required>
            <input type="text" name="nom_estudiante" placeholder="Nombre" required>
            <input type="text" name="tel_estudiante" placeholder="Teléfono" required>
            <input type="email" name="corr_estudiante" placeholder="Correo" required>
            <input type="number" name="gra_estudiante" placeholder="Grado">
         
          
           
            <button type="submit">Registrar</button>
        </form>
         <div class="boton-QR">
        <a href="../Castro PHP  /admin.php">
            <button>Escanear QR</button>
        </a>
    </div>
</div>

 
     <div class="modal fade" id="editarEstudianteModal" tabindex="-1" aria-labelledby="editarEstudianteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" id="formEditarEstudiante" method="POST" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title" id="editarEstudianteModalLabel">Editar Estudiante</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id_estudiante" id="edit_id_estudiante">
        <input type="number" name="doc_estudiante" id="edit_doc_estudiante" placeholder="Documento" required class="form-control mb-2">
        <input type="text" name="nom_estudiante" id="edit_nom_estudiante" placeholder="Nombre" required class="form-control mb-2">
        <input type="text" name="tel_estudiante" id="edit_tel_estudiante" placeholder="Teléfono" required class="form-control mb-2">
        <input type="email" name="ema_estudiante" id="edit_ema_estudiante" placeholder="Correo" required class="form-control mb-2">
        <input type="text" name="dir_estudiante" id="edit_dir_estudiante" placeholder="Dirección" class="form-control mb-2">
        <input type="number" name="gra_estudiante" id="edit_gra_estudiante" placeholder="Grado" class="form-control mb-2">
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Guardar cambios</button>
      </div>
    </form>
  </div>
</div>
</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editarEstudiante(id, doc, nombre, tel, email, dir, grado) {
    document.getElementById('edit_id_estudiante').value = id;
    document.getElementById('edit_doc_estudiante').value = doc;
    document.getElementById('edit_nom_estudiante').value = nombre;
    document.getElementById('edit_tel_estudiante').value = tel;
    document.getElementById('edit_ema_estudiante').value = email;
    document.getElementById('edit_dir_estudiante').value = dir;
    document.getElementById('edit_gra_estudiante').value = grado;
    var modal = new bootstrap.Modal(document.getElementById('editarEstudianteModal'));
    modal.show();
}

document.getElementById('formEditarEstudiante').addEventListener('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    fetch('editar_estudiante.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(resp => {
        if(resp.trim() === "ok") {
            location.reload();
        } else {
            alert("Error al actualizar el estudiante.");
        }
    });
});

document.getElementById('verEstudiantesBtn').addEventListener('click', function() {
    var modal = new bootstrap.Modal(document.getElementById('estudiantesModal'));
    document.getElementById('estudiantesLista').innerHTML = '<div class="text-center text-muted">Cargando...</div>';
    fetch('estudiantes_sin_asistir.php')
        .then(res => res.json())
        .then(data => {
            if (data.length === 0) {
                document.getElementById('estudiantesLista').innerHTML = '<div class="text-center text-danger">No hay estudiantes sin asistir.</div>';
            } else {
                let html = '<ul class="list-group">';
                    data.forEach(est => {
                        html += `<li class="list-group-item"><strong>${est.nombre}</strong> <span class='ms-2'>Grado: ${est.grado}</span></li>`;
                    });
                html += '</ul>';
                document.getElementById('estudiantesLista').innerHTML = html;
            }
        })
        .catch(() => {
            document.getElementById('estudiantesLista').innerHTML = '<div class="text-center text-danger">Error al cargar la lista.</div>';
        });
    modal.show();
});
</script>
</html>
