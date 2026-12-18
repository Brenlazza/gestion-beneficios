<?php $actual=usuarioActual(); ?>
<?php if($actual): ?>
<nav class="navbar topbar navbar-expand bg-white border-bottom fixed-top">
  <div class="container-fluid">
    <button class="btn btn-outline-primary d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuLateral" aria-controls="menuLateral" aria-label="Abrir menú"><?=icono('menu')?></button>
    <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="index.php?c=home&a=panel"><?=icono('corazon','icono-verde icono-lg')?> Gestión de Beneficios</a>
    <form class="d-none d-md-flex ms-auto me-3 buscador" action="index.php" method="get">
      <input type="hidden" name="c" value="home"><input type="hidden" name="a" value="buscar">
      <input class="form-control" name="q" placeholder="Buscar campañas, productos..." required>
    </form>
    <div class="dropdown">
      <button class="btn dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <?php if(!empty($actual['foto_perfil'])): ?><img class="avatar" src="<?= e($actual['foto_perfil']) ?>" alt="Perfil"><?php else: ?><span class="avatar avatar-texto"><?= e(strtoupper(substr($actual['nombre'],0,1))) ?></span><?php endif; ?>
        <span class="d-none d-sm-inline"><?= e($actual['nombre']) ?></span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end"><li><a class="dropdown-item" href="index.php?c=usuario&a=perfil"><?=icono('perfil','icono-azul')?> Mi perfil</a></li><li><hr class="dropdown-divider"></li><li><a class="dropdown-item text-danger" href="index.php?c=usuario&a=salir"><?=icono('salir','icono-rojo')?> Cerrar sesión</a></li></ul>
    </div>
  </div>
</nav>
<aside class="offcanvas-lg offcanvas-start sidebar" tabindex="-1" id="menuLateral">
  <div class="offcanvas-header"><h5>Menú</h5><button class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#menuLateral"></button></div>
  <div class="offcanvas-body d-block p-3">
    <a href="index.php?c=home&a=panel"><?=icono('inicio','icono-azul')?> <span>Panel</span></a>
    <?php if(esAdministrador()): ?><a href="index.php?c=campania&a=inicio"><?=icono('campania','icono-violeta')?> <span>Campañas</span></a><a href="index.php?c=producto&a=inicio"><?=icono('producto','icono-naranja')?> <span>Productos y stock</span></a><a href="index.php?c=vendedor&a=inicio"><?=icono('usuarios','icono-verde')?> <span>Vendedores</span></a><?php endif; ?>
    <a href="index.php?c=venta&a=inicio"><?=icono('venta','icono-azul')?> <span>Ventas</span></a><a href="index.php?c=pago&a=inicio"><?=icono('pago','icono-verde')?> <span>Pagos</span></a><a href="index.php?c=rendicion&a=inicio"><?=icono('rendicion','icono-naranja')?> <span>Rendiciones</span></a>
    <?php if(esAdministrador()): ?><a href="index.php?c=reporte&a=inicio"><?=icono('reporte','icono-violeta')?> <span>Reportes</span></a><?php else:?><a href="index.php?c=vendedor&a=historial"><?=icono('calendario','icono-violeta')?> <span>Mi historial</span></a><a href="index.php?c=reporte&a=resumenVendedorPdf"><?=icono('reporte','icono-verde')?> <span>Mi resumen PDF</span></a><?php endif; ?>
    <a href="index.php?c=usuario&a=perfil"><?=icono('perfil','icono-azul')?> <span>Mi perfil</span></a>
  </div>
</aside>
<div class="contenido">
<?php else: ?>
<nav class="navbar navbar-expand bg-white border-bottom"><div class="container"><a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="index.php"><?=icono('corazon','icono-verde icono-lg')?> Gestión de Beneficios</a><div class="ms-auto"><a class="btn btn-outline-primary me-2" href="index.php?c=usuario&a=login"><?=icono('entrar')?>Ingresar</a><a class="btn btn-primary" href="index.php?c=usuario&a=registro"><?=icono('perfil')?>Registrarse</a></div></div></nav>
<div>
<?php endif; ?>
<?php $flash=obtenerMensaje(); if($flash): ?><div class="container-fluid pt-3"><div class="alert alert-<?= e($flash['tipo']) ?> alert-dismissible fade show"><?= e($flash['texto']) ?><button class="btn-close" data-bs-dismiss="alert"></button></div></div><?php endif; ?>
