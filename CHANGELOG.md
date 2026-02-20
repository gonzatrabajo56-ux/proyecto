# CHANGELOG - Sistema de Asistencia

Todas las modificaciones importantes del proyecto serán documentadas en este archivo.

El formato está basado en [Keep a Changelog](https://keepachangelog.com/es/1.0.0/),
y este proyecto sigue [Semantic Versioning](https://semver.org/).

---

## [1.0.1] - 2026-02-20

### 🔧 Corregido
- **[CRÍTICO]** Se agregó `require_once 'controllers/AuthController.php'` en `index.php` antes de su uso. Esto corrige el error fatal "Class 'AuthController' not found" que impedía el acceso al sistema.
- **[CRÍTICO]** Se agregaron los métodos `obtenerPorFechaPersonal()` y `actualizarHoras()` al modelo `Asistencia.php` que eran requeridos por `HuellaController.php` para la funcionalidad biométrica.
- **[CRÍTICO]** Se corrigió la consulta SQL en `Huella.php` para incluir el campo `template` que faltaba en el método `verificar()`.
- **[MEDIO]** Se agregó constraint UNIQUE `(id_personal, fecha)` en la tabla `asistencia` para evitar registros duplicados de asistencia.

### ➕ Agregado
- Script de migración `migration_fix_asistencia.sql` para usuarios con bases de datos ya instaladas.
- Documentación completa de errores corregidos en `ERRORES_CORREGIDOS.md`.
- Este archivo `CHANGELOG.md` para mantener el historial de cambios.

### 📚 Documentación
- Se actualizó el esquema de base de datos en `sistema_asistencia.sql` con el constraint UNIQUE.
- Se documentaron todos los errores encontrados y sus soluciones.

---

## [1.0.0] - 2026-02-19

### ✨ Inicial
- Lanzamiento inicial del Sistema Integral de Gestión de Asistencia Laboral.
- Arquitectura MVC completa con PHP 8.2+.
- Módulos implementados:
  - Autenticación y control de acceso por roles
  - Gestión de personal (CRUD completo)
  - Registro de asistencia manual
  - Sistema de justificaciones
  - Dashboard con KPIs y reportes
  - Módulo de huellas digitales (Fase 2 - preparatorio)
- Base de datos MySQL/MariaDB con tablas: usuarios, personal, roles, asistencia, justificaciones, huellas.
- Interfaz responsive con Bootstrap 5.
- Protección CSRF en todos los formularios.
- Exportación de reportes a CSV y XLSX.

---

## Tipos de cambios

- `✨ Agregado` - para nuevas funcionalidades.
- `🔧 Corregido` - para correcciones de bugs.
- `🔄 Cambiado` - para cambios en funcionalidad existente.
- `🗑️ Eliminado` - para funcionalidad eliminada.
- `🔒 Seguridad` - en caso de vulnerabilidades.
- `📚 Documentación` - para cambios en documentación.
- `⚡ Rendimiento` - para mejoras de rendimiento.

---

## Versionado

El proyecto sigue Semantic Versioning:
- **MAJOR** (X.0.0): Cambios incompatibles con versiones anteriores
- **MINOR** (0.X.0): Nueva funcionalidad compatible con versiones anteriores
- **PATCH** (0.0.X): Correcciones de bugs compatibles con versiones anteriores

**Versión actual:** 1.0.1
