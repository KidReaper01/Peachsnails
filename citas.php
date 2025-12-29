<?php 
require 'sesion.php';
require 'conexion.php';

$mensaje = '';

if ($_POST) {
    if (isset($_POST['agendar'])) {
        $cliente_id = $_POST['cliente_id'];
        $fecha = $_POST['fecha'];
        $hora = $_POST['hora'];
        $servicio = $_POST['servicio'];
        $precio = $_POST['precio'];

        $check = $conexion->prepare("SELECT * FROM citas WHERE fecha = ? AND hora = ?");
        $check->bind_param("ss", $fecha, $hora);
        $check->execute();
        $resultado = $check->get_result();

        if ($resultado->num_rows > 0) {
            $mensaje = "¡Error! Ya existe una cita a esa hora.";
        } else {
            $sql = "INSERT INTO citas (cliente_id, fecha, hora, servicio, precio) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("isssd", $cliente_id, $fecha, $hora, $servicio, $precio);
            $stmt->execute();

            $update_sesion = $conexion->prepare("UPDATE clientes SET sesiones = sesiones + 1 WHERE id = ?");
            $update_sesion->bind_param("i", $cliente_id);
            $update_sesion->execute();

            $check_ses = $conexion->prepare("SELECT sesiones FROM clientes WHERE id = ?");
            $check_ses->bind_param("i", $cliente_id);
            $check_ses->execute();
            $res_ses = $check_ses->get_result();
            $cli = $res_ses->fetch_assoc();

            if ($cli['sesiones'] >= 10) {
                $reset = $conexion->prepare("UPDATE clientes SET sesiones = 0 WHERE id = ?");
                $reset->bind_param("i", $cliente_id);
                $reset->execute();
                $mensaje = "¡Cita agendada! 🎉 30% OFF concedido. Tarjeta reiniciada.";
            } else {
                $mensaje = "Cita agendada correctamente. Sesión marcada ({$cli['sesiones']}/10).";
            }
        }
    }

    if (isset($_POST['eliminar_cita'])) {
    $cita_id = $_POST['cita_id'];

    // Primero obtener el cliente_id de la cita antes de eliminarla
    $get_cliente = $conexion->prepare("SELECT cliente_id FROM citas WHERE id = ?");
    $get_cliente->bind_param("i", $cita_id);
    $get_cliente->execute();
    $result = $get_cliente->get_result();
    $fila = $result->fetch_assoc();

    if ($fila) {
        $cliente_id = $fila['cliente_id'];

        // Eliminar la cita
        $sql = "DELETE FROM citas WHERE id = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $cita_id);
        $stmt->execute();

        // Restar 1 sesión al cliente (pero no bajar de 0)
        $restar = $conexion->prepare("UPDATE clientes SET sesiones = GREATEST(sesiones - 1, 0) WHERE id = ?");
        $restar->bind_param("i", $cliente_id);
        $restar->execute();

        $mensaje = "Cita eliminada y sesión restada del cliente.";
    } else {
        $mensaje = "Error al eliminar la cita.";
    }
}
}

$clientes = $conexion->query("SELECT * FROM clientes ORDER BY nombre");

