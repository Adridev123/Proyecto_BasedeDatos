<?php
// Barra de navegación de Fera Motors (negra, sin buscador)
// Sin JavaScript: los menús se abren con CSS (hover / focus-within)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$logueado = isset($_SESSION["usuario_id"]);

$menus = [
    // Coches / Marcas / Modelos
    "Modelos" => [
        "Corolla"         => "corolla.html",
        "Yaris Hatchback" => "yaris.html",
    ],
    // FormasDePago / Permutaciones / Seguros (relacionadas con Compras)
    "Compra" => [
        "Formas de pago"    => "FormasDePago.php",
        "Permutá tu usado"  => "Permutas.php",
        "Seguros"           => "Seguros.php",
    ],
    // NUEVA: PruebasDeManejo / Consecionarios + Provincias
    "Probá" => [
        "Prueba de manejo" => "PruebaDeManejo.php",
        "Concesionarios"   => "Concesionarios.php",
    ],
    // Piezas / Envios
    "Mi Fera" => [
        "Repuestos"            => "Repuestos.php",
        "Seguimiento de envío" => "SeguimientoEnvio.php",
    ],
    // Contactos (Telefono, Gmail)
    "Contactanos" => [
        "Teléfono" => "Telefono.php",
        "Correo"   => "Correo.php",
    ],
];

$iconoUsuario = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">'
              . '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg>';
?>
<link rel="stylesheet" href="css/navbar.css">

<div class="fm-barra">

    <a href="index.php" class="fm-logo">FERA MOTORS</a>

    <nav class="fm-menu">
        <?php foreach ($menus as $titulo => $links): ?>
            <div class="fm-item" tabindex="0">
                <span class="fm-titulo"><?php echo htmlspecialchars($titulo); ?> <span class="fm-flecha">▾</span></span>
                <div class="fm-desplegable">
                    <?php foreach ($links as $texto => $destino): ?>
                        <a href="<?php echo htmlspecialchars($destino); ?>"><?php echo htmlspecialchars($texto); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </nav>

    <div class="fm-usuario-zona">
        <!-- Ícono de usuario con menú (cambia según haya sesión o no) -->
        <div class="fm-item fm-usuario" tabindex="0" aria-label="Cuenta">
            <span class="fm-icono"><?php echo $iconoUsuario; ?></span>
            <div class="fm-desplegable fm-desplegable-derecha">
                <?php if ($logueado): ?>
                    <span class="fm-saludo">Hola, <?php echo htmlspecialchars($_SESSION["nombre"] ?? ""); ?></span>
                    <a href="MiCuenta.php">Mi cuenta</a>
                    <a href="EditarPerfil.php">Editar perfil</a>
                    <a href="php/logout.php" class="fm-salir">Cerrar sesión</a>
                <?php else: ?>
                    <a href="IniciarSesion.php">Iniciar sesión</a>
                    <a href="Registrarse.php">Registrarse</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>