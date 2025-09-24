<?php
include 'conexion.php';

$sql = "SELECT * FROM contenido_pae WHERE id = 1";
$resultado = $conexion->query($sql);
$contenido = $resultado->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <link rel="stylesheet" href="styles.css">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>PAE – Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Chau+Philomene+One&family=Nunito&display=swap" rel="stylesheet">
<style>
        body {
            margin: 0;
            font-family: 'Nunito', sans-serif;
            background-color: #ffffff;
        }

        .bg-pae {
            background-color: #198754;
            padding: 1rem;
            border-radius: 0.25rem;
        }

        #reloj {
            font-family: 'Chau Philomene One', sans-serif;
            font-size: 0.9rem !important;
            margin: 0 !important;
            line-height: 1.2;
            color: #ffffff;
        }

        .menu-bar {
            background-color: #ddd;
        }

        .nav-link {
            color: #000 !important;
            font-weight: 500;
        }

        .banner-img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            object-fit: cover;
        }

        .card {
            border-radius: 40px;
            overflow: hidden;
        }

        .chau-regular {
            font-family: 'Chau Philomene One', sans-serif;
            font-weight: 400;
        }

        .chau-italic {
            font-family: 'Chau Philomene One', sans-serif;
            font-style: italic;
            font-weight: 200;
        }

        .carousel-item img {
            object-fit: cover;
            height: 100%;
            width: 100%;
        }

        @media (max-width: 768px) {
            .card {
                width: 100% !important;
            }
            .row.g-0 > div {
                width: 100% !important;
            }
            .card-body h2 {
                font-size: 1.2rem;
            }
            .card-body p {
                font-size: 0.9rem;
            }
            footer div[style*="flex"] {
                flex: 1 1 100% !important;
                text-align: center;
            }
        }
        .menu-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: flex-start;
  gap: 32px 4%; /* Espacio entre tarjetas */
  width: 95%;
  max-width: 1200px;
  margin: 0 auto;
}

.card {
  background: #fff;
  border-radius: 18px;
  width: 100%;
  box-shadow: 0 6px 24px rgba(0,0,0,0.18);
  overflow: hidden;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  flex: 0 1 48%; /* Más grandes, casi la mitad del container */
  margin-bottom: 90px;
  min-height: 420px;
  font-size: 1.25rem;
}

.card:hover {
  transform: scale(1.015);
  box-shadow: 0 6px 20px rgba(0,0,0,0.25);
}

/* Centrar la última tarjeta si es impar */
.menu-container .card:last-child:nth-child(odd) {
  margin-left: auto;
  margin-right: auto;
}

.img-box {
  position: relative;
  height: 300px;
}

.img-box img {
  width: 100%;
  display: block;
  height: 270px;
  object-fit: cover;
  display : block;
}

.overlay-title {
  position: absolute;
  bottom: 10px;
  left: 10px;
  background: rgba(255, 255, 255, 0.85);
  padding: 5px 10px;
  border-radius: 5px;
  font-family: 'Chau Philomene One', sans-serif;
  font-size: 1rem;
  font-weight: bold;
  color: #333;
}

.descripcion {
  padding: 15px;
  font-size: 0.95rem;
  color: #333;
  text-align: justify;
  font-family: 'Chau Philomene One', sans-serif;
}

    </style>
</head>

<body>

<!-- Banner 1 -->
<img src="<?php echo $contenido['banner1']; ?>" alt="Banner" style="width: 100%; height: 100%; object-fit: cover; display: block;">

<!-- Menú -->
<div style="background-color: #04BF55; padding: 20px 40px; display: flex; align-items: center; justify-content: space-between;">
    <a href="./inicio.php" style="font-size: 28px; color: white; text-decoration: none;">
        <i class="bi bi-house-fill"></i>
    </a>
    <div style="display: flex; gap: 0;">
        <a href="./inicio.php" style="background-color: #04B24F; color: white; padding: 10px 20px; border-radius: 25px 0 0 25px; text-decoration: none; font-weight: 600;">Inicio</a>
        <a href="acceso/acceso.html" style="background-color: #04B24F; color: white; padding: 10px 20px; border-radius: 0 25px 25px 0; text-decoration: none; font-weight: 600;">Acceso</a>
    </div>
</div>

<!-- Banner 2 -->
<div style="text-align: center;">
    <img src="<?php echo $contenido['banner2']; ?>" alt="PAE Banner" style="width: 100%; height: 150px; border-radius: 0px;">
</div>
 
<br><br>

<!-- Menú semanal -->
<center><h1 class="menu-title">📋 <em>Menú Semanal</em></h1></center>

<div style="text-align: center;">
<link rel="stylesheet" href="style.css">

