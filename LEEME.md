# Caso 06 - Revisión de limpieza de ambientes

Hola. en este proyecto está desarrollado en PHP 8 (usando POO y PDO), MySQL y Composer. Y aqui dejo los pasos exactos para instalarlo y probarlo.

## ¿Qué necesitas? (requisitos)
- PHP 8.0 o superior.
- MySQL (yo usé XAMPP).
- Composer instalado en tu computadora.

## Pasos para instalarlo

1. Librerías: Abre tu terminal (CMD o Git Bash) dentro de la carpeta del proyecto y ejecuta:
   composer install
   (Esto creará la carpeta "librerias" con el autoload necesario).

2. Base de datos: Abre phpMyAdmin e importa los archivos en este orden:
   - Primero: sql/01_esquema.sql
   - Segundo: sql/02_datos.sql
   (Si quieres reiniciar las pruebas, solo vuelve a importar estos dos archivos).

3. Configuración: Ve a la carpeta config, copia el archivo ejemplo.php y renómbralo a config.php. Ábrelo y verifica los datos de conexión (por defecto está listo para XAMPP con usuario root y sin clave).

4. Abrir el sistema: Puedes usar el servidor de PHP o XAMPP.
   - Opción A (Terminal): Ejecuta php -S localhost:8000 -t public y entra a http://localhost:8000
   - Opción B (XAMPP): Pon la carpeta en htdocs y entra a http://localhost/nombre_de_tu_carpeta/public/index.php

## Cuentas para probar
Todas las cuentas usan la clave: clave123

- irene (Rol: Supervisión). Es la encargada de revisar las tareas pendientes y decidir si quedan Conformes u Observadas.
- carlos (Rol: Auxiliar). Puede entrar a ver sus tareas asignadas y marcarlas como terminadas.
- marta (Rol: Auxiliar). Tiene otras tareas asignadas para probar que los permisos funcionan (Carlos no debería poder ver las tareas de Marta).

## ¿Dónde está la lógica principal?
- Las validaciones y la transacción (para que el cambio de estado y la revisión se guarden juntos) están en src/RevisionServicio.php, dentro del método decidir().
- El control de permisos (para que un auxiliar no vea tareas de otros) está al inicio de public/index.php.