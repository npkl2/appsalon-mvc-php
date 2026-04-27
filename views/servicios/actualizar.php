<h1 class="nombre-pagina">Actualizar Servicios</h1>
<p class="descripcion-pagina">LLena Todos los Campos para Actualizar un nuevo Servicios</p>



<?php 
    include __DIR__ . '/../templates/barra.php';
    include __DIR__ . '/../templates/alertas.php';
?>


<form class="formulario"  method="POST">
    <?php include __DIR__ . '/formulario.php';?>
    <input type="hidden" name="id" value="<?php echo $servicio->id?>">
    <input type="submit" class="boton" value="Actualizar Servicio">
</form>