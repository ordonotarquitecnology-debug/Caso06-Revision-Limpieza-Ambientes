<!-- formulario de ingreso -->
<section class="caja angosta">
    <h1>Ingresar</h1>
    <form method="post" action="index.php?accion=login">
        <input type="hidden" name="token" value="<?= e(App\Autenticacion::token()) ?>">
        <label for="usuario">Usuario</label>
        <input type="text" id="usuario" name="usuario" required autofocus>
        <label for="clave">Clave</label>
        <input type="password" id="clave" name="clave" required>
        <button type="submit">Entrar</button>
    </form>
</section>
