<?php
namespace App;

use PDO;

// maneja la sesion y el token de los formularios
class Autenticacion
{
    public function __construct(private PDO $db)
    {
    }

    public function ingresar(string $usuario, string $clave): bool
    {
        $st = $this->db->prepare('SELECT id, clave_hash FROM usuarios WHERE usuario = ?');
        $st->execute([$usuario]);
        $fila = $st->fetch();

        // compara contra el hash, nunca contra texto plano
        if (!$fila || !password_verify($clave, $fila['clave_hash'])) {
            return false;
        }

        // id nuevo para evitar fijacion de sesion
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (int) $fila['id'];
        return true;
    }

    // se lee de la base en cada peticion para que el rol sea el real
    public function usuario(): ?array
    {
        if (empty($_SESSION['usuario_id'])) {
            return null;
        }
        $st = $this->db->prepare('SELECT id, nombre, rol FROM usuarios WHERE id = ?');
        $st->execute([$_SESSION['usuario_id']]);
        return $st->fetch() ?: null;
    }

    public function salir(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    // token para que otra pagina no envie formularios a tu nombre
    public static function token(): string
    {
        if (empty($_SESSION['token'])) {
            $_SESSION['token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['token'];
    }

    public static function validarToken(string $enviado): void
    {
        if (!hash_equals(self::token(), $enviado)) {
            throw new ReglaException('El formulario venció. Vuelve a intentarlo.');
        }
    }
}
