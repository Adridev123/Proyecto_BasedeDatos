<?php
include 'php/sucursales.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Concesionarios - Fera Motors</title>
    <link rel="stylesheet" href="css/paginas.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="pagina-titulo">
        <h1>CONCESIONARIOS</h1>
        <p>Encontrá el concesionario Fera más cercano</p>
    </div>

    <div class="pagina-caja">
        <h2>Dónde estamos</h2>
        <p>Tenemos <?php echo count($sucursales); ?> concesionarios. Cada uno cuenta con su equipo de empleados y sus datos de contacto.</p>

        <?php foreach ($sucursales as $s): ?>
            <div class="sucursal">
                <h3><?php echo h($s["nombre"]); ?></h3>
                <p><strong>Dirección:</strong> <?php echo h($s["direccion"]); ?></p>
                <p><strong>Provincia:</strong> <?php echo h($s["provincia"]); ?></p>
                <p><strong>Teléfono:</strong> <?php echo h($s["telefono"]); ?></p>
                <p><strong>Correo:</strong> <a href="mailto:<?php echo h($s["correo"]); ?>"><?php echo h($s["correo"]); ?></a></p>
                <p><strong>Horario:</strong> <?php echo h($s["horario"]); ?></p>
                <p><strong>Empleados:</strong> <?php echo h(implode(", ", $s["empleados"])); ?></p>
            </div>
        <?php endforeach; ?>

        <a class="btn-volver" href="index.php">Volver al inicio</a>
    </div>

    <?php include 'PieDePagina.php'; ?>
</body>
</html>
