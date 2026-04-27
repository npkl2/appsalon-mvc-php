    <h1 class="nombre-pagina" >login</h1>
    <p class="descripcion-pagina">Inicie Seccion con sus Datos</p>

    <?php include __DIR__ . '/../templates/alertas.php' ?>
    <div class="contenedor-formulario">

  
        <form class="formulario"  method="POST" action="/">
        <fieldset>
            <legend>Iniciar Seccion</legend>
            <div class="campo">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Ingresa tu Email" value="<?php echo s($auth->email); ?>">
            </div>
            <div class="campo">
                <label for="password">Password</label>
                <input type="password" 
                       name="password" 
                       maxlength="18"  
                       id="password" 
                       placeholder="Ingresa tu password">        
            </div>
        </fieldset>   
        
            <input type="submit" class="boton" value="Iniciar Seccion">
        

        </form>

        <div class="acciones">
            <a href="/crear-cuenta">¿Aun no tienes una cuenta? Crea una </a>
            <a href="/olvide">¿Olvidaste tu Password?</a>
        </div>

    </div>