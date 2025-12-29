<?php
session_start();
require 'conexion.php';

$mensaje = '';

if ($_POST) {
    $usuario = $_POST['usuario'];
    $contraseña = $_POST['contraseña'];

    $sql = "SELECT * FROM admin WHERE usuario = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($fila = $resultado->fetch_assoc()) {
        if ($contraseña === $fila['contraseña']) {  // texto plano temporal
            $_SESSION['admin_logueado'] = true;
            header("Location: inicio.php");
            exit;
        } else {
            $mensaje = "Contraseña incorrecta";
        }
    } else {
        $mensaje = "Usuario no encontrado";
    }
}
?>

<?php include 'header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg rounded">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4">Iniciar Sesión</h3>
                    <?php if ($mensaje): ?>
                        <div class="alert alert-danger"><?php echo $mensaje; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Usuario</label>
                            <input type="text" name="usuario" class="form-control" value="" required>
                        </div>
                        <div class="mb-4">
                            <label>Contraseña</label>
                            <input type="password" name="contraseña" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-pink w-100 btn-lg">Entrar</button>
                    </form>
                  <!-- <small class="text-muted d-block text-center mt-3">Prueba</small> -->
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>