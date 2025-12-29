<?php 
require 'sesion.php';
require 'conexion.php';

$mensaje = '';

// Búsqueda
$busqueda = '';
if (isset($_GET['buscar']) && trim($_GET['buscar']) !== '') {
    $busqueda = trim($_GET['buscar']);
}

// Procesar acciones
if ($_POST) {
    if (isset($_POST['agregar'])) {
        $nombre = trim($_POST['nombre']);
        $email = trim($_POST['email']);
        $telefono = trim($_POST['telefono']);
        $direccion = trim($_POST['direccion']);
        $notas = trim($_POST['notas']);

        $sql = "INSERT INTO clientes (nombre, email, telefono, direccion, notas) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sssss", $nombre, $email, $telefono, $direccion, $notas);
        $stmt->execute() ? $mensaje = "Cliente agregado" : $mensaje = "Error (email duplicado?)";
    }

    if (isset($_POST['editar'])) {
        $id = $_POST['id'];
        $nombre = trim($_POST['nombre']);
        $email = trim($_POST['email']);
        $telefono = trim($_POST['telefono']);
        $direccion = trim($_POST['direccion']);
        $notas = trim($_POST['notas']);

        $sql = "UPDATE clientes SET nombre=?, email=?, telefono=?, direccion=?, notas=? WHERE id=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sssssi", $nombre, $email, $telefono, $direccion, $notas, $id);
        $stmt->execute();
        $mensaje = "Cliente actualizado";
    }

    if (isset($_POST['eliminar'])) {
        $id = $_POST['id'];
        $sql = "DELETE FROM clientes WHERE id=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $mensaje = "Cliente eliminado";
    }

    if (isset($_POST['sesion'])) {
        $id = $_POST['id'];
        $sql = "UPDATE clientes SET sesiones = sesiones + 1 WHERE id=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $check = $conexion->prepare("SELECT sesiones FROM clientes WHERE id=?");
        $check->bind_param("i", $id);
        $check->execute();
        $res = $check->get_result();
        $cli = $res->fetch_assoc();

        if ($cli['sesiones'] >= 10) {
            $reset = $conexion->prepare("UPDATE clientes SET sesiones = 0 WHERE id=?");
            $reset->bind_param("i", $id);
            $reset->execute();
            $mensaje = "¡Sesión agregada! Cliente alcanzó 10 sesiones → SESIÓN GRATIS concedida. Tarjeta reiniciada.";
        } else {
            $mensaje = "Sesión agregada. Ahora lleva " . $cli['sesiones'] . " sesiones.";
        }
    }
}

// Consulta clientes
if ($busqueda !== '') {
    $like = "%$busqueda%";
    $sql = "SELECT * FROM clientes WHERE nombre LIKE ? OR email LIKE ? ORDER BY nombre";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $clientes = $stmt->get_result();
} else {
    $clientes = $conexion->query("SELECT * FROM clientes ORDER BY nombre");
}
?>

<?php include 'header.php'; ?>

<div class="container mt-4">
    <h2 class="mb-4">Gestión de Clientes y Tarjeta de Beneficios</h2>

    <?php if ($mensaje): ?>
        <div class="alert alert-info alert-dismissible fade show">
            <?php echo $mensaje; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Buscador -->
    <form method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre o email..." value="<?php echo htmlspecialchars($busqueda); ?>">
            <button type="submit" class="btn btn-outline-secondary rounded-pill">Buscar</button>
            <?php if ($busqueda !== ''): ?>
                <a href="clientes.php" class="btn btn-outline-danger rounded-pill">Limpiar</a>
            <?php endif; ?>
        </div>
    </form>

    <!-- Agregar nuevo cliente -->
    <div class="card shadow-lg mb-5 bg-white rounded">
        <div class="card-body p-5">
            <h4 class="text-center mb-4 text-pink">Agregar Nuevo Cliente 🌸</h4>
            <form method="POST">
                <input type="hidden" name="agregar" value="1">
                <div class="row g-4 justify-content-center">
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold text-pink">Nombre completo</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light"><i class="bi bi-person-fill"></i></span>
                            <input type="text" name="nombre" class="form-control rounded-end" placeholder="Ej: María Gómez" required>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold text-pink">Email</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope-fill"></i></span>
                            <input type="email" name="email" class="form-control rounded-end" placeholder="ejemplo@correo.com" required>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold text-pink">Teléfono</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light"><i class="bi bi-telephone-fill"></i></span>
                            <input type="text" name="telefono" class="form-control rounded-end" placeholder="Opcional">
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold text-pink">Dirección</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light"><i class="bi bi-house-fill"></i></span>
                            <input type="text" name="direccion" class="form-control rounded-end" placeholder="Opcional">
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold text-pink">Notas</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light"><i class="bi bi-chat-dots-fill"></i></span>
                            <textarea name="notas" class="form-control rounded-end" rows="1" placeholder="Preferencias, alergias..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-5">
                    <button type="submit" class="btn btn-pink btn-lg px-5 rounded-pill shadow-lg">
                        <i class="bi bi-person-plus-fill"></i> Agregar Cliente
                    </button>
                </div>
            </form>
        </div>
    </div>

   <!-- Lista de clientes - cada uno en su propio cuadro con espacio adecuado -->