$citas = $conexion->query("
    SELECT c.*, cl.nombre 
    FROM citas c 
    JOIN clientes cl ON c.cliente_id = cl.id 
    ORDER BY c.fecha DESC, c.hora DESC
");
?>

<?php include 'header.php'; ?>

<div class="container mt-5">
    <h2 class="text-center mb-5">Agendar Nueva Cita 🌸</h2>

    <?php if ($mensaje): ?>
        <div class="alert alert-info alert-dismissible fade show text-center">
            <?php echo $mensaje; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Formulario Nueva Cita - todos los campos del mismo tamaño -->
<div class="card shadow-lg mb-5 bg-white rounded">
    <div class="card-body p-5">
        <h4 class="text-center mb-5 text-pink fw-bold">Nueva Cita 🌸</h4>
        <form method="POST">
            <input type="hidden" name="agendar" value="1">
            <div class="row g-4">
                <!-- Cliente -->
                <div class="col-12">
                    <label class="form-label fw-bold text-pink">Cliente</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-person-fill"></i></span>
                        <select name="cliente_id" class="form-select rounded-end" required>
                            <option value="">Seleccionar cliente...</option>
                            <?php while($cl = $clientes->fetch_assoc()): ?>
                                <option value="<?php echo $cl['id']; ?>"><?php echo htmlspecialchars($cl['nombre']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>

                <!-- Fecha -->
                <div class="col-md-6">
                    <label class="form-label fw-bold text-pink">Fecha</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-calendar3"></i></span>
                        <input type="date" name="fecha" class="form-control rounded-end" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                </div>

                <!-- Hora -->
                <div class="col-md-6">
                    <label class="form-label fw-bold text-pink">Hora</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-clock"></i></span>
                        <input type="time" name="hora" class="form-control rounded-end" required>
                    </div>
                </div>

                <!-- Servicio -->
                <div class="col-md-8">
                    <label class="form-label fw-bold text-pink">Servicio</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-scissors"></i></span>
                        <select name="servicio" class="form-select rounded-end" required>
                            <option value="">Seleccionar servicio...</option>
                            <option value="Softgel">Softgel</option>
                            <option value="Esmaltado Permanente">Esmaltado Permanente</option>                          
                            <option value="Capping Rubber ">Capping Rubber</option>
                            <option value="Capping Acrílico">Capping Acrílico</option>
                            <option value="Retiro Softgel">Retiro Softgel</option>
                            <option value="Retiro Capping">Retiro Capping</option>
                            <option value="Retiro Esmaltado">Retiro Esmaltado</option>
                        </select>
                    </div>
                </div>

                <!-- Precio -->
                <div class="col-md-4">
                    <label class="form-label fw-bold text-pink">Precio</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light">$</span>
                        <input type="number" step="0.01" name="precio" class="form-control rounded-end text-end" placeholder="0.00" required>
                    </div>
                </div>
            </div>

            <!-- Botón Agendar centrado -->
            <div class="text-center mt-5">
                <button type="submit" class="btn btn-pink btn-lg px-5 rounded-pill shadow">
                    <i class="bi bi-calendar-plus-fill me-2"></i> Agendar Cita
                </button>
            </div>
        </form>
    </div>
</div>
   <!-- Citas Agendadas - estilo tarjetas como en clientes.php -->
<h3 class="text-center mb-5">Citas Agendadas 📅</h3>

<?php if ($citas->num_rows == 0): ?>
    <div class="text-center py-5">
        <i class="bi bi-calendar-x" style="font-size: 5rem; color: #ffb6c1;"></i>
        <p class="mt-4 text-muted fs-4">No hay citas agendadas aún.</p>
        <p class="text-muted">¡Empieza agendando la primera! 🌸</p>
    </div>
<?php else: ?>
    <div class="row g-3 g-md-4">
        <?php while($cita = $citas->fetch_assoc()): ?>
            <div class="col-12">
                <div class="card shadow-sm border-pink rounded-3">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1 me-3">
                                <h5 class="mb-2"><?php echo htmlspecialchars($cita['nombre']); ?></h5>
                                <p class="text-muted small mb-1">
                                    <i class="bi bi-calendar-event text-pink me-2"></i>
                                    <strong><?php echo date('d/m/Y', strtotime($cita['fecha'])); ?></strong> 
                                    a las <strong><?php echo $cita['hora']; ?></strong>
                                </p>
                                <p class="mb-1">
                                    <i class="bi bi-scissors text-pink me-2"></i>
                                    <?php echo htmlspecialchars($cita['servicio']); ?>
                                </p>
                                <p class="mb-0 fw-bold text-pink">
                                    <i class="bi bi-currency-dollar text-pink me-1"></i>
                                    $<?php echo number_format($cita['precio'], 2); ?>
                                </p>
                            </div>
                            <div class="text-end">
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="cita_id" value="<?php echo $cita['id']; ?>">
                                    <button type="submit" name="eliminar_cita" class="btn btn-outline-danger btn-sm rounded-pill" onclick="return confirm('¿Eliminar esta cita?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php endif; ?>

<div class="text-center mt-5 mb-5">
    <a href="inicio.php" class="btn btn-pink btn-lg rounded-pill px-5 shadow">
        ← Volver al menú principal
    </a>
</div>
<?php include 'footer.php'; ?>