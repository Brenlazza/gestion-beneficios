<?php require __DIR__.'/../header.php'; require __DIR__.'/../navbar.php'; ?>

<main class="home-portada overflow-hidden">
  <section class="container py-5">
    <div class="row align-items-center g-4 g-lg-5 home-hero">
      <div class="col-lg-5 text-center text-lg-start">
        <span class="badge rounded-pill text-bg-primary px-3 py-2 mb-3">Recaudación organizada</span>
        <h1 class="display-5 fw-bold mb-3">Gestioná tus campañas solidarias en un solo lugar</h1>
        <p class="lead text-secondary mb-4">Controlá productos, stock, vendedores, ventas, pagos, entregas y rendiciones de manera sencilla.</p>
        <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3 text-secondary">
          <span><?=icono('exito','icono-verde')?> Información ordenada</span><span><?=icono('exito','icono-verde')?> Reportes claros</span><span><?=icono('exito','icono-verde')?> Acceso responsive</span>
        </div>
      </div>
      <div class="col-lg-7 text-center">
        <img class="img-fluid home-hero-img" src="img/portada-beneficios.png" alt="Voluntarios organizando productos y fondos de una campaña solidaria">
      </div>
    </div>
  </section>

  <section class="container pb-5" aria-labelledby="campania-activa">
    <div class="card overflow-hidden border-0 campania-destacada">
      <?php if($campaniaActiva):?>
        <div class="row g-0 align-items-stretch">
          <div class="col-lg-6"><?php if($campaniaActiva['imagen']):?><img class="campania-destacada-img" src="<?=e($campaniaActiva['imagen'])?>" alt="Imagen de <?=e($campaniaActiva['nombre'])?>"><?php else:?><div class="campania-sin-imagen"><?=icono('campania','icono-lg')?></div><?php endif;?></div>
          <div class="col-lg-6"><div class="p-4 p-lg-5 h-100 d-flex flex-column justify-content-center"><span class="badge text-bg-success align-self-start mb-3">Campaña activa más reciente</span><h2 id="campania-activa" class="fw-bold"><?=e($campaniaActiva['nombre'])?></h2><p class="text-secondary fs-5"><?=e($campaniaActiva['descripcion'])?></p><p class="mb-0"><strong>Finaliza:</strong> <?=date('d/m/Y',strtotime($campaniaActiva['fecha_fin']))?></p></div></div>
        </div>
      <?php else:?>
        <div class="p-5 text-center"><span class="home-feature-icon mx-auto mb-3"><?=icono('campania','icono-lg')?></span><h2 id="campania-activa" class="h3">No hay campañas activas en este momento</h2><p class="text-secondary fs-5 mb-0">¿Tenés una buena iniciativa o causa que quieras apoyar? ¡Creá tu campaña de recaudación!</p></div>
      <?php endif;?>
    </div>
  </section>

  <section class="container pb-5" aria-labelledby="funciones-principales">
    <div class="text-center mb-4"><h2 id="funciones-principales" class="h3 fw-bold">Todo lo necesario para gestionar un beneficio</h2><p class="text-secondary mb-0">Las tareas más importantes, reunidas en un mismo sistema.</p></div>
    <div class="row g-3">
      <div class="col-sm-6 col-xl-3"><div class="card home-feature-card h-100 p-4"><span class="home-feature-icon" aria-hidden="true"><?=icono('campania','icono-lg')?></span><h3 class="h5 mt-3">Campañas</h3><p class="text-secondary mb-0">Creación, activación y seguimiento de cada beneficio.</p></div></div>
      <div class="col-sm-6 col-xl-3"><div class="card home-feature-card h-100 p-4"><span class="home-feature-icon success" aria-hidden="true"><?=icono('producto','icono-lg')?></span><h3 class="h5 mt-3">Productos y stock</h3><p class="text-secondary mb-0">Control de productos disponibles y alertas de stock bajo.</p></div></div>
      <div class="col-sm-6 col-xl-3"><div class="card home-feature-card h-100 p-4"><span class="home-feature-icon warning" aria-hidden="true"><?=icono('pago','icono-lg')?></span><h3 class="h5 mt-3">Ventas y pagos</h3><p class="text-secondary mb-0">Registro de operaciones, cobros y montos pendientes.</p></div></div>
      <div class="col-sm-6 col-xl-3"><div class="card home-feature-card h-100 p-4"><span class="home-feature-icon" aria-hidden="true"><?=icono('reporte','icono-lg')?></span><h3 class="h5 mt-3">Reportes</h3><p class="text-secondary mb-0">Indicadores claros para acompañar cada decisión.</p></div></div>
    </div>
  </section>
</main>

<?php require __DIR__.'/../footer.php'; ?>
