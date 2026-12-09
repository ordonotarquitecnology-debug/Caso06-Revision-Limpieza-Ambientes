<h1><?= $usuario['rol'] === 'auxiliar' ? 'Mis tareas' : 'Tareas de limpieza' ?></h1>

<!-- rf1: filtros por ambiente y estado, van por get porque solo consultan -->
<form method="get" action="index.php" class="filtros">
    <label>Ambiente
        <select name="ambiente">
            <option value="0">Todos</option>
            <?php foreach ($ambientes as $a): ?>
                <option value="<?= (int) $a['id'] ?>" <?= $ambienteId === (int) $a['id'] ? 'selected' : '' ?>>
                    <?= e($a['codigo'] . ' - ' . $a['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Estado
        <select name="estado">
            <option value="">Todos</option>
            <?php foreach (ESTADOS as $valor => $texto): ?>
                <option value="<?= e($valor) ?>" <?= $estado === $valor ? 'selected' : '' ?>><?= e($texto) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <button type="submit">Filtrar</button>
    <a href="index.php">Limpiar</a>
</form>

<?php if (!$lista): ?>
    <p>No hay tareas con ese filtro.</p>
<?php else: ?>
    <div class="tabla">
    <table>
        <thead>
            <tr><th>Tarea</th><th>Ambiente</th><th>Descripción</th><th>Auxiliar</th><th>Estado</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($lista as $t): ?>
            <tr>
                <td><?= e($t['codigo']) ?></td>
                <td><?= e($t['ambiente_codigo'] . ' - ' . $t['ambiente_nombre']) ?></td>
                <td><?= e($t['descripcion']) ?></td>
                <td><?= e($t['auxiliar']) ?></td>
                <td><span class="estado <?= e($t['estado']) ?>"><?= e(ESTADOS[$t['estado']]) ?></span></td>
                <td><a href="index.php?accion=detalle&amp;id=<?= (int) $t['id'] ?>">Abrir</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>
