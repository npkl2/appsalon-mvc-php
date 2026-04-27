
<h1 class="nombre-pagina">Crear Cuenta</h1>
<p class="descripcion-pagina">Llena el Sigiente Formulario Para Crear una Cuenta</p>

<?php 
    include __DIR__ . "/../templates/alertas.php";
?>


<form action="/crear-cuenta" method="POST" class="formulario contenedor">
    <fieldset>
        <legend> Datos Personales</legend>
        
        <div class="campo">
            
            <label for="nombre">Nombres</label>
            <input 
                type="text"
                maxlength="60" 
                id="nombre" 
                name="nombre" 
                placeholder="Tu Nombre"
                value="<?php echo $usuario->nombre; ?>"
            />
        </div>
    
        <div class="campo">
            <label for="apellido">Apellidos</label>
            <input 
                type="text"
                maxlength="60"  
                id="apellido" 
                name="apellido" 
                placeholder="Tu Apellido"
                value="<?php echo $usuario->apellido; ?>"
            />
        </div>

    </fieldset>
   
    <fieldset>
        <legend> Datos de Contacto</legend>

        <div class="campo">
            <label for="telefono">Teléfono</label>
            <input 
                type="tel"
                maxlength="11"  
                id="telefono" 
                name="telefono" 
                placeholder="Tu Teléfono"
                value="<?php echo $usuario->telefono; ?>"
            />
        </div>

        <div class="campo">
            <label for="email">Email</label>
            <input 
                type="email"
                maxlength="30"  
                id="email" 
                name="email" 
                placeholder="Tu Email"
                value="<?php echo $usuario->email; ?>"
            />
        </div>

    </fieldset>

    <fieldset>
        <legend>Contraseña</legend>

        <div class="campo">
            <label for="password">Contraseña</label>
            <input 
                type="password"
                maxlength="18"  
                id="password" 
                name="password" 
                placeholder="Tu Contraseña"
            />
        </div>

    </fieldset>

    <input type="submit" class="boton" value="Crear Cuenta">

</form>

    <div class="acciones">
        <a href="/">Ya tienes una cuenta? Inicia Seccion</a>
        <a href="/olvide">¿Olvidaste tu Password?</a>
    </div>