<?php
session_start();
if (!isset($_SESSION['cedula'])) {
    echo "Debes iniciar sesión.";
    exit;
}
/*
$conexion = new mysqli("10.10.35.45", "herrera", "Herrera.2025", "Herrera_4");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
*/
$conexion = new mysqli("localhost", "root", "erick", "autos_venta");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
$sql = "
    SELECT sc.id, sc.estado, sc.fecha_solicitud, a.placa, a.marca, a.modelo, u.nombre AS comprador
    FROM solicitudes_compra sc
    JOIN autos a ON sc.placa_auto = a.placa
    JOIN usuarios u ON sc.cedula_comprador = u.cedula
    WHERE a.cedula_usuario = ?
    ORDER BY sc.fecha_solicitud DESC
";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $cedula_dueno);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Solicitudes recibidas</h2>

<?php while ($sol = $result->fetch_assoc()): ?>
    <div>
        <p><b>Auto:</b> <?= $sol['marca'] . " " . $sol['modelo'] . " (" . $sol['placa'] . ")" ?></p>
        <p><b>Comprador:</b> <?= $sol['comprador'] ?></p>
        <p><b>Fecha:</b> <?= $sol['fecha_solicitud'] ?></p>
        <p><b>Estado:</b> <?= $sol['estado'] ?></p>

        <?php if ($sol['estado'] === 'pendiente'): ?>
        <form method="POST" action="responder_solicitud.php">
            <input type="hidden" name="id" value="<?= $sol['id'] ?>">
            <button name="accion" value="aceptado" type="submit">Aceptar</button>
            <button name="accion" value="rechazado" type="submit">Rechazar</button>
        </form>
        <?php endif; ?>
    </div>
    <hr>
<?php endwhile; ?>
