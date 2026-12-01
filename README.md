# Sistema de Gestión Académica (PHP + MySQL)

## Instalación en XAMPP / Laragon
1. Copia la carpeta `academico` dentro de `htdocs` (XAMPP) o `www` (Laragon).
2. Inicia Apache y MySQL.
3. En phpMyAdmin importa `sql/bd_academico.sql`.
4. Abre http://localhost/academico/
5. Ingresa con `admin` / `password` o con `cmamani` / `password`.

Si cambias el nombre de la carpeta, edita `BASE_URL` en `config/conexion.php`.

## Estructura
- `config/`       conexión PDO y funciones de sesión
- `controllers/`  procesos (login, logout, ...)
- `views/`        pantallas (login, dashboard, ...)
- `assets/`       CSS y recursos
- `sql/`          script de la base de datos

## Documentación por paso (carpeta `docs/`)
- `paso-1-base-de-datos.md`
- `paso-2-conexion-y-login.md`
- `paso-3-crud.md` (pendiente)
- `paso-4-matriculas.md` (pendiente)
- `paso-5-notas-y-boleta.md` (pendiente)

El resumen final para entregar está en `BITACORA.md`.
