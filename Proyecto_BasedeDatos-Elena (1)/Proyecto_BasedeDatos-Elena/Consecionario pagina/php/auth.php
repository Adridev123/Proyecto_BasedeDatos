<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: IniciarSesion.php");
    exit();
}
