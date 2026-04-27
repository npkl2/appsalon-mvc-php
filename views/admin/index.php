
<h1 class="nombre-pagina">Panel de Administrador</h1>
<p class="descripcion-pagina">ADMIN</p>

<?php include __DIR__ . '/../templates/barra.php'; ?>


<h2>Buscar Citas </h2>

<div class="busqueda">

    <form class="formulario"">
    
        <div class="campo">
            <label for="fecha">Fecha</label>
            <input 
                type="date"
                id="fecha"
                name="fecha"
                value="<?php echo $fecha; ?>"
                />
        </div>

    </form>

</div>

<?php 
    if(count($citas) ===0)  {
        echo "<h2> No hay Citas en esta fecha</h2>";
    }
?>

<div id="citas-admin">
    <ul class="citas">
        <?php 
            $citaId = null; // Iniciamos en null
            $total = null;
            foreach($citas as $key => $cita):
                if( $citaId !== $cita->id ): 
                    $total = null;
                    // Si no es la primera iteración, cerramos el li anterior
                    if($citaId !== null) echo "</li>"; 
        ?>
            <li>
                <h3>Datos del Cliente</h3>
                <p>ID: <span> <?php echo $cita->id; ?> </span></p>
                <p>Hora: <span> <?php echo $cita->hora; ?> </span></p>
                <p>Cliente: <span> <?php echo $cita->cliente; ?> </span></p>
                <p>Email: <span> <?php echo $cita->email; ?> </span></p>
                <p>Telefono: <span> <?php echo $cita->telefono; ?> </span></p>
                
                <h3>Servicios</h3>
        <?php 
                    $citaId = $cita->id;
                endif; // Fin del if agrupador
        ?>
                <p class="servicio">
                    Servicio: <span> <?php echo $cita->servicio; ?> </span> 
                    Precio: <span> <?php echo $cita->precio; ?> </span>  
                </p>

            <?php 
                $actua = $cita->id;
                $proximo = $citas[$key+1]->id ?? 0; 
                $total += $cita->precio;
                if(esUltimo($actua, $proximo)){
                ?>    
                     <p>
                        Total a Pagar:  
                        <span>
                              $<?php echo $total;?> 
                        </span>
                    </p>
                    <form action="/api/eliminar" method="POST">
                        <input type="hidden" name="id" value="<?php echo $cita->id; ?>">
                        <input type="submit" class="boton-eliminar" value="Eliminar">

                    </form>
                <?php 
                }
                 ?>
        <?php  
            endforeach; 
            
            // Solo cerramos si hubo al menos una cita para evitar <li> vacíos
            if($citaId !== null) echo "</li>"; 
        ?>
    </ul>
</div>

<?php 
    $script = "<script src='build/js/buscador.js'></script>"
?>



