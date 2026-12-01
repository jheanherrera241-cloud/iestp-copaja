# Bitácora de Ingeniería de Prompts
**Proyecto:** Sistema de Gestión Académica — IESTP "Ramón Copaja" · Tarata  
**Entorno:** PHP + PDO + MySQL/MariaDB (XAMPP) + Bootstrap 5

## Prompts clave

### Prompt 1 - Base de datos
"Diseña una base de datos MySQL normalizada para un sistema académico con usuarios, estudiantes, docentes, cursos, matrículas y notas, con PK, FK y datos de prueba."
**Ajustes manuales:** Se ejecutó el script `bd_academico` en phpMyAdmin, agregando el campo `permisos_json` en `usuarios` para permisos granulares por administrador, la tabla `auditoria` con índices para registrar movimientos y los usuarios/datos de prueba correspondientes (`admin`, `secretaria`, `cmamani`, `rcondori` y periodo `2026-II`).

### Prompt 2 - Conexión y login
"Crea la conexión PDO y un login con sesiones en PHP, con roles Administrador y Docente, protección de rutas y cierre de sesión seguro, usando consultas preparadas y password_verify()."
**Ajustes manuales:** Se centralizó el control de sesión y permisos en `config/sesion.php` (`cargar_permisos_sesion`, `tiene_permiso`, `requerir_permiso`), se integró la carga de permisos y el registro `LOGIN` en `controllers/login_proceso.php` tras `session_regenerate_id(true)` y se añadió el registro `LOGOUT` al cerrar sesión.

### Prompt 3 - CRUDs y Panel Principal
"Construye los módulos de gestión (estudiantes, docentes, cursos, carreras y administradores) y un panel principal en PHP/Bootstrap que muestre solo las opciones habilitadas según el rol y los permisos de cada usuario."
**Ajustes manuales:** Se condicionaron las tarjetas y botones de acceso en `views/dashboard.php` mediante `tiene_permiso(...)` y se aplicó `requerir_permiso(...)` en las vistas y controladores para impedir el ingreso por URL directa sin permiso.

### Prompt 4 - Matrículas
"Implementa el módulo de matrículas en PHP y MySQL para asignar estudiantes a cursos por periodo académico, evitando duplicados y registrando la operación en el sistema."
**Ajustes manuales:** Se mantuvo la restricción `UNIQUE (id_estudiante, id_curso, id_periodo)` en la base de datos y se preparó el registro de acciones mediante `auditar_accion(...)` para dejar trazabilidad de las matrículas creadas o modificadas.

### Prompt 5 - Notas, Boleta y Auditoría
"Implementa el registro de notas con cálculo automático de promedio y condición, vista de boleta imprimible y un módulo de auditoría con filtros y exportación a PDF en grupo o por persona."
**Ajustes manuales:** Se actualizó `views/auditoria.php` con filtros por persona/usuario, módulo ("dónde ingresó"), acción ("qué hizo") y texto buscado, además de resumen de filtros y botones para exportar/imprimir PDF en grupo o por persona.

## Registro de depuración (mínimo 2 errores)

### Error 1: Permisos no aplicados al mostrar u ocultar módulos y proteger vistas
**Síntoma:** Un usuario con rol `Administrador` pero con permisos restringidos (como `secretaria` sin `ver_auditoria` o `gestionar_admins`) podía ver u acceder a opciones que no le correspondían si no se validaba el permiso en sesión y en la vista.
**Solución:** Se cargaron los permisos desde `permisos_json` en `$_SESSION['permisos']` al iniciar sesión (`cargar_permisos_sesion`) y se aplicaron verificaciones con `tiene_permiso(...)` en `views/dashboard.php` y `requerir_permiso(...)` en las rutas restringidas.

### Error 2: Filtros y reportes PDF en `views/auditoria.php`
**Síntoma:** Al filtrar el historial de auditoría y generar reportes PDF tanto para todo el grupo como para una persona en específico, se necesitaba diferenciar el alcance del reporte y mostrar claramente qué se filtró, dónde ingresó el usuario y qué hizo.
**Solución:** Se añadieron los parámetros de filtro (`usuario`, `modulo`, `accion`, `buscar`), el selector combinado de usuarios, el bloque de resumen de filtros activos y los botones **PDF en Grupo** y **PDF por Persona** con estilos `@media print`.