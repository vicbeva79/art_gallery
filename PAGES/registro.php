<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro - Galería</title>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="../JS/login.js"></script>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
body { font-family: Arial; background: #f9f9f9; padding: 40px; }
form { background: #fff; padding: 20px; border-radius: 8px; width: 300px; margin: auto; }
</style>
</head>
<body>

<h2>Crear cuenta</h2>
<form id="formRegistro">
    <input type="text" name="nombre" placeholder="Nombre completo" required><br><br>
    <input type="email" name="email" placeholder="Correo electrónico" required><br><br>
    <input type="password" name="password" placeholder="Contraseña" required><br><br>
    <button type="submit">Registrarse</button>
</form>

<p>¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a></p>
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

</body>
</html>
