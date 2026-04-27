<h1 class="nombre-pagina">Nuevo Servicio</h1>
<p class="descripcion-pagina">LLena Todos los Campos para Añadir un nuevo Servicios</p>


<?php 
    include __DIR__ . '/../templates/barra.php';
    include __DIR__ . '/../templates/alertas.php';
?>


<form class="formulario" action="/servicios/crear" method="POST">
    <?php include __DIR__ . '/formulario.php';?>
    <input type="submit" class="boton" value="Guardar Servicio">
</form>