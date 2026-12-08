<?php require __DIR__.'/../header.php'; require __DIR__.'/../navbar.php'; ?>
<main class="container pagina-estatica py-5">
  <header class="encabezado-pagina mb-5"><span class="badge text-bg-primary mb-3"><?=icono('contacto')?> Contacto</span><h1 class="display-6 fw-bold titulo-con-icono"><?=icono('contacto','icono-azul icono-lg')?> ¿Necesitás comenzar?</h1><p class="lead text-secondary">Elegí el acceso correspondiente según la tarea que quieras realizar.</p></header>
  <section class="row g-4 mb-5">
    <div class="col-md-6"><div class="card h-100 p-4"><span class="icono-caja mb-3"><?=icono('entrar')?></span><h2 class="h4">Ya tengo una cuenta</h2><p class="text-secondary">Ingresá con tu correo y contraseña para acceder al panel.</p><div class="mt-auto"><a class="btn btn-primary" href="index.php?c=usuario&a=login"><?=icono('entrar')?>Ingresar</a></div></div></div>
    <div class="col-md-6"><div class="card h-100 p-4"><span class="icono-caja verde mb-3"><?=icono('perfil')?></span><h2 class="h4">Quiero ser vendedor</h2><p class="text-secondary">Creá una cuenta y esperá la asignación a una campaña por parte del administrador.</p><div class="mt-auto"><a class="btn btn-outline-primary" href="index.php?c=usuario&a=registro"><?=icono('perfil')?>Registrarme</a></div></div></div>
  </section>
  <section class="border rounded-3 p-4"><h2 class="h4">Sobre esta aplicación</h2><p class="text-secondary mb-0">Este sistema fue desarrollado como proyecto académico para demostrar el análisis, diseño e implementación de una solución web de gestión. Las consultas sobre su instalación y mantenimiento deben dirigirse al responsable de la organización.</p></section>
</main>
<?php require __DIR__.'/../footer.php'; ?>
