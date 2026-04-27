
<h1 class="nombre-pagina">Restablecer Cuenta</h1>
<p class="descripcion-pagina">Coloca Tu nueva contraseña a continuacion</p>

<?php 
    include __DIR__ . "/../templates/alertas.php";
?>

<?php if($error)  return;?>
<form  method="POST" class="formulario contenedor">
    <fieldset>
        <legend> Recuperar Acceso </legend>   

    <fieldset>
        <legend>Contraseña</legend>

        <div class="campo">
            <label for="password">Nueva Contraseña</label>
            <input 
                type="password"
                maxlength="18"  
                id="password" 
                name="password" 
                placeholder="Tu Nueva Contraseña"
            />
        </div>

    </fieldset>

    <input type="submit" class="boton" value="Guardar Nueva Contraseña">

</form>

<div class="acciones">
    <a href="/olvide">Iniciar Sesión</a>
</div>