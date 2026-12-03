<?php
include "php/auth.php";                 // si no hay sesión, manda a iniciar sesión
include_once 'php/conexion.php';
include_once 'php/funciones.php';

$envios = consultar($conexion,
    "SELECT e.IDEnvio, e.Costo, e.FechaSalida, e.FechaLLegada, e.Estado, s.Nombre AS Sucursal, mo.Nombre AS Modelo, co.Matricula
     FROM Envios e
     JOIN Compras c              ON c.IDCompra = e.IDCompra
     LEFT JOIN Consecionarios s  ON s.IDConsecionario = e.IDConsecionario
     LEFT JOIN Coches co         ON co.IDCoche = c.IDCoche
     LEFT JOIN Marcas m          ON m.IDMarca = co.IDMarca
     LEFT JOIN Modelos mo        ON mo.IDModelo = m.IDModelo
     WHERE c.IDCliente = ? ORDER BY e.IDEnvio DESC", "i", idCliente($conexion));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento de envío - Fera Motors</title>
    <link rel="stylesheet" href="css/paginas.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="pagina-titulo">
        <h1>SEGUIMIENTO DE ENVÍO</h1>
        <p>Seguí el recorrido de tu compra</p>
    </div>

    <div class="pagina-caja">
        <h2>Mis envíos</h2>
        <?php if (!$envios): ?>
            <p>Todavía no tenés envíos. Podés pedirlos al comprar un coche en <a href="FormasDePago.php">Formas de pago</a>.</p>
        <?php else: ?>
            <div class="tabla-scroll">
                <table class="tabla">
                    <thead><tr><th>Coche</th><th>Sale de</th><th>Salida</th><th>Llegada</th><th>Costo</th><th>Estado</th></tr></thead>
                    <tbody>
                        <?php foreach ($envios as $e): ?>
                            <tr>
                                <td><?php echo h($e["Modelo"] . " (" . $e["Matricula"] . ")"); ?></td>
                                <td><?php echo h($e["Sucursal"]); ?></td>
                                <td><?php echo h($e["FechaSalida"]); ?></td>
                                <td><?php echo h($e["FechaLLegada"]); ?></td>
                                <td><?php echo pesos($e["Costo"]); ?></td>
                                <td<?php echo in_array($e["Estado"], ["Atrasado", "Cancelado"]) ? ' class="stock-bajo"' : ''; ?>><?php echo h($e["Estado"]); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <h2 style="margin-top:30px">Estados posibles</h2>
        <ul>
            <li><strong>En viaje:</strong> tu compra ya salió del concesionario.</li>
            <li><strong>Atrasado:</strong> el envío está demorado.</li>
            <li><strong>Entregado:</strong> tu compra llegó a destino.</li>
            <li><strong>Cancelado:</strong> el envío fue cancelado.</li>
        </ul>
        <a class="btn-volver" href="index.php">Volver al inicio</a>
    </div>

    <?php include 'PieDePagina.php'; ?>
</body>
</html>
