<?php 
require 'conexion.php'; // solo conexión, no sesión de admin

// Seguridad básica
if (!isset($_GET['id']) || !isset($_GET['token'])) {
    die("Enlace inválido.");
}

$id = (int)$_GET['id'];
$token = $_GET['token'];

// Token simple: email del cliente en minúsculas sin espacios
$cliente = $conexion->prepare("SELECT nombre, email, sesiones FROM clientes WHERE id = ?");
$cliente->bind_param("i", $id);
$cliente->execute();
$result = $cliente->get_result();

if ($result->num_rows == 0) {
    die("Cliente no encontrado.");
}

$c = $result->fetch_assoc();

// Verificar token (seguridad básica)
$token_correcto = strtolower(str_replace(' ', '', $c['email']));
if ($token !== $token_correcto) {
    die("Acceso no autorizado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tarjeta de Fidelidad - peachesnails.puq</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/estilo.css">
    <style>
        body { background: linear-gradient(to bottom, #fff0f6, #ffffff); padding: 20px; }
        .tarjeta { max-width: 600px; margin: 0 auto; }
    </style>
</head>
<body>
    <div class="tarjeta text-center">
        <h2 class="text-pink mb-4">¡Hola <?php echo htmlspecialchars($c['nombre']); ?>! 💖</h2>
        <p class="mb-5">Tu tarjeta de fidelidad en peachesnails.puq</p>

        <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #fff0f6, #ffe4ee); border-radius: 30px;">
            <div class="card-body p-5">
                <h3 class="text-pink fw-bold mb-4">peachesnails.puq</h3>
                <div class="mb-4">
                    <i class="bi bi-heart-fill" style="font-size: 5rem; color: #ff69b4;"></i>
                </div>

                <div class="d-flex justify-content-center gap-3 flex-wrap mb-4">
                    <?php for($i = 1; $i <= 10; $i++): ?>
                        <div class="rounded-circle d-flex align-items-center justify-content-center shadow"
                             style="width: 60px; height: 60px; 
                                    background: <?php echo ($i <= $c['sesiones']) ? '#ff69b4' : '#ffffff'; ?>;
                                    border: 4px solid #ff69b4;
                                    color: <?php echo ($i <= $c['sesiones']) ? '#ffffff' : '#ff69b4'; ?>;
                                    font-size: 28px;">
                            <?php if ($i <= $c['sesiones']): ?>
                                <i class="bi bi-heart-fill"></i>
                            <?php else: ?>
                                <?php echo $i; ?>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>

                <p class="fw-bold fs-4">
                    Llevas <?php echo $c['sesiones']; ?>/10 sesiones
                </p>

                <?php if ($c['sesiones'] >= 10): ?>
                    <div class="alert alert-pink rounded-pill py-3 mb-4">
                        <h4 class="mb-0">🎉 ¡Tienes una SESIÓN GRATIS! 🎉</h4>
                    </div>
                <?php else: ?>
                    <p class="text-muted">
                        Te faltan <?php echo 10 - $c['sesiones']; ?> sesiones para tu premio
                    </p>
                <?php endif; ?>

                <p class="mt-5 text-muted">
                    ¡Gracias por elegirnos! 💅✨<br>
                    peachesnails.puq
                </p>
            </div>
        </div>

        <p class="mt-4 text-muted small">
            Esta tarjeta es personal e intransferible.
        </p>
    </div>
</body>
</html>