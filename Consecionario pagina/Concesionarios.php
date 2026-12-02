<?php
// Concesionarios (sección del menú de Fera Motors)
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
    <!--NAVBAR-->
    <?php include 'navbar.php'; ?>
    <!--NAVBAR-->

    <div class="pagina-titulo">
        <h1>CONCESIONARIOS</h1>
        <p>Encontrá el concesionario Fera más cercano</p>
    </div>

    <div class="pagina-caja">
        <h2>Dónde estamos</h2>
        <p>Tenemos tres concesionarios en la Ciudad de Buenos Aires. Cada uno cuenta con su equipo de empleados y sus datos de contacto.</p>

        <?php foreach ($sucursales as $s): ?>
            <div class="sucursal">
                <h3><?php echo htmlspecialchars($s["nombre"]); ?></h3>
                <p><strong>Dirección:</strong> <?php echo htmlspecialchars($s["direccion"]); ?>, <?php echo htmlspecialchars($s["barrio"]); ?></p>
                <p><strong>Provincia:</strong> <?php echo htmlspecialchars($s["provincia"]); ?></p>
                <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($s["telefono"]); ?></p>
                <p><strong>Correo:</strong> <a href="mailto:<?php echo htmlspecialchars($s["correo"]); ?>"><?php echo htmlspecialchars($s["correo"]); ?></a></p>
                <p><strong>Horario:</strong> <?php echo htmlspecialchars($s["horario"]); ?></p>
            </div>
        <?php endforeach; ?>

        <a class="btn-volver" href="index.php">Volver al inicio</a>
    </div>

    <!--Piedepagina-->
    <?php include 'PieDePagina.php'; ?>
    <!--Piedepagina-->
</body>
</html>