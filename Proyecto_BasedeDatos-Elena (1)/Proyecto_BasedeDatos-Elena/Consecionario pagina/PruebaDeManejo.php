<?php
session_start();
include_once 'php/conexion.php';
include_once 'php/funciones.php';

$logueado = isset($_SESSION["usuario_id"]);
$error = "";
$duraciones = ["30 minutos", "45 minutos", "1 hora"];
$coches = cochesDisponibles($conexion, false);   // se puede probar cualquier coche del concesionario

if ($_SERVER["REQUEST_METHOD"] === "POST" && $logueado) {
    $coche    = buscar($coches, "IDCoche", $_POST["coche"] ?? 0);
    $fecha    = $_POST["fecha"] ?? "";
    $duracion = $_POST["duracion"] ?? "";
    $d = DateTime::createFromFormat("Y-m-d", $fecha);

    if (!$coche || !in_array($duracion, $duraciones) || !$d || $d->format("Y-m-d") !== $fecha || $fecha < date("Y-m-d")) {
        $error = "Elegí un coche, una duración y una fecha de hoy en adelante.";
    } else {
        // El empleado que acompaña es el asignado a ese coche
        consultar($conexion, "INSERT INTO PruebasDeManejo (IDCliente, IDCoche, IDEmpleado, Fecha, Duracion) VALUES (?, ?, ?, ?, ?)",
                  "iiiss", idCliente($conexion), $coche["IDCoche"], $coche["IDEmpleado"], $fecha, $duracion);
        header("Location: PruebaDeManejo.php?ok=1");
        exit();
    }
}

$pruebas = $logueado ? consultar($conexion,
    "SELECT t.Fecha, t.Duracion, mo.Nombre AS Modelo, c.Matricula, s.Nombre AS Sucursal, e.Nombre, e.Apellido
     FROM PruebasDeManejo t
     JOIN Coches c             ON c.IDCoche = t.IDCoche
     JOIN Marcas m             ON m.IDMarca = c.IDMarca
     JOIN Modelos mo           ON mo.IDModelo = m.IDModelo
     LEFT JOIN Consecionarios s ON s.IDConsecionario = c.IDConsecionario
     LEFT JOIN Empleados e      ON e.IDEmpleado = t.IDEmpleado
     WHERE t.IDCliente = ? ORDER BY t.Fecha DESC", "i", idCliente($conexion)) : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba de manejo - Fera Motors</title>
    <link rel="stylesheet" href="css/paginas.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="pagina-titulo">
        <h1>PRUEBA DE MANEJO</h1>
        <p>Probá tu Fera antes de decidir</p>
    </div>

    <div class="pagina-caja">
        <h2>Qué incluye</h2>
        <ul>
            <li>Elegís el coche que querés probar.</li>
            <li>Un empleado del concesionario te acompaña durante la prueba.</li>
            <li>Se registra la fecha y la duración de la prueba.</li>
        </ul>

        <?php if (isset($_GET["ok"])): ?><div class="msg-ok">¡Prueba de manejo reservada!</div><?php endif; ?>
        <?php if ($error): ?><div class="msg-error"><?php echo h($error); ?></div><?php endif; ?>

        <?php if (!$logueado): ?>
            <div class="pagina-aviso">Para reservar tenés que <a href="IniciarSesion.php">iniciar sesión</a>.</div>
        <?php else: ?>
            <form method="POST" class="form-pagina">
                <label>Coche a probar</label>
                <select name="coche" required>
                    <?php foreach ($coches as $c): ?>
                        <option value="<?php echo $c["IDCoche"]; ?>"><?php echo h($c["Modelo"] . " - " . $c["Matricula"] . " - " . $c["Sucursal"]); ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Fecha</label>
                <input type="date" name="fecha" min="<?php echo date("Y-m-d"); ?>" required>

                <label>Duración</label>
                <select name="duracion" required>
                    <?php foreach ($duraciones as $d): ?>
                        <option><?php echo $d; ?></option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="btn-comprar">Reservar prueba</button>
            </form>

            <h2 style="margin-top:30px">Mis pruebas de manejo</h2>
            <?php if (!$pruebas): ?>
                <p>Todavía no reservaste pruebas.</p>
            <?php else: ?>
                <div class="tabla-scroll">
                    <table class="tabla">
                        <thead><tr><th>Fecha</th><th>Coche</th><th>Concesionario</th><th>Empleado</th><th>Duración</th></tr></thead>
                        <tbody>
                            <?php foreach ($pruebas as $p): ?>
                                <tr>
                                    <td><?php echo h($p["Fecha"]); ?></td>
                                    <td><?php echo h($p["Modelo"] . " (" . $p["Matricula"] . ")"); ?></td>
                                    <td><?php echo h($p["Sucursal"]); ?></td>
                                    <td><?php echo h(trim($p["Nombre"] . " " . $p["Apellido"])); ?></td>
                                    <td><?php echo h($p["Duracion"]); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <a class="btn-volver" href="index.php">Volver al inicio</a>
    </div>

    <?php include 'PieDePagina.php'; ?>
</body>
</html>
