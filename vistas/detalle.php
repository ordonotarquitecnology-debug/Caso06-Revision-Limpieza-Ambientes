<p><a href="index.php">&larr; Volver al listado</a></p>

<section class="caja">
    <h1><?= e($tarea['codigo']) ?></h1>
    <p><?= e($tarea['descripcion']) ?></p>
    <p>Ambiente: <?= e($tarea['ambiente_codigo'] . ' - ' . $tarea['ambiente_nombre']) ?></p>
    <p>Auxiliar: <?= e($tarea['auxiliar']) ?></p>
    <p>Estado: <span class="estado <?= e($tarea['estado']) ?>"><?= e(ESTADOS[$tarea['estado']]) ?></span></p>
</section>

<?php if ($usuario['rol'] === 'auxiliar' && $tarea['estado'] === 'asignada'): ?>
    <!-- rf2: solo aparece si la tarea sigue asignada -->
    <form method="post" action="index.php?accion=terminar" class="caja">
        <input type="hidden" name="token" value="<?= e(App\Autenticacion::token()) ?>">
        <input type="hidden" name="id" value="<?= (int) $tarea['id'] ?>">
        <button type="submit">Marcar como terminada</button>
    </form>
<?php endif; ?>

<?php if ($usuario['rol'] === 'supervision' && $tarea['estado'] === 'pendiente'): ?>
    <!-- rf3: el motivo no lleva required para que lo valide php -->
    <form method="post" action="index.php?accion=decidir" class="caja">
        <h2>Registrar decisión</h2>
        <input type="hidden" name="token" value="<?= e(App\Autenticacion::token()) ?>">
        <input type="hidden" name="id" value="<?= (int) $tarea['id'] ?>">
        <label for="resultado">Resultado</label>
        <select id="resultado" name="resultado">
            <option value="">Elige una opción</option>
            <option value="conforme" <?= $resultado === 'conforme' ? 'selected' : '' ?>>Conforme</option>
            <option value="observada" <?= $resultado === 'observada' ? 'selected' : '' ?>>Observada</option>
        </select>
        <label for="motivo">Motivo (obligatorio si es Observada)</label>
        <textarea id="motivo" name="motivo" rows="3" maxlength="255"><?= e($motivo) ?></textarea>
        <button type="submit">Guardar decisión</button>
    </form>
<?php endif; ?>

<!-- rf4: historial con cuenta y fecha -->
<h2>Historial de revisiones (<?= count($revisiones) ?>)</h2>
<?php if (!$revisiones): ?>
    <p>Esta tarea todavía no tiene revisiones.</p>
<?php else: ?>
    <div class="tabla">
    <table>
        <thead><tr><th>Fecha</th><th>Supervisión</th><th>Resultado</th><th>Motivo</th></tr></thead>
        <tbody>
        <?php foreach ($revisiones as $r): ?>
            <tr>
                <td><?= e(date('d/m/Y H:i', strtotime($r['creada_en']))) ?></td>
                <td><?= e($r['supervisor']) ?></td>
                <td><?= e(ESTADOS[$r['resultado']]) ?></td>
                <td><?= e($r['motivo'] ?? '—') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>
