<?php
// Punto de entrada: redirige según haya sesión o no.
require_once __DIR__ . '/config/sesion.php';

$destino = usuario_logueado() ? '/views/dashboard.php' : '/views/login.php';
header('Location: ' . BASE_URL . $destino);
exit;
