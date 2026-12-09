<?php
namespace App;

use PDO;
use Throwable;

// aqui estan las reglas que cambian datos (rf2 y rf3)
class RevisionServicio
{
    public function __construct(private PDO $db)
    {
    }

    // rf2: el auxiliar avisa que termino su tarea
    public function marcarPendiente(array $usuario, int $tareaId): void
    {
        if ($usuario['rol'] !== 'auxiliar') {
            throw new ReglaException('Solo un auxiliar puede marcar la tarea como terminada.');
        }

        // el where exige que sea suya y que siga asignada, todo en una sola operacion
        $st = $this->db->prepare(
            "UPDATE tareas SET estado = 'pendiente'
             WHERE id = ? AND auxiliar_id = ? AND estado = 'asignada'"
        );
        $st->execute([$tareaId, $usuario['id']]);

        if ($st->rowCount() !== 1) {
            throw new ReglaException('La tarea no es tuya o ya no está asignada.');
        }
    }

    // rf3: supervision decide conforme u observada
    public function decidir(array $usuario, int $tareaId, string $resultado, string $motivo): void
    {
        // permiso validado en php, ocultar el boton no basta
        if ($usuario['rol'] !== 'supervision') {
            throw new ReglaException('Solo Supervisión puede registrar decisiones.');
        }
        if (!in_array($resultado, ['conforme', 'observada'], true)) {
            throw new ReglaException('Elige Conforme u Observada.');
        }

        // trim para que puros espacios no cuenten como motivo
        $motivo = trim($motivo);
        if ($resultado === 'observada' && $motivo === '') {
            throw new ReglaException('Escribe el motivo de la observación.');
        }
        if (mb_strlen($motivo) > 255) {
            throw new ReglaException('El motivo no puede pasar de 255 caracteres.');
        }

        // transaccion: estado y revision se guardan juntos o ninguno
        $this->db->beginTransaction();
        try {
            // for update bloquea la fila para que no se decida dos veces
            $st = $this->db->prepare('SELECT estado FROM tareas WHERE id = ? FOR UPDATE');
            $st->execute([$tareaId]);
            $estado = $st->fetchColumn();

            if ($estado !== 'pendiente') {
                throw new ReglaException('Solo se puede decidir sobre tareas Pendientes de revisión.');
            }

            $st = $this->db->prepare('UPDATE tareas SET estado = ? WHERE id = ?');
            $st->execute([$resultado, $tareaId]);

            $st = $this->db->prepare(
                'INSERT INTO revisiones (tarea_id, supervisor_id, resultado, motivo)
                 VALUES (?, ?, ?, ?)'
            );
            $st->execute([$tareaId, $usuario['id'], $resultado, $motivo === '' ? null : $motivo]);

            $this->db->commit();
        } catch (Throwable $e) {
            // si algo falla se deshace todo
            $this->db->rollBack();
            throw $e;
        }
    }
}
