<?php
namespace App;

use PDO;

// solo se encarga de conectar a mysql
class Database
{
    public static function conectar(array $c): PDO
    {
        $dsn = "mysql:host={$c['host']};port={$c['puerto']};dbname={$c['base']};charset=utf8mb4";

        return new PDO($dsn, $c['usuario'], $c['clave'], [
            // los errores lanzan excepcion y asi se puede hacer rollback
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // consultas preparadas reales en el servidor
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
}
