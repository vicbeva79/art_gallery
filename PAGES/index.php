<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Galería de Arte</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../JS/main.js"></script><!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    <style>
        body { font-family: Arial; padding: 20px; background: #f9f9f9; }
        form { background: #fff; padding: 20px; margin-bottom: 20px; border-radius: 8px; }
        .cuadro { display: inline-block; margin: 10px; background: #fff; padding: 10px; border-radius: 8px; }
        .cuadro img { width: 150px; height: 150px; object-fit: cover; border-radius: 5px; }
    </style>
</head>
<p>Bienvenido, <?php echo $_SESSION['usuario']; ?> |
<a href="../INC/logout.php">Cerrar sesión</a></p>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">🎨 Galería de Arte</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if (isset($_SESSION['usuario'])): ?>
          <li class="nav-item"><span class="nav-link text-light">Hola, <?php echo $_SESSION['usuario']; ?></span></li>
          <li class="nav-item"><a href="../INC/logout.php" class="nav-link">Cerrar sesión</a></li>
        <?php else: ?>
          <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
          <li class="nav-item"><a href="registro.php" class="nav-link">Registro</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<body>

    <h2>Subir un nuevo cuadro</h2>
    <form id="formCuadro" enctype="multipart/form-data">
        <input type="text" name="nombre" placeholder="Nombre del cuadro" required><br><br>
        <input type="text" name="autor" placeholder="Autor" required><br><br>
        <input type="number" step="0.01" name="precio" placeholder="Precio" required><br><br>
        <input type="file" name="imagen" accept="image/*" required><br><br>
        <button type="submit">Subir cuadro</button>
    </form>

    <h2>Galería de cuadros</h2>
    <div id="galeria"></div>

</body>
</html>
