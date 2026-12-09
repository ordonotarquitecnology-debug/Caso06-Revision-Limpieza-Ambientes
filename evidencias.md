# Evidencias - Caso 06

Alumno: Francis Antony Ordoño Tarqui

Antes de empezar, reinstalar los dos archivos SQL para dejar la base de datos limpia.

## P1. Prueba válida (Supervisión)
- **RF:** RF3, RF4
- **Cuenta:** irene
- **Pasos:** Abrir T-170, elegir Observada, escribir «Quedó polvo en las mesas» y guardar.
- **Resultado esperado:** T-170 queda Observada y aparece 1 revisión con el motivo, Irene y la fecha.
- **Resultado real:** El sistema mostró el mensaje verde «Decisión registrada». La tarea cambió a Observada y el historial se actualizó con mi nombre y el motivo exacto.
- **Estado posterior:** T-170 quedó en estado Observada con 1 revisión.
- **Commit:** Implementación de la decisión de supervisión.
- **Dónde se valida:** En `RevisionServicio::decidir()`. Usa una transacción (`beginTransaction`) y bloquea la fila con `FOR UPDATE` para que el cambio de estado y el registro del historial se guarden juntos.
- **Captura:** [Prueba1_Exito.png]

## P2. Prueba de rechazo (Falta de motivo)
- **RF:** RF3, RF4
- **Cuenta:** irene
- **Pasos:** Abrir T-171, elegir Observada, dejar el motivo vacío y guardar.
- **Resultado esperado:** El sistema debe pedir el motivo. T-171 debe seguir Pendiente y con 0 revisiones.
- **Resultado real:** Salió el cartel rojo «Escribe el motivo de la observación». La página no recargó el estado y la tarea se mantuvo intacta.
- **Estado posterior:** T-171 siguió en estado Pendiente de revisión con 0 revisiones.
- **Commit:** Validación de regla de negocio.
- **Dónde se valida:** En `RevisionServicio::decidir()`. Hay un `if` que valida si el resultado es 'observada' y el motivo está vacío (`trim($motivo) === ''`), lanzando una excepción antes de tocar la base de datos.
- **Captura:** [Prueba2_Rechazo.png]

## P3. Auxiliar termina su tarea
- **RF:** RF2
- **Cuenta:** carlos
- **Pasos:** Abrir T-172 y pulsar «Marcar como terminada».
- **Resultado esperado:** T-172 debe pasar a Pendiente de revisión.
- **Resultado real:** El sistema mostró el mensaje verde de éxito y el estado cambió inmediatamente.
- **Estado posterior:** T-172 quedó en estado Pendiente de revisión.
- **Commit:** Implementación de la actualización de tareas por auxiliar.
- **Dónde se valida:** En `RevisionServicio::marcarPendiente()`. El `UPDATE` de SQL incluye la condición `WHERE id = ? AND auxiliar_id = ? AND estado = 'asignada'` para asegurar que solo el dueño pueda marcarla.
- **Captura:** [Prueba3_Auxiliar.png]

## P4. Listado filtrado
- **RF:** RF1
- **Cuenta:** irene
- **Pasos:** En el listado principal, filtrar por ambiente A-02 y luego por estado Asignada.
- **Resultado esperado:** La tabla solo debe mostrar la tarea T-173.
- **Resultado real:** La tabla se actualizó y solo mostró la tarea T-173 (Vaciado de tachos), ocultando el resto.
- **Estado posterior:** No cambia ningún registro (es solo una consulta).
- **Commit:** Implementación de filtros de búsqueda.
- **Dónde se valida:** En `TareaRepositorio::listar()`. Se construye la consulta SQL de forma dinámica concatenando los `WHERE` necesarios y pasando los valores como parámetros para evitar inyecciones.
- **Captura:** [Prueba4_Filtro.png]

## P5. Rechazo por permiso (IDOR)
- **RF:** RF2
- **Cuenta:** carlos
- **Pasos:** Estando logueado como Carlos, escribir manualmente en la URL `index.php?accion=detalle&id=4` (esta es la tarea T-173, que pertenece a Marta).
- **Resultado esperado:** El sistema debe denegar el acceso mostrando un mensaje de error.
- **Resultado real:** Saltó el cartel rojo «No tienes permiso sobre esta tarea».
- **Estado posterior:** T-173 siguió en estado Asignada (Carlos no pudo hacer nada).
- **Commit:** Validación de permisos de acceso.
- **Dónde se valida:** En `public/index.php`. Antes de mostrar el detalle, se evalúa la variable `$ajena` comparando el rol del usuario y el `auxiliar_id` de la tarea, lanzando un error 403 si no coinciden.
- **Captura:** [Prueba5_Permisos.png]

## Uso de IA
- Herramienta usada: DeepSeek.
- Sugerencia comprobada: Me sugirió estructurar el proyecto separando las consultas a la base de datos (Repositorio) de las reglas de negocio (Servicio). Además, me recomendó usar transacciones en PHP para evitar que dos supervisores intenten calificar la misma tarea exactamente al mismo tiempo.
- Cómo la comprobé: Abrí dos pestañas del navegador con la cuenta de Irene e intenté guardar una decisión sobre la T-170 en ambas simultáneamente. Gracias a la transacción con `FOR UPDATE` que implementé, el sistema bloqueó la segunda petición y me mostró un error controlado, evitando que se duplicara la revisión en la base de datos.
- Ajuste que hice: Implementé las clases `TareaRepositorio` (para las consultas) y `RevisionServicio` (para la lógica). Además, ajusté el método `decidir()` para asegurarme de que la validación del motivo y el cambio de estado se guarden juntos (commit/rollback) sin dejar datos a medias.