<div class="menu-wrapper">
 
  <p id="hoy" style="font-family: 'Chau Philomene One', sans-serif; font-size: 1.1rem; color: #04BF55; font-weight: 500;"></p>

  <div class="menu-container">
    
    <!-- LUNES -->
    <div class="card">
      <div class="img-box">
        <img src="<?php echo $contenido['img_lunes']; ?>" alt="Lunes">
        <span class="overlay-title"><?php echo $contenido['titulo_lunes']; ?></span>
      </div>
      <p class="descripcion"><?php echo $contenido['texto_lunes']; ?></p>
    </div>

    <!-- MARTES -->
    <div class="card">
      <div class="img-box">
        <img src="<?php echo $contenido['img_martes']; ?>" alt="Martes">
        <span class="overlay-title"><?php echo $contenido['titulo_martes']; ?></span>
      </div>
      <p class="descripcion"><?php echo $contenido['texto_martes']; ?></p>
    </div>

    <!-- MIÉRCOLES -->
    <div class="card">
      <div class="img-box">
        <img src="<?php echo $contenido['img_miercoles']; ?>" alt="Miércoles">
        <span class="overlay-title"><?php echo $contenido['titulo_miercoles']; ?></span>
      </div>
      <p class="descripcion"><?php echo $contenido['texto_miercoles']; ?></p>
    </div>

    <!-- JUEVES -->
    <div class="card">
      <div class="img-box">
        <img src="<?php echo $contenido['img_jueves']; ?>" alt="Jueves">
        <span class="overlay-title"><?php echo $contenido['titulo_jueves']; ?></span>
      </div>
      <p class="descripcion"><?php echo $contenido['texto_jueves']; ?></p>
    </div>

    <!-- VIERNES -->
    <div class="card">
      <div class="img-box">
        <img src="<?php echo $contenido['img_viernes']; ?>" alt="Viernes">
        <span class="overlay-title"><?php echo $contenido['titulo_viernes']; ?></span>
      </div>
      <p class="descripcion"><?php echo $contenido['texto_viernes']; ?></p>
    </div>

  </div>
</div>



<!-- Carruseles e info institucional (esto lo puedes dejar fijo o dinámico después) -->
<!-- TODO: Si el profe exige que esto también sea editable, lo hacemos aparte -->
<div class="container-fluid py-5">
  <div class="d-flex flex-wrap justify-content-center gap-4">

    <!-- Tarjeta 1 -->
    <div class="card" style="width: 48%; border-radius: 40px; overflow: hidden;">
      <div class="row g-0 align-items-stretch h-100">
        <div class="col-6">
          <div id="carouselPAE1" class="carousel slide h-100" data-bs-ride="carousel">
            <div class="carousel-inner h-100">
              <div class="carousel-item active h-100">
                <img src="./img/banner div 1.png" alt="Banner 1" class="d-block w-100 h-100 object-fit-cover">
              </div>
              <div class="carousel-item h-100">
                <img src="./img/banner div 2.jpg" alt="Banner 2" class="d-block w-100 h-100 object-fit-cover">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselPAE1" data-bs-slide="prev">
              <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselPAE1" data-bs-slide="next">
              <span class="carousel-control-next-icon"></span>
            </button>
          </div>
        </div>
        <div class="col-6 d-flex align-items-center h-100">
          <div class="card-body h-100 d-flex flex-column justify-content-center">
            <h2 class="chau-regular">¿Qué es el PAE?</h2>
            <p class="chau-italic" style="opacity: 0.70;">
              El PAE (Programa de Alimentación Escolar) es una iniciativa del Ministerio de Educación Nacional de Colombia que busca garantizar la permanencia y el bienestar de los estudiantes en las instituciones educativas públicas. Su objetivo principal es proporcionar un complemento alimentario a niños, niñas y adolescentes en edad escolar, promoviendo estilos de vida saludables y mejorando su capacidad de aprendizaje.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Tarjeta 2 -->
    <div class="card" style="width: 48%; border-radius: 40px; overflow: hidden;">
      <div class="row g-0 align-items-stretch h-100">
        <div class="col-6 d-flex align-items-center h-100">
          <div class="card-body h-100 d-flex flex-column justify-content-center">
            <h2 class="chau-regular">Garantía del P.A.E</h2>
            <p class="chau-italic" style="opacity: 0.70;">
              El PAE asegura alimentos que cubren parte de las necesidades diarias de energía y nutrientes, fomenta hábitos de alimentación saludable con educación nutricional, y ofrece distintas modalidades de entrega: comida preparada en sitio, transportada caliente o productos industrializados, según las condiciones de cada institución educativa.
            </p>
          </div>
        </div>
        <div class="col-6">
          <div id="carouselImagenes1" class="carousel slide h-100" data-bs-ride="carousel">
            <div class="carousel-inner h-100">
              <div class="carousel-item active h-100">
                <img src="./img/banner div 3.png" alt="Imagen 1" class="d-block w-100 h-100 object-fit-cover">
              </div>
              <div class="carousel-item h-100">
                <img src="./img/banner div 4.jpg" alt="Imagen 2" class="d-block w-100 h-100 object-fit-cover">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselImagenes1" data-bs-slide="prev">
              <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselImagenes1" data-bs-slide="next">
              <span class="carousel-control-next-icon"></span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Tarjeta 3 -->
    <div class="card" style="width: 48%; border-radius: 40px; overflow: hidden;">
      <div class="row g-0 align-items-stretch h-100">
        <div class="col-6">
          <div id="carouselPAE2" class="carousel slide h-100" data-bs-ride="carousel">
            <div class="carousel-inner h-100">
              <div class="carousel-item active h-100">
                <img src="./img/carrusel inicio 3.jpeg" alt="Banner 3" class="d-block w-100 h-100 object-fit-cover">
              </div>
              <div class="carousel-item h-100">
                <img src="./img/carrusel Pae 4.jpg" alt="Banner 4" class="d-block w-100 h-100 object-fit-cover">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselPAE2" data-bs-slide="prev">
              <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselPAE2" data-bs-slide="next">
              <span class="carousel-control-next-icon"></span>
            </button>
          </div>
        </div>
        <div class="col-6 d-flex align-items-center h-100">
          <div class="card-body h-100 d-flex flex-column justify-content-center">
            <h2 class="chau-regular">Información Nutricional PAE</h2>
            <p class="chau-italic" style="opacity: 0.70;">
              El PAE asegura alimentos que cubren parte de las necesidades diarias de energía y nutrientes.<br>
              Fomenta hábitos de alimentación saludable mediante educación nutricional.<br>
              Ofrece modalidades de entrega según la institución:<br>
              - Comida preparada en sitio<br>
              - Transportada caliente<br>
              - Productos industrializados
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Tarjeta 4 -->
    <div class="card" style="width: 48%; border-radius: 40px; overflow: hidden;">
      <div class="row g-0 align-items-stretch h-100">
        <div class="col-6 d-flex align-items-center h-100">
          <div class="card-body h-100 d-flex flex-column justify-content-center">
            <h2 class="chau-regular">Seguridad e Inocuidad Alimentaria</h2>
            <p class="chau-italic" style="opacity: 0.70;">
              Implementa Buenas Prácticas de Manufactura en todas las etapas<br>
              Realiza inspecciones y controles de calidad de insumos y productos<br>
              Capacita al personal en manipulación higiénica de alimentos<br>
              Monitorea temperaturas durante almacenamiento y transporte<br>
              Garantiza trazabilidad desde el proveedor hasta el servicio al estudiante
            </p>
          </div>
        </div>
        <div class="col-6">
          <div id="carouselImagenes2" class="carousel slide h-100" data-bs-ride="carousel">
            <div class="carousel-inner h-100">
              <div class="carousel-item active h-100">
                <img src="./img/carrusel pae 8.jpg" alt="Imagen 1" class="d-block w-100 h-100 object-fit-cover">
              </div>
              <div class="carousel-item h-100">
                <img src="./img/carruel pae 9.jpeg" alt="Imagen 2" class="d-block w-100 h-100 object-fit-cover">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselImagenes2" data-bs-slide="prev">
              <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselImagenes2" data-bs-slide="next">
              <span class="carousel-control-next-icon"></span>
            </button>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
