<?php
// Teléfono (sección del menú de Fera Motors)
include 'php/sucursales.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teléfono - Fera Motors</title>
    <link rel="stylesheet" href="css/paginas.css">
</head>
<body>
    <!--NAVBAR-->
    <?php include 'navbar.php'; ?>
    <!--NAVBAR-->

    <div class="pagina-titulo">
        <h1>TELÉFONO</h1>
        <p>Comunicate con nosotros por teléfono</p>
    </div>

    <div class="pagina-caja">
        <h2>Línea de atención</h2>
        <p>Cada concesionario tiene su propio número para atender tus consultas sobre modelos, compras, repuestos y envíos.</p>

        <?php foreach ($sucursales as $s): ?>
            <div class="sucursal">
                <h3><?php echo htmlspecialchars($s["nombre"]); ?></h3>
                <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($s["telefono"]); ?></p>
                <p><strong>Horario de atención:</strong> <?php echo htmlspecialchars($s["horario"]); ?></p>
            </div>
        <?php endforeach; ?>

        <a class="btn-volver" href="index.php">Volver al inicio</a>
    </div>

    <!--Piedepagina-->
    <?php include 'PieDePagina.php'; ?>
    <!--Piedepagina-->
</body>
</html>