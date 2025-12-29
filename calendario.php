<?php 
// Forzar NO caché
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

require 'sesion.php';
require 'conexion.php';

// Mes y año actual o desde GET
$mes = isset($_GET['mes']) ? (int)$_GET['mes'] : date('m');
$año = isset($_GET['año']) ? (int)$_GET['año'] : date('Y');

// Fecha seleccionada para mostrar citas del día
$fecha_seleccionada = isset($_GET['fecha']) ? $_GET['fecha'] : null;

// 1. Obtener TODAS las fechas con citas (para marcarlas en cualquier mes)
$todas_citas = $conexion->query("SELECT DATE(fecha) as fecha_date FROM citas");
$fechas_con_citas = [];
while ($row = $todas_citas->fetch_assoc()) {
    $fechas_con_citas[$row['fecha_date']] = true;
}

// 2. Obtener citas del mes actual para mostrar detalles
$citas_mes = $conexion->prepare("
    SELECT DATE(fecha) as fecha_date, c.nombre, citas.hora, citas.servicio
    FROM citas 
    JOIN clientes c ON citas.cliente_id = c.id 
    WHERE MONTH(fecha) = ? AND YEAR(fecha) = ?
    ORDER BY fecha, hora
");
$citas_mes->bind_param("ii", $mes, $año);
$citas_mes->execute();
$result_citas = $citas_mes->get_result();

$citas_por_dia = [];
while ($row = $result_citas->fetch_assoc()) {
    $fecha = $row['fecha_date'];
    $citas_por_dia[$fecha][] = [
        'nombre' => $row['nombre'],
        'hora' => $row['hora'],
        'servicio' => $row['servicio']
    ];
}

// Configuración del mes
$primer_dia = mktime(0, 0, 0, $mes, 1, $año);
$dia_semana = date('w', $primer_dia);
$dias_mes = date('t', $primer_dia);

// Navegación
$mes_anterior = $mes - 1;
$año_anterior = $año;
if ($mes_anterior == 0) { $mes_anterior = 12; $año_anterior--; }

$mes_siguiente = $mes + 1;
$año_siguiente = $año;
if ($mes_siguiente == 13) { $mes_siguiente = 1; $año_siguiente++; }

$nocache = time();
?>

<?php include 'header.php'; ?>

<div class="container mt-4">
    <h2 class="text-center mb-4 text-pink fw-bold">Calendario de Citas 📅</h2>

    <div class="card shadow-lg bg-white rounded">
        <div class="card-body p-3 p-md-5">
            <!-- Navegación -->
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <a href="calendario.php?mes=<?php echo $mes_anterior; ?>&año=<?php echo $año_anterior; ?>&nocache=<?php echo $nocache; ?>" 
                   class="btn btn-outline-pink rounded-pill px-4">
                    ← Anterior
                </a>
                <h4 class="mb-0 text-pink fw-bold text-center flex-grow-1">
                    <?php echo date('F Y', $primer_dia); ?>
                </h4>
                <a href="calendario.php?mes=<?php echo $mes_siguiente; ?>&año=<?php echo $año_siguiente; ?>&nocache=<?php echo $nocache; ?>" 
                   class="btn btn-outline-pink rounded-pill px-4">
                    Siguiente →
                </a>
            </div>

            <!-- Calendario -->
            <div class="table-responsive">
                <table class="table table-bordered text-center calendar-table">
                    <thead class="bg-light-pink text-pink">
                        <tr>
                            <th>Dom</th>
                            <th>Lun</th>
                            <th>Mar</th>
                            <th>Mié</th>
                            <th>Jue</th>
                            <th>Vie</th>
                            <th>Sáb</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $dia = 1;
                        echo '<tr>';
                        for ($i = 0; $i < $dia_semana; $i++) echo '<td class="empty"></td>';
                        
                        while ($dia <= $dias_mes) {
                            $fecha_actual = sprintf("%04d-%02d-%02d", $año, $mes, $dia);
                            $es_hoy = date('Y-m-d') == $fecha_actual;
                            $tiene_citas = isset($fechas_con_citas[$fecha_actual]);
                            $clase = $es_hoy ? 'bg-pink text-white' : ($tiene_citas ? 'bg-light-pink' : '');
                            
                            echo '<td class="day-cell py-3 ' . $clase . '">';
                            echo '<div class="fw-bold fs-5">' . $dia . '</div>';
                            
                            if ($tiene_citas) {
                                echo '<a href="calendario.php?mes=' . $mes . '&año=' . $año . '&fecha=' . $fecha_actual . '&nocache=' . $nocache . '" class="text-decoration-none">';
                                echo '<small class="d-block mt-1 text-pink fw-bold">● Citas</small>';
                                echo '</a>';
                            }
                            echo '</td>';
                            
                            if (++$dia_semana == 7) {
                                echo '</tr><tr>';
                                $dia_semana = 0;
                            }
                            $dia++;
                        }
                        while ($dia_semana > 0 && $dia_semana < 7) {
                            echo '<td class="empty"></td>';
                            $dia_semana++;
                        }
                        echo '</tr>';
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Citas del día seleccionado -->
            <?php if ($fecha_seleccionada && isset($citas_por_dia[$fecha_seleccionada])): ?>
                <div class="mt-4 p-4 bg-light-pink rounded-3">
                    <h5 class="text-pink fw-bold text-center mb-4">
                        Citas del <?php echo date('d/m/Y', strtotime($fecha_seleccionada)); ?>
                    </h5>
                    <?php foreach ($citas_por_dia[$fecha_seleccionada] as $cita): ?>
                        <div class="border-bottom border-pink pb-3 mb-3">
                            <strong class="text-pink"><?php echo htmlspecialchars($cita['nombre']); ?></strong><br>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i><?php echo $cita['hora']; ?> 
                                - <?php echo htmlspecialchars($cita['servicio']); ?>
                            </small>
                        </div>
                    <?php endforeach; ?>
                    <div class="text-center">
                        <a href="calendario.php?mes=<?php echo $mes; ?>&año=<?php echo $año; ?>&nocache=<?php echo $nocache; ?>" 
                           class="btn btn-outline-pink rounded-pill px-4">
                            ← Volver al calendario
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Leyenda -->
            <div class="text-center mt-4">
                <small class="text-muted">
                    <span class="bg-pink text-white px-3 py-1 rounded-pill">Hoy</span> • 
                    <span class="bg-light-pink px-3 py-1 rounded-pill">Día con citas (toca para ver)</span>
                </small>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="inicio.php" class="btn btn-pink btn-lg rounded-pill px-5 shadow">
            ← Volver al menú principal
        </a>
    </div>
</div>

<?php include 'footer.php'; ?>