<footer style="width: 100%; background: #ffffff; padding: 100px 20px; font-family: 'Segoe UI', sans-serif; color: #333; border-top: 1px solid #ccc;">
  <div style="width: 100%; display: flex; flex-wrap: wrap; justify-content: space-between; margin: 0 auto;">

    <!-- Logo y descripción -->
    <div style="flex: 1 1 400px; min-width: 30px;">
      <img src="img/logo técnico.png" alt="Logo" style="height: 100px;">
      <p style="color: #4caf50; font-size: 30px; max-width: 300px ;"><br>
        "Palpitante juventud adelante con el arte tenemos que avanzar, es consigna de buen estudiante, con la brega la meta alcanzar"
      </p>
      <p style="font-size: 17px; color: #4caf50; margin-top: 40px;">© Software Development 2025</p>
    </div>

    <!-- Work -->
    <div style="flex: 1 1 150px; min-width: 140px;">
      <br><br><br><br><br><br><br>
      <h4 style="color: #2e7d32; font-weight: 600; margin-bottom: 10px;">Páginas</h4>
      <p style="color: #888; margin: 35px 0; font-size: 30px;">Inicio</p>
      <p style="color: #888; margin: 15px 0; font-size: 30px;">Acceso</p>
    </div>

    <!-- Services -->
    <div style="flex: 1 1 150px; min-width: 140px;">
      <br><br><br><br><br><br><br>
      <h4 style="color: #2e7d32; font-weight: 600; margin-bottom: 10px;">Proyectos</h4>
      <p style="color: #888; margin: 25px 0; font-size: 30px;">PAE</p>
      <p style="color: #888; margin: 15px 0; font-size: 30px;">Almacén</p>
      <p style="color: #888; margin: 25px 0; font-size: 30px;">POE</p>
    </div>

    <!-- Business Solutions -->
    <div style="flex: 1 1 150px; min-width: 140px;">
      <br><br><br><br><br><br><br>
      <h4 style="color: #2e7d32; font-weight: 600; margin-bottom: 10px;">Institucional</h4>
      <p style="color: #888; margin: 15px 0; font-size: 30px;">Mineducación</p>
      <p style="color: #888; margin: 25px 0; font-size: 30px;">GOV</p>
      <p style="color: #888; margin: 25px 0; font-size: 30px;">PAE</p>
    </div>

  </div>
</footer>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
