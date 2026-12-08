<?php require __DIR__.'/../header.php'; require __DIR__.'/../navbar.php'; ?>
<main class="container pagina-estatica py-5">
  <header class="encabezado-pagina mb-5"><span class="badge text-bg-primary mb-3"><?=icono('ajustar')?> Cómo funciona</span><h1 class="display-6 fw-bold titulo-con-icono"><?=icono('campania','icono-violeta icono-lg')?> Un proceso simple de principio a fin</h1><p class="lead text-secondary">Cada módulo acompaña una etapa real de la organización de un beneficio.</p></header>
  <section class="row g-4 mb-5">
    <?php $pasos=[['Crear la campaña','El administrador define el nombre, las fechas y el objetivo del beneficio.'],['Cargar productos','Registra precios, stock inicial y el nivel mínimo de cada producto.'],['Asignar vendedores','Incorpora voluntarios y los vincula con la campaña correspondiente.'],['Registrar ventas','Cada venta descuenta el stock y queda asociada con un vendedor.'],['Controlar pagos','Los cobros se registran sobre una venta específica y muestran su saldo.'],['Realizar rendiciones','Los pagos cobrados se agrupan y son revisados por el administrador.']]; foreach($pasos as $i=>$paso): ?>
    <div class="col-md-6"><div class="card h-100 p-4"><div class="d-flex gap-3"><span class="paso-numero"><?=($i+1)?></span><div><h2 class="h5"><?=$paso[0]?></h2><p class="text-secondary mb-0"><?=$paso[1]?></p></div></div></div></div>
    <?php endforeach; ?>
  </section>
  <section class="card p-4 p-lg-5"><h2 class="h3">Dos perfiles de usuario</h2><div class="row g-4 mt-1"><div class="col-md-6"><h3 class="h5 text-primary">Administrador</h3><p class="text-secondary mb-0">Organiza campañas, productos, vendedores, entregas, rendiciones y reportes.</p></div><div class="col-md-6"><h3 class="h5 text-success">Vendedor</h3><p class="text-secondary mb-0">Consulta sus asignaciones y registra ventas, cobros y rendiciones propias.</p></div></div></section>
</main>
<?php require __DIR__.'/../footer.php'; ?>
