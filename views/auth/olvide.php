
<h1 class="nombre-pagina">Recuperar Clave</h1>
<p class="descripcion-pagina">Restablece tu Password Escribiendo tu Email</p>

<?php 
    include __DIR__ . '/../templates/alertas.php' 
?>

<form action="/olvide" method="POST" class="formulario">

    <fieldset>

        <legend> Email del usuario a retablecer</legend>
        
        <div class="campo">
            
            <label for="email">Email</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                placeholder="Tu Email"
            />

        </div>

    </fieldset>

    <input type="submit" class="boton" value="Restablecer Cuenta">

</form>


    <div class="acciones">

        <a href="/">Iniciar Sesion</a>
        <a href="/crear-cuenta">¿Aun no Tienes una Cuenta? Crea Una </a>

    </div>