<?php
session_start();
include_once 'php/conexion.php';
include_once 'php/funciones.php';

define("COSTO_ENVIO", 25000);
$logueado = isset($_SESSION["usuario_id"]);
$error = "";

$pagos   = consultar($conexion, "SELECT IDFormaDePago, Tipo FROM FormasDePago");
$seguros = consultar($conexion, "SELECT IDSeguro, Nivel, Costo FROM Seguros ORDER BY Costo");
$coches  = cochesDisponibles($conexion);

// Comprar un coche: guarda la compra (y el envío si se pidió)
if ($_SERVER["REQUEST_METHOD"] === "POST" && $logueado) {
    $coche  = buscar($coches, "IDCoche", $_POST["coche"] ?? 0);
    $pago   = buscar($pagos, "IDFormaDePago", $_POST["pago"] ?? 0);
    $seguro = buscar($seguros, "IDSeguro", $_POST["seguro"] ?? 0);   // null = sin seguro
    $envio  = isset($_POST["envio"]);

    if (!$coche || !$pago) {
        $error = "Elegí un coche y una forma de pago.";
    } else {
        $total = $coche["Precio"] + ($seguro ? $seguro["Costo"] : 0) + ($envio ? COSTO_ENVIO : 0);
        consultar($conexion, "INSERT INTO Compras (IDCliente, IDCoche, IDFormaDePago, IDSeguro, Total) VALUES (?, ?, ?, ?, ?)",
                  "iiiid", idCliente($conexion), $coche["IDCoche"], $pago["IDFormaDePago"], $seguro ? $seguro["IDSeguro"] : null, $total);
        $idCompra = mysqli_insert_id($conexion);

        if ($envio) {
            consultar($conexion,
                "INSERT INTO Envios (IDConsecionario, IDCompra, Costo, FechaSalida, FechaLLegada, Estado)
                 VALUES (?, ?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'En viaje')",
                "iid", $coche["IDConsecionario"], $idCompra, COSTO_ENVIO);
        }
        header("Location: FormasDePago.php?ok=1");
        exit();
    }
}

// Historial de compras del cliente
$compras = $logueado ? consultar($conexion,
    "SELECT c.IDCompra, c.Total, c.Fecha, f.Tipo, s.Nivel, co.Matricula, mo.Nombre AS Modelo, pi.Nombre AS Pieza
     FROM Compras c
     LEFT JOIN FormasDePago f ON f.IDFormaDePago = c.IDFormaDePago
     LEFT JOIN Seguros s      ON s.IDSeguro = c.IDSeguro
     LEFT JOIN Coches co      ON co.IDCoche = c.IDCoche
     LEFT JOIN Marcas m       ON m.IDMarca = co.IDMarca
     LEFT JOIN Modelos mo     ON mo.IDModelo = m.IDModelo
     LEFT JOIN Piezas pi      ON pi.IDPieza = c.IDPieza
     WHERE c.IDCliente = ? ORDER BY c.IDCompra DESC", "i", idCliente($conexion)) : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formas de pago - Fera Motors</title>
    <link rel="stylesheet" href="css/paginas.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="pagina-titulo">
        <h1>FORMAS DE PAGO</h1>
        <p>Elegí cómo querés pagar tu Fera</p>
    </div>

    <div class="pagina-caja">
        <h2>Medios disponibles</h2>
        <ul>
            <?php foreach ($pagos as $f): ?>
                <li><?php echo h($f["Tipo"]); ?></li>
            <?php endforeach; ?>
        </ul>
        <p>La forma de pago elegida queda registrada en tu compra junto con el total.</p>

        <h2>Comprá tu Fera</h2>
        <?php if (isset($_GET["ok"])): ?><div class="msg-ok">¡Compra registrada!</div><?php endif; ?>
        <?php if ($error): ?><div class="msg-error"><?php echo h($error); ?></div><?php endif; ?>

        <?php if (!$logueado): ?>
            <div class="pagina-aviso">Para comprar tenés que <a href="IniciarSesion.php">iniciar sesión</a>.</div>
        <?php elseif (!$coches): ?>
            <div class="pagina-aviso">Por ahora no hay coches disponibles.</div>
        <?php else: ?>
            <form method="POST" class="form-pagina">
                <label>Coche</label>
                <select name="coche" required>
                    <?php foreach ($coches as $c): ?>
                        <option value="<?php echo $c["IDCoche"]; ?>"><?php echo h($c["Modelo"] . " - " . $c["Matricula"] . " - " . $c["Sucursal"] . " - " . pesos($c["Precio"])); ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Forma de pago</label>
                <select name="pago" required>
                    <?php foreach ($pagos as $f): ?>
                        <option value="<?php echo $f["IDFormaDePago"]; ?>"><?php echo h($f["Tipo"]); ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Seguro (opcional)</label>
                <select name="seguro">
                    <option value="0">Sin seguro</option>
                    <?php foreach ($seguros as $s): ?>
                        <option value="<?php echo $s["IDSeguro"]; ?>"><?php echo h($s["Nivel"] . " - " . pesos($s["Costo"])); ?></option>
                    <?php endforeach; ?>
                </select>

                <label><input type="checkbox" name="envio" value="1"> Quiero envío a domicilio (<?php echo pesos(COSTO_ENVIO); ?>)</label>

                <button type="submit" class="btn-comprar">Confirmar compra</button>
            </form>

            <h2 style="margin-top:30px">Mis compras</h2>
            <?php if (!$compras): ?>
                <p>Todavía no hiciste compras.</p>
            <?php else: ?>
                <div class="tabla-scroll">
                    <table class="tabla">
                        <thead><tr><th>N°</th><th>Fecha</th><th>Producto</th><th>Pago</th><th>Seguro</th><th>Total</th></tr></thead>
                        <tbody>
                            <?php foreach ($compras as $c): ?>
                                <tr>
                                    <td><?php echo $c["IDCompra"]; ?></td>
                                    <td><?php echo h(substr($c["Fecha"], 0, 10)); ?></td>
                                    <td><?php echo $c["Modelo"] ? h($c["Modelo"] . " (" . $c["Matricula"] . ")") : h($c["Pieza"]); ?></td>
                                    <td><?php echo h($c["Tipo"]); ?></td>
                                    <td><?php echo h($c["Nivel"] ?? "-"); ?></td>
                                    <td><?php echo pesos($c["Total"]); ?></td>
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
