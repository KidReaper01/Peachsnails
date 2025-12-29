<?php require 'sesion.php'; ?>
<?php include 'header.php'; ?>

<div class="container mt-5">
    <div class="text-center mb-5">
        <h2 class="text-pink fw-bold">Bienvenida al Panel de Administración</h2>
        <p class="text-muted fs-5">Gestiona tus clientes y citas con amor 🌸</p>
    </div>

    <div class="row g-4 justify-content-center">
        <!-- Gestión de Clientes -->
        <div class="col-12 col-md-8 col-lg-6">
            <a href="clientes.php" class="btn btn-light-pink text-decoration-none shadow-sm d-block py-4 rounded-4">
                <i class="bi bi-people-fill fs-1 text-pink mb-3 d-block"></i>
                <h4 class="text-pink fw-bold mb-1">Gestión de Clientes</h4>
                <p class="text-muted small mb-0">Clientes, tarjetas y historial</p>
            </a>
        </div>

        <!-- Agendar Citas -->
        <div class="col-12 col-md-8 col-lg-6">
            <a href="citas.php" class="btn btn-light-pink text-decoration-none shadow-sm d-block py-4 rounded-4">
                <i class="bi bi-calendar-check-fill fs-1 text-pink mb-3 d-block"></i>
                <h4 class="text-pink fw-bold mb-1">Agendar Citas</h4>
                <p class="text-muted small mb-0">Nueva cita y agenda completa</p>
            </a>
        </div>

        <!-- Ver Calendario de Citas -->
        <div class="col-12 col-md-8 col-lg-6">
            <a href="calendario.php?nocache=<?php echo time(); ?>" 
   class="btn btn-light-pink text-decoration-none shadow-sm d-block py-4 rounded-4">
    <i class="bi bi-calendar-week-fill fs-1 text-pink mb-3 d-block"></i>
    <h4 class="text-pink fw-bold mb-1">Ver Calendario de Citas</h4>
    <p class="text-muted small mb-0">Vista mensual de todas tus citas</p>
</a>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="logout.php" class="btn btn-outline-pink rounded-pill px-5 py-3 shadow">
            <i class="bi bi-box-arrow-right me-2"></i> Cerrar Sesión
        </a>
    </div>
</div>
<?php include 'footer.php'; ?>