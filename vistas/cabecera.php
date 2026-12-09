<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Revisión de limpieza</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <strong>Revisión de limpieza de ambientes</strong>
    <?php if (!empty($usuario)): ?>
        <!-- muestra con que cuenta se esta trabajando -->
        <form method="post" action="index.php?accion=salir">
            <span><?= e($usuario['nombre']) ?> (<?= $usuario['rol'] === 'supervision' ? 'Supervisión' : 'Auxiliar' ?>)</span>
            <input type="hidden" name="token" value="<?= e(App\Autenticacion::token()) ?>">
            <button type="submit">Salir</button>
        </form>
    <?php endif; ?>
</header>
<main>
<?php if (!empty($mensaje)): ?>
    <p class="aviso ok"><?= e($mensaje) ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p class="aviso mal" role="alert"><?= e($error) ?></p>
<?php endif; ?>
