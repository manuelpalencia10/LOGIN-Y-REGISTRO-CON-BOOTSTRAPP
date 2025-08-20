<?php
session_start();
require "database.php";

// Si ya está logueado, redirige al dashboard
if (isset($_SESSION['nombre'])) {
    header("Location: app/dashboard.php");
    exit;
}

$swal = null;
$redirect = false;

if (!empty($_POST['documento']) && !empty($_POST['contrasena'])) {
    $sql = "SELECT * FROM usuario WHERE documento = :documento AND contrasena = :contrasena";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':documento', $_POST['documento']);
    $stmt->bindParam(':contrasena', $_POST['contrasena']);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        $_SESSION['nombre'] = $usuario['nombre'];
        $swal = [
            'icon' => 'success',
            'title' => '¡Bienvenido!',
            'text' => 'Has iniciado sesión correctamente.'
        ];
        $redirect = true;
    } else {
        $swal = [
            'icon' => 'error',
            'title' => 'Credenciales incorrectas',
            'text' => 'Documento o contraseña inválidos.'
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>AVA - Aprendizaje Inclusivo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <header class="bg-primary text-white text-center py-4 mb-4">
        <h1>AVA</h1>
        <h2>"Aplicativo Visual Auditivo"</h2>
    </header>
    <main class="container">
        <section class="mb-4 text-center">
            <h2>¡Bienvenido!</h2>
            <p>Aprende lenguaje de señas, progresa y supera tus límites.</p>
        </section>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form method="post" action="index.php" class="card p-4 shadow">
                    <div class="mb-3">
                        <input type="text" class="form-control" name="documento" placeholder="Documento" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" class="form-control" name="contrasena" placeholder="Contraseña" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
                </form>
                <div class="text-center mt-3">
                    <a href="registro.php" class="btn btn-link">¿No tienes cuenta? Regístrate aquí</a>
                </div>
            </div>
        </div>
    </main>
    <footer class="bg-primary text-white text-center py-3 mt-5">
        <p>&copy; 2025 AVA - Educación Inclusiva para la comunidad Bagreña</p>
    </footer>
    <?php if ($swal): ?>
    <script>
        Swal.fire({
            icon: '<?php echo $swal['icon']; ?>',
            title: '<?php echo $swal['title']; ?>',
            text: '<?php echo $swal['text']; ?>',
            confirmButtonColor: '#2196f3'
        })
        <?php if ($redirect): ?>
        .then(function(){ window.location = 'app/dashboard.php'; });
        <?php endif; ?>
    </script>
    <?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>