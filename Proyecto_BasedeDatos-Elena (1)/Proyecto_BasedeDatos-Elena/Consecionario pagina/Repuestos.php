<?php
session_start();
include_once 'php/conexion.php';
include_once 'php/funciones.php';

$logueado = isset($_SESSION["usuario_id"]);
$error = "";

$pagos  = consultar($conexion, "SELECT IDFormaDePago, Tipo FROM FormasDePago");
$piezas = consultar($conexion,
    "SELECT p.IDPieza, p.Nombre, p.Stock, p.Precio, m.Nombre AS Marca, mo.Nombre AS Modelo
     FROM Piezas p
     LEFT JOIN Marcas m   ON m.IDMarca = p.IDMarca
     LEFT JOIN Modelos mo ON mo.IDModelo = p.IDModelo
     ORDER BY mo.Nombre, p.Nombre");

// Comprar una pieza: guarda la compra y descuenta el stock
if ($_SERVER["REQUEST_METHOD"] === "POST" && $logueado) {
    $pieza = buscar($piezas, "IDPieza", $_POST["pieza"] ?? 0);
    $pago  = buscar($pagos, "IDFormaDePago", $_POST["pago"] ?? 0);

    if (!$pieza || !$pago) {
        $error = "Elegí una pieza y una forma de pago.";
    } elseif ($pieza["Stock"] < 1) {
        $error = "Esa pieza no tiene stock.";
    } else {
        consultar($conexion, "INSERT INTO Compras (IDCliente, IDPieza, IDFormaDePago, Total) VALUES (?, ?, ?, ?)",
                  "iiid", idCliente($conexion), $pieza["IDPieza"], $pago["IDFormaDePago"], $pieza["Precio"]);
        consultar($conexion, "UPDATE Piezas SET Stock = Stock - 1 WHERE IDPieza = ?", "i", $pieza["IDPieza"]);
        header("Location: Repuestos.php?ok=1");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repuestos - Fera Motors</title>
    <link rel="stylesheet" href="css/paginas.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="pagina-titulo">
        <h1>REPUESTOS</h1>
        <p>Piezas originales para tu Fera</p>
    </div>

    <div class="pagina-caja">
        <h2>Piezas disponibles</h2>
        <p>Trabajamos con piezas según la marca y el modelo de tu auto. Los precios están en pesos argentinos.</p>

        <?php if (isset($_GET["ok"])): ?><div class="msg-ok">¡Compra registrada! La ves en "Formas de pago → Mis compras".</div><?php endif; ?>
        <?php if ($error): ?><div class="msg-error"><?php echo h($error); ?></div><?php endif; ?>

        <div class="tabla-scroll">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Pieza</th><th>Marca</th><th>Modelo</th><th>Stock</th><th>Precio</th><th>Comprar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($piezas as $p): ?>
                        <tr>
                            <td><?php echo h($p["Nombre"]); ?></td>
                            <td><?php echo h($p["Marca"]); ?></td>
                            <td><?php echo h($p["Modelo"]); ?></td>
                            <td<?php echo $p["Stock"] <= 5 ? ' class="stock-bajo"' : ''; ?>><?php echo $p["Stock"]; ?></td>
                            <td><?php echo pesos($p["Precio"]); ?></td>
                            <td>
                                <?php if (!$logueado): ?>
                                    <a href="IniciarSesion.php">Iniciá sesión</a>
                                <?php elseif ($p["Stock"] < 1): ?>
                                    Sin stock
                                <?php else: ?>
                                    <form method="POST" class="form-inline">
                                        <input type="hidden" name="pieza" value="<?php echo $p["IDPieza"]; ?>">
                                        <select name="pago" required>
                                            <?php foreach ($pagos as $f): ?>
                                                <option value="<?php echo $f["IDFormaDePago"]; ?>"><?php echo h($f["Tipo"]); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn-comprar">Comprar</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="pagina-aviso">Las piezas con poco stock aparecen en rojo. Consultá disponibilidad en tu concesionario.</div>
        <a class="btn-volver" href="index.php">Volver al inicio</a>
    </div>

    <?php include 'PieDePagina.php'; ?>
</body>
</html>
