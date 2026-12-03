<?php
include_once 'php/conexion.php';
include_once 'php/funciones.php';
$seguros = consultar($conexion, "SELECT Nivel, Costo FROM Seguros ORDER BY Costo");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguros - Fera Motors</title>
    <link rel="stylesheet" href="css/paginas.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="pagina-titulo">
        <h1>SEGUROS</h1>
        <p>Protegé tu auto con la cobertura que necesites</p>
    </div>

    <div class="pagina-caja">
        <h2>Niveles de cobertura</h2>
        <div class="tabla-scroll">
            <table class="tabla">
                <thead><tr><th>Nivel</th><th>Costo</th></tr></thead>
                <tbody>
                    <?php foreach ($seguros as $s): ?>
                        <tr><td><?php echo h($s["Nivel"]); ?></td><td><?php echo pesos($s["Costo"]); ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p>Podés sumar el seguro que prefieras al comprar tu coche en <a href="FormasDePago.php">Formas de pago</a>.</p>
        <a class="btn-volver" href="index.php">Volver al inicio</a>
    </div>

    <?php include 'PieDePagina.php'; ?>
</body>
</html>
