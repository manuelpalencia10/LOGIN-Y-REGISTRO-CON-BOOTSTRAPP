<?php
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: ../index.php");
    exit;
}
$nombreUsuario = $_SESSION['nombre'];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-body text-center">
                <h2 class="card-title mb-4">¡Bienvenido, <?php echo htmlspecialchars($nombreUsuario); ?>!</h2>
                <p class="card-text">Has iniciado sesión correctamente.</p>
                <form action="../logout.php" method="post" class="mt-4">
                    <button type="submit" class="btn btn-danger">Cerrar Sesión</button>
                </form>
            </div>
        </div>
    </div>
    <script src="../js/bootstrap.esm.min.js"></script>
</body>
</html>