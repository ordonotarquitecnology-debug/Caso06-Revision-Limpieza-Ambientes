<?php
namespace App;

use PDO;

// consultas de lectura de tareas, ambientes e historial
class TareaRepositorio
{
    private const BASE = 'SELECT t.id, t.codigo, t.descripcion, t.estado, t.auxiliar_id,
            a.codigo AS ambiente_codigo, a.nombre AS ambiente_nombre,
            u.nombre AS auxiliar
        FROM tareas t
        JOIN ambientes a ON a.id = t.ambiente_id
        JOIN usuarios u ON u.id = t.auxiliar_id';

    public function __construct(private PDO $db)
    {
    }

    // rf1: lista con filtros opcionales de ambiente y estado
    public function listar(array $usuario, int $ambienteId, string $estado): array
    {
        $donde = [];
        $datos = [];

        // el auxiliar solo ve lo que tiene asignado
        if ($usuario['rol'] === 'auxiliar') {
            $donde[] = 't.auxiliar_id = ?';
            $datos[] = $usuario['id'];
        }
        if ($ambienteId > 0) {
            $donde[] = 't.ambiente_id = ?';
            $datos[] = $ambienteId;
        }
        if ($estado !== '') {
            $donde[] = 't.estado = ?';
            $datos[] = $estado;
        }

        // solo se concatenan textos fijos, los valores van como parametros
        $sql = self::BASE;
        if ($donde) {
            $sql .= ' WHERE ' . implode(' AND ', $donde);
        }
        $sql .= ' ORDER BY a.codigo, t.estado, t.codigo';

        $st = $this->db->prepare($sql);
        $st->execute($datos);
        return $st->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $st = $this->db->prepare(self::BASE . ' WHERE t.id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function ambientes(): array
    {
        return $this->db->query('SELECT id, codigo, nombre FROM ambientes ORDER BY codigo')->fetchAll();
    }

    // rf4: decisiones con la cuenta y la fecha
    public function revisiones(int $tareaId): array
    {
        $st = $this->db->prepare(
            'SELECT r.resultado, r.motivo, r.creada_en, u.nombre AS supervisor
             FROM revisiones r
             JOIN usuarios u ON u.id = r.supervisor_id
             WHERE r.tarea_id = ?
             ORDER BY r.creada_en DESC, r.id DESC'
        );
        $st->execute([$tareaId]);
        return $st->fetchAll();
    }
}
