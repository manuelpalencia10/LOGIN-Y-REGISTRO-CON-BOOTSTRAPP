<?php
require "database.php";

// Mensaje para SweetAlert2
$swal = null;

if (!empty($_POST['documento']) && !empty($_POST['nombre']) && !empty($_POST['email']) && !empty($_POST['contrasena'])) {
    // Verificar si el usuario ya existe
    $sql = "SELECT * FROM usuario WHERE email = :email OR documento = :documento";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':email', $_POST['email']);
    $stmt->bindParam(':documento', $_POST['documento']);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        $swal = [
            'icon' => 'warning',
            'title' => 'Usuario ya registrado',
            'text' => 'El correo o documento ya está registrado en el sistema.'
        ];
    } else {
        $sql = "INSERT INTO usuario (documento, nombre, email, contrasena) VALUES (:documento, :nombre, :email, :contrasena)";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(":documento", $_POST["documento"]);
        $stmt->bindParam(":nombre", $_POST["nombre"]);
        $stmt->bindParam(":email", $_POST["email"]);
        $stmt->bindParam(":contrasena", $_POST["contrasena"]);

        if ($stmt->execute()) {
            $swal = [
                'icon' => 'success',
                'title' => '¡Registro exitoso!',
                'text' => 'Usuario registrado correctamente.'
            ];
        } else {
            $swal = [
                'icon' => 'error',
                'title' => 'Error',
                'text' => 'Lo sentimos, el usuario no se registró.'
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - AVA</title>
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
            <h2>Registro de Usuario</h2>
            <p>Crea tu cuenta para acceder a todos los cursos y recursos.</p>
        </section>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form method="post" action="registro.php" class="card p-4 shadow">
                    <div class="mb-3">
                        <input type="text" class="form-control" name="documento" placeholder="Documento" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" class="form-control" name="nombre" placeholder="Nombre Completo" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" name="email" placeholder="Correo Electrónico" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" class="form-control" name="contrasena" placeholder="Contraseña" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Registrar</button>
                </form>
                <div class="text-center mt-3">
                    <a href="index.php" class="btn btn-link">¿Ya tienes cuenta? Inicia sesión aquí</a>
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
        });
    </script>
    <?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>