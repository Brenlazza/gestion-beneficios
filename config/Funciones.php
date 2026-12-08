<?php
function usuarioActual() {
    return isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
}

function requiereSesion() {
    if (!usuarioActual()) {
        header('Location: index.php?c=usuario&a=login');
        exit;
    }
}

function esAdministrador() {
    return usuarioActual() && usuarioActual()['rol'] === 'ADMINISTRADOR';
}

function requiereAdministrador() {
    requiereSesion();
    if (!esAdministrador()) {
        mensaje('No tenés permiso para ingresar a esa sección.', 'danger');
        header('Location: index.php?c=home&a=panel');
        exit;
    }
}

function e($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

function mensaje($texto, $tipo = 'success') {
    $_SESSION['mensaje'] = $texto;
    $_SESSION['mensaje_tipo'] = $tipo;
}

function obtenerMensaje() {
    if (!isset($_SESSION['mensaje'])) return null;
    $datos = ['texto' => $_SESSION['mensaje'], 'tipo' => $_SESSION['mensaje_tipo']];
    unset($_SESSION['mensaje'], $_SESSION['mensaje_tipo']);
    return $datos;
}

function valorPost($nombre) {
    return isset($_POST[$nombre]) ? trim($_POST[$nombre]) : '';
}

function icono($nombre, $clase = '') {
    $iconos = [
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'inicio' => '<path d="m3 10 9-7 9 7"/><path d="M5 9v11h14V9"/><path d="M9 20v-6h6v6"/>',
        'campania' => '<path d="m3 11 18-5v12L3 14z"/><path d="M11.6 16.5 13 21H7l-1.2-6"/>',
        'producto' => '<path d="m21 8-9 5-9-5 9-5z"/><path d="m3 8 9 5v9l-9-5zM21 8l-9 5v9l9-5z"/>',
        'usuarios' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'venta' => '<circle cx="9" cy="20" r="1"/><circle cx="19" cy="20" r="1"/><path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 8H6"/>',
        'pago' => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h2"/>',
        'rendicion' => '<path d="M9 11h6M9 15h4"/><path d="M5 3h14v18H5z"/><path d="m9 3 1.5-2h3L15 3"/>',
        'reporte' => '<path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/>',
        'perfil' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'buscar' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
        'entrar' => '<path d="M10 17l5-5-5-5M15 12H3"/><path d="M14 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/>',
        'salir' => '<path d="m14 8 4 4-4 4M18 12H6"/><path d="M10 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5"/>',
        'agregar' => '<circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/>',
        'editar' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4z"/>',
        'guardar' => '<path d="M5 3h12l2 2v16H5z"/><path d="M8 3v6h8V3M8 21v-7h8v7"/>',
        'ajustar' => '<path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3"/><path d="M1 14h6M9 8h6M17 16h6"/>',
        'entrega' => '<path d="M3 6h11v11H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="19" r="2"/><circle cx="18" cy="19" r="2"/>',
        'calendario' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>',
        'exito' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
        'alerta' => '<path d="m12 3 10 18H2z"/><path d="M12 9v4M12 17h.01"/>',
        'corazon' => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.7-7.5 1.1-1.1a5.5 5.5 0 0 0 0-7.8z"/>',
        'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7h.01"/>',
        'seguridad' => '<path d="M12 3 4 6v5c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V6z"/><path d="m9 12 2 2 4-4"/>',
        'ayuda' => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.7 2.7 0 1 1 4.2 2.2c-1 .6-1.7 1.1-1.7 2.3M12 17h.01"/>',
        'contacto' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'flecha' => '<path d="m15 18-6-6 6-6"/>',
        'dinero' => '<circle cx="12" cy="12" r="9"/><path d="M16 8h-6a2 2 0 0 0 0 4h4a2 2 0 0 1 0 4H8M12 6v12"/>',
        'stock' => '<path d="M4 7h16v14H4zM2 3h20v4H2zM9 11h6"/>'
    ];
    if (!isset($iconos[$nombre])) return '';
    return '<svg class="icono '.e($clase).'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$iconos[$nombre].'</svg>';
}