<?php if ($clientes->num_rows == 0): ?>
    <div class="text-center py-5">
        <i class="bi bi-people" style="font-size: 4rem; color: #ffb6c1;"></i>
        <p class="mt-3 text-muted fs-5">No hay clientes registrados aún.</p>
    </div>
<?php else: ?>
    <?php while($c = $clientes->fetch_assoc()): ?>
        <div class="card shadow-sm border-pink rounded-3 mb-5"> <!-- mb-5 = espacio grande abajo -->
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="flex-grow-1 me-3">
                        <h5 class="mb-2 text-pink"><?php echo htmlspecialchars($c['nombre']); ?></h5>
                        <p class="text-muted small mb-1 word-break">
                            <i class="bi bi-envelope me-1"></i><?php echo htmlspecialchars($c['email']); ?>
                        </p>
                        <?php if($c['telefono'] || $c['direccion']): ?>
                            <p class="text-muted small mb-1 word-break">
                                <?php if($c['telefono']): ?><i class="bi bi-telephone me-1"></i><?php echo htmlspecialchars($c['telefono']); ?><?php endif; ?>
                                <?php if($c['telefono'] && $c['direccion']): ?> • <?php endif; ?>
                                <?php if($c['direccion']): ?><i class="bi bi-house me-1"></i><?php echo htmlspecialchars($c['direccion']); ?><?php endif; ?>
                            </p>
                        <?php endif; ?>
                        <?php if($c['notas']): ?>
                            <div class="mt-2" style="max-height: 60px; overflow-y: auto;">
                                <p class="text-muted small word-break mb-0">
                                    <i class="bi bi-chat-dots me-1"></i><?php echo htmlspecialchars($c['notas']); ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <button class="btn btn-outline-warning btn-sm rounded-pill" type="button" data-bs-toggle="collapse" data-bs-target="#edit<?php echo $c['id']; ?>">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="POST">
                            <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                            <button type="submit" name="eliminar" class="btn btn-outline-danger btn-sm rounded-pill" onclick="return confirm('¿Eliminar?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Botones Tarjeta, Historial y Compartir -->
                <div class="text-center">
                    <div class="d-grid gap-2">
                        <button class="btn btn-pink btn-sm rounded-pill shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#tarjetaCompact<?php echo $c['id']; ?>">
                            <i class="bi bi-card-heading me-1"></i> Ver Tarjeta de Fidelidad (<?php echo $c['sesiones']; ?>/10)
                            <?php if ($c['sesiones'] >= 10): ?>
                                <span class="badge bg-danger ms-1">¡GRATIS!</span>
                            <?php endif; ?>
                        </button>

                        <button class="btn btn-outline-pink btn-sm rounded-pill shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#hist<?php echo $c['id']; ?>">
                            <i class="bi bi-clock-history me-1"></i> Ver Historial de Citas
                        </button>

                        <a href="#" class="btn btn-outline-success btn-sm rounded-pill shadow-sm d-block text-center" 
                           onclick="copiarEnlaceTarjeta(<?php echo $c['id']; ?>, '<?php echo strtolower(str_replace(' ', '', $c['email'])); ?>'); return false;">
                            <i class="bi bi-share-fill me-1"></i> Compartir Tarjeta con Clienta
                        </a>
                    </div>
                </div>

                <!-- Tarjeta de fidelidad compacta -->
                <div class="collapse mt-3" id="tarjetaCompact<?php echo $c['id']; ?>">
                    <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #fff0f6, #ffe4ee); border-radius: 20px;">
                        <div class="card-body p-3 p-md-4">
                            <h5 class="mb-3 text-pink fw-bold">peachesnails.puq</h5>
                            <div class="mb-3 text-center">
                                <i class="bi bi-heart-fill" style="font-size: 4.5rem; color: #ff69b4;"></i>
                            </div>
                            <div class="d-flex justify-content-center gap-2 gap-md-3 flex-wrap mb-3">
                                <?php for($i = 1; $i <= 10; $i++): ?>
                                    <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                                         style="width: 45px; height: 45px; 
                                                background: <?php echo ($i <= $c['sesiones']) ? '#ff69b4' : '#ffffff'; ?>;
                                                border: 3px solid #ff69b4;
                                                color: <?php echo ($i <= $c['sesiones']) ? '#ffffff' : '#ff69b4'; ?>;
                                                font-size: 20px;">
                                        <?php if ($i <= $c['sesiones']): ?>
                                            <i class="bi bi-heart-fill"></i>
                                        <?php else: ?>
                                            <small class="fw-bold"><?php echo $i; ?></small>
                                        <?php endif; ?>
                                    </div>
                                <?php endfor; ?>
                            </div>
                            <p class="mb-3 small fw-medium">
                                Completa 10 sesiones y gana una <strong>SESIÓN GRATIS</strong>
                            </p>
                            <?php if ($c['sesiones'] >= 10): ?>
                                <div class="alert alert-pink border-0 rounded-pill py-2 mb-3">
                                    <strong>🎉 ¡FELICIDADES! SESIÓN GRATIS 🎉</strong>
                                </div>
                            <?php else: ?>
                                <p class="text-muted small mb-3">
                                    Te faltan <?php echo 10 - $c['sesiones']; ?> sesiones
                                </p>
                            <?php endif; ?>
                            <form method="POST" class="mt-2">
                                <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                                <button type="submit" name="sesion" class="btn btn-pink rounded-pill px-4">
                                    <i class="bi bi-stamp-fill me-1"></i> +1 Sello
                                </button>
                            </form>
                            <p class="mt-3 text-muted small">
                                ¡Gracias por elegirnos! 💅✨
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Historial colapsable -->
                <div class="collapse mt-3" id="hist<?php echo $c['id']; ?>">
                    <?php
                    $citas_cliente = $conexion->prepare("SELECT fecha, hora, servicio, precio FROM citas WHERE cliente_id = ? ORDER BY fecha DESC");
                    $citas_cliente->bind_param("i", $c['id']);
                    $citas_cliente->execute();
                    $resultado_citas = $citas_cliente->get_result();
                    ?>
                    <?php if ($resultado_citas->num_rows == 0): ?>
                        <p class="text-muted small text-center">Sin citas aún</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm small">
                                <thead>
                                    <tr class="text-muted">
                                        <th>Fecha</th>
                                        <th>Hora</th>
                                        <th>Servicio</th>
                                        <th>Precio</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($cita = $resultado_citas->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo date('d/m/Y', strtotime($cita['fecha'])); ?></td>
                                            <td><?php echo $cita['hora']; ?></td>
                                            <td><?php echo htmlspecialchars($cita['servicio']); ?></td>
                                            <td>$<?php echo number_format($cita['precio'], 2); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Formulario edición colapsable -->
                <div class="collapse mt-3" id="edit<?php echo $c['id']; ?>">
                    <div class="card border-pink shadow-sm rounded-3">
                        <div class="card-header bg-light-pink text-pink fw-bold text-center py-3">
                            Editando cliente: <?php echo htmlspecialchars($c['nombre']); ?>
                        </div>
                        <div class="card-body p-4">
                            <form method="POST">
                                <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold text-pink small">Nombre</label>
                                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($c['nombre']); ?>" class="form-control" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold text-pink small">Email</label>
                                        <input type="email" name="email" value="<?php echo htmlspecialchars($c['email']); ?>" class="form-control" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold text-pink small">Teléfono</label>
                                        <input type="text" name="telefono" value="<?php echo htmlspecialchars($c['telefono']); ?>" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-pink small">Dirección</label>
                                        <input type="text" name="direccion" value="<?php echo htmlspecialchars($c['direccion']); ?>" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-pink small">Notas</label>
                                        <textarea name="notas" class="form-control" rows="3"><?php echo htmlspecialchars($c['notas']); ?></textarea>
                                    </div>
                                </div>
                                <div class="text-center mt-4">
                                    <button type="submit" name="editar" class="btn btn-success btn-lg rounded-pill px-5 shadow">
                                        <i class="bi bi-check-lg me-2"></i> Guardar Cambios
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
<?php endif; ?>

<div class="text-center mt-5 mb-5">
    <a href="inicio.php" class="btn btn-pink btn-lg rounded-pill px-5 shadow">
        ← Volver al menú principal
    </a>
</div>
    
<!-- Script para copiar el enlace de la tarjeta -->
<script>
function copiarEnlaceTarjeta(id, token) {
    const baseUrl = window.location.origin + window.location.pathname.replace('clientes.php', '');
    const url = baseUrl + 'tarjeta.php?id=' + id + '&token=' + token;

    // Intentar copiar al portapapeles (funciona en la mayoría de móviles modernos)
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(() => {
            alert('¡Enlace copiado! Envíalo por WhatsApp 💌');
        }).catch(() => {
            // Fallback si falla
            prompt('Copia este enlace y envíalo a tu clienta:', url);
        });
    } else {
        // Fallback para navegadores antiguos
        prompt('Copia este enlace y envíalo a tu clienta:', url);
    }
}
</script>

<?php include 'footer.php'; ?>