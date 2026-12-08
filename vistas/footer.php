</div>
<?php if(!usuarioActual()): ?>
<footer class="footer-sitio">
  <div class="container py-5">
    <div class="row g-5">
      <div class="col-lg-5 pe-lg-5">
        <a class="footer-marca d-inline-flex align-items-center gap-3 mb-3" href="index.php">
          <span class="footer-logo" aria-hidden="true"><?=icono('corazon','icono-lg')?></span>
          <span class="h5 fw-bold mb-0">Gestión de Beneficios</span>
        </a>
        <p class="footer-descripcion mb-4">Una herramienta sencilla para organizar campañas solidarias, productos, vendedores, ventas y rendiciones.</p>
      </div>
      <div class="col-6 col-lg-3">
        <h2 class="footer-titulo h6 fw-bold">El proyecto</h2>
        <nav class="footer-enlaces d-flex flex-column gap-2" aria-label="Información del proyecto">
          <a href="index.php?c=home&a=nosotros"><?=icono('info','icono-azul')?> Acerca del proyecto</a>
          <a href="index.php?c=home&a=comoFunciona"><?=icono('ajustar','icono-verde')?> Cómo funciona</a>
          <a href="index.php?c=home&a=preguntas"><?=icono('ayuda','icono-naranja')?> Preguntas frecuentes</a>
          <a href="index.php?c=home&a=contacto"><?=icono('contacto','icono-azul')?> Contacto</a>
        </nav>
      </div>
      <div class="col-6 col-lg-4">
        <h2 class="footer-titulo h6 fw-bold">Información</h2>
        <nav class="footer-enlaces d-flex flex-column gap-2" aria-label="Información legal">
          <a href="index.php?c=home&a=privacidad"><?=icono('seguridad','icono-verde')?> Privacidad</a>
          <a href="index.php?c=home&a=terminos"><?=icono('info','icono-violeta')?> Términos de uso</a>
          <?php if(usuarioActual()):?><a href="index.php?c=home&a=panel"><?=icono('inicio','icono-azul')?> Volver al panel</a><?php else:?><a href="index.php"><?=icono('inicio','icono-azul')?> Volver al inicio</a><?php endif;?>
        </nav>
      </div>
    </div>
    <div class="footer-inferior d-flex flex-column flex-md-row justify-content-between gap-2 mt-5 pt-4 small">
      <span>© <?=date('Y')?> Sistema de Gestión de Beneficios</span>
      <span>Proyecto académico desarrollado por Brenda Lazzaroni</span>
    </div>
  </div>
</footer>
<?php endif; ?>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body></html>
