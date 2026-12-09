<?php
// unico punto de entrada: recibe la peticion y llama a quien corresponde

use App\Autenticacion;
use App\Database;
use App\ReglaException;
use App\RevisionServicio;
use App\TareaRepositorio;

$raiz = dirname(__DIR__);

if (!is_file($raiz . '/librerias/autoload.php')) {
    exit('Falta ejecutar "composer install" en la carpeta del proyecto.');
}
require $raiz . '/librerias/autoload.php';

date_default_timezone_set('America/Lima');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

// escapa texto antes de pintarlo, evita xss
function e(mixed $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// nombres que ve el usuario para cada estado
const ESTADOS = [
    'asignada'  => 'Asignada',
    'pendiente' => 'Pendiente de revisión',
    'conforme'  => 'Conforme',
    'observada' => 'Observada',
];

// lee un campo como texto, si llega un arreglo lo ignora
function campo(array $origen, string $nombre): string
{
    $valor = $origen[$nombre] ?? '';
    return is_string($valor) ? $valor : '';
}

// arma la pagina con cabecera, vista y pie
function vista(string $nombre, array $datos = []): void
{
    extract($datos);
    $carpeta = dirname(__DIR__) . '/vistas';
    require $carpeta . '/cabecera.php';
    require $carpeta . "/$nombre.php";
    require $carpeta . '/pie.php';
}

function redirigir(string $destino): never
{
    header('Location: ' . $destino);
    exit;
}

try {
    // usa config.php y si no existe toma el ejemplo
    $archivo = $raiz . '/config/config.php';
    $config = require is_file($archivo) ? $archivo : $raiz . '/config/ejemplo.php';

    $db = Database::conectar($config);
    $autenticacion = new Autenticacion($db);
    $tareas = new TareaRepositorio($db);
    $servicio = new RevisionServicio($db);

    $accion = campo($_GET, 'accion') ?: 'listado';
    $esPost = $_SERVER['REQUEST_METHOD'] === 'POST';
    $usuario = $autenticacion->usuario();

    // mensaje que se muestra una sola vez despues de redirigir
    $mensaje = $_SESSION['mensaje'] ?? null;
    unset($_SESSION['mensaje']);

    if ($accion === 'login') {
        $error = null;
        if ($esPost) {
            Autenticacion::validarToken(campo($_POST, 'token'));
            if ($autenticacion->ingresar(trim(campo($_POST, 'usuario')), campo($_POST, 'clave'))) {
                redirigir('index.php');
            }
            $error = 'Usuario o clave incorrectos.';
        }
        vista('login', ['usuario' => null, 'error' => $error, 'mensaje' => $mensaje]);
        exit;
    }

    // de aqui en adelante se necesita sesion
    if ($usuario === null) {
        redirigir('index.php?accion=login');
    }

    // las acciones que cambian datos solo aceptan post con token
    if (in_array($accion, ['salir', 'terminar', 'decidir'], true)) {
        if (!$esPost) {
            redirigir('index.php');
        }
        Autenticacion::validarToken(campo($_POST, 'token'));
    }

    if ($accion === 'salir') {
        $autenticacion->salir();
        redirigir('index.php?accion=login');
    }

    if ($accion === 'listado') {
        $ambienteId = (int) campo($_GET, 'ambiente');
        $estado = campo($_GET, 'estado');
        if (!array_key_exists($estado, ESTADOS)) {
            $estado = '';
        }
        vista('listado', [
            'usuario'    => $usuario,
            'mensaje'    => $mensaje,
            'error'      => null,
            'ambientes'  => $tareas->ambientes(),
            'lista'      => $tareas->listar($usuario, $ambienteId, $estado),
            'ambienteId' => $ambienteId,
            'estado'     => $estado,
        ]);
        exit;
    }

    if (!in_array($accion, ['detalle', 'terminar', 'decidir'], true)) {
        http_response_code(404);
        vista('error', ['usuario' => $usuario, 'error' => 'La página no existe.']);
        exit;
    }

    $id = (int) campo($esPost ? $_POST : $_GET, 'id');
    $tarea = $tareas->buscar($id);

    // un auxiliar no puede abrir ni tocar tareas de otro
    $ajena = $tarea && $usuario['rol'] === 'auxiliar'
        && (int) $tarea['auxiliar_id'] !== (int) $usuario['id'];

    if (!$tarea || $ajena) {
        http_response_code($ajena ? 403 : 404);
        vista('error', [
            'usuario' => $usuario,
            'error'   => $ajena ? 'No tienes permiso sobre esta tarea.' : 'La tarea no existe.',
        ]);
        exit;
    }

    $error = null;
    $resultado = '';
    $motivo = '';

    if ($accion !== 'detalle') {
        try {
            if ($accion === 'terminar') {
                $servicio->marcarPendiente($usuario, $id);
                $_SESSION['mensaje'] = 'Tarea enviada a revisión.';
            } else {
                $resultado = campo($_POST, 'resultado');
                $motivo = campo($_POST, 'motivo');
                $servicio->decidir($usuario, $id, $resultado, $motivo);
                $_SESSION['mensaje'] = 'Decisión registrada.';
            }
            // redirigir evita guardar dos veces al recargar
            redirigir('index.php?accion=detalle&id=' . $id);
        } catch (ReglaException $ex) {
            // rechazo: se muestra el motivo y se conserva lo escrito
            http_response_code(422);
            $error = $ex->getMessage();
            $tarea = $tareas->buscar($id);
        }
    }

    vista('detalle', [
        'usuario'    => $usuario,
        'mensaje'    => $mensaje,
        'error'      => $error,
        'tarea'      => $tarea,
        'revisiones' => $tareas->revisiones($id),
        'resultado'  => $resultado,
        'motivo'     => $motivo,
    ]);
} catch (ReglaException $ex) {
    http_response_code(400);
    vista('error', ['usuario' => null, 'error' => $ex->getMessage()]);
} catch (Throwable $ex) {
    // el detalle tecnico va al log, no a la pantalla
    error_log($ex->getMessage());
    http_response_code(500);
    exit('Ocurrió un error. Revisa que MySQL esté encendido y los datos de config.');
}
