# PROYECTO SOCIO-TECNOLÓGICO: SISTEMA INTEGRAL DE GESTIÓN DE ASISTENCIA LABORAL

**Institución:** Universidad Tecnológica Nacional - Facultad Regional Córdoba

**Programa:** Ingeniería en Sistemas de Información

**Autores:** Equipo de Desarrollo - Sistema de Asistencia

**Fecha:** Mayo, 2024

## 1. INTRODUCCIÓN

El presente proyecto describe el diseño, desarrollo e implementación de un sistema automatizado para el control de asistencia del personal. La solución busca migrar de procesos manuales propensos a errores hacia una plataforma digital robusta basada en arquitectura MVC (Modelo-Vista-Controlador), con una visión escalable hacia la tecnología biométrica por huella dactilar.

El sistema ha sido desarrollado utilizando tecnologías web modernas, priorizando la seguridad, usabilidad y mantenibilidad del código. La implementación actual representa la Fase 1 (MVP - Producto Mínimo Viable), mientras que se proyecta una Fase 2 con integración biométrica completa.

## 2. PLANTEAMIENTO DEL PROBLEMA

En muchas organizaciones, el control de asistencia se realiza mediante registros físicos o métodos manuales digitales simplistas. Esto conlleva a diversos problemas que afectan tanto a la eficiencia operativa como a la equidad en la gestión del personal:

- **Inexactitud:** Errores humanos en la transcripción de horas de entrada y salida, lo que genera discrepancias en los cálculos de nómina.
- **Falta de Integridad:** Posibilidad de alteración de registros por terceros, comprometiendo la confiabilidad de los datos.
- **Dificultad en Reportes:** El cálculo de horas extras, tardanzas y faltas justificadas requiere un esfuerzo administrativo considerable y propenso a errores.
- **Seguridad:** Vulnerabilidad ante el "marcado por compañeros" (Buddy Punching), donde un empleado marca la asistencia de otro.
- **Ineficiencia Operativa:** Pérdida de tiempo en procesos manuales que podrían automatizarse.

Estos problemas no solo afectan la productividad, sino que también generan conflictos laborales y costos adicionales en la gestión administrativa.

## 3. OBJETIVOS

### 3.1 Objetivo General

Desarrollar un sistema web socio-tecnológico para la gestión y control de asistencia que optimice los procesos administrativos, garantice la fidelidad de la información mediante una arquitectura escalable y mejore la relación empleado-empleador a través de mayor transparencia y eficiencia.

### 3.2 Objetivos Específicos

- Diseñar una base de datos relacional normalizada para el almacenamiento seguro de información de personal, asistencias, justificaciones y roles organizacionales.
- Implementar una interfaz web intuitiva bajo el patrón MVC utilizando PHP 8.2+ y Bootstrap 5, asegurando una experiencia de usuario óptima.
- Facilitar la gestión de justificaciones con carga de documentos adjuntos y la generación automática de reportes administrativos en formatos exportables (Excel/JSON).
- Desarrollar un sistema de autenticación robusto con control de acceso basado en roles y protección contra ataques comunes (CSRF, SQL Injection).
- Proyectar la integración de hardware biométrico para eliminar el marcado manual, aumentar la seguridad y automatizar completamente el proceso de registro de asistencia.

## 4. JUSTIFICACIÓN

Este proyecto se justifica desde tres vertientes complementarias que convergen en un impacto positivo tanto social como tecnológico:

### Social
- Mejora la transparencia en la relación empleado-empleador al proporcionar registros claros, auditables y justificaciones documentadas.
- Reduce conflictos laborales derivados de disputas sobre asistencia y horarios.
- Promueve una cultura de responsabilidad y puntualidad mediante sistemas automatizados.

### Tecnológica
- Implementa estándares modernos de desarrollo (MVC, PHP 8.2, protección CSRF, consultas preparadas) que aseguran la mantenibilidad, escalabilidad y seguridad del software.
- Utiliza tecnologías open-source accesibles, facilitando la replicabilidad en diferentes contextos institucionales.
- Establece las bases para futuras integraciones con tecnologías emergentes como IoT y biometría.

### Económica/Operativa
- Reduce significativamente las horas-hombre dedicadas a la gestión administrativa de asistencia.
- Minimiza pérdidas económicas por registros de asistencia fraudulentos o errores de cálculo.
- Optimiza el proceso de nómina al proporcionar datos precisos y exportables automáticamente.

## 5. ESPECIFICACIONES TÉCNICAS (FASE 1: MVP)

### Arquitectura de Software
- **Patrón Arquitectónico:** MVC (Model-View-Controller) para separación clara de responsabilidades.
- **Backend:** PHP 8.2+ con extensión PDO para seguridad en consultas a base de datos.
- **Frontend:** HTML5, CSS3 (Bootstrap 5 para responsive design), JavaScript vanilla.
- **Base de Datos:** MySQL 8.0+ / MariaDB 10.4+ con motor InnoDB.
- **Servidor Web:** Apache 2.4+ con mod_rewrite habilitado.
- **Gestión de Dependencias:** Composer para librerías PHP opcionales.

### Módulos Implementados

#### Autenticación y Seguridad
- Sistema de login/logout con sesiones seguras.
- Control de acceso basado en roles (Administrador, Supervisor, Empleado).
- Protección CSRF en todos los formularios.
- Hashing seguro de contraseñas (bcrypt).

#### Gestión de Personal
- CRUD completo (Crear, Leer, Actualizar, Eliminar) de empleados.
- Validación de datos y sanitización de entradas.
- Capacidad de importación masiva vía archivos CSV.
- Gestión de roles y estados (Activo/Inactivo).

#### Control de Asistencia
- Marcado digital de entrada/salida con timestamps automáticos.
- Estados de asistencia: Presente, Ausente, Tardanza, Justificado.
- Filtros por fecha, rol y búsqueda de personal.
- Edición histórica de registros con auditoría.

#### Módulo de Justificaciones
- Sistema de solicitud de justificaciones con fechas de inicio/fin.
- Carga de archivos adjuntos (documentos justificatorios).
- Motivos predefinidos y campo de observaciones.
- Aprobación/rechazo por parte de supervisores.

#### Dashboard y Reportes
- KPIs visuales: porcentaje de asistencia, estadísticas por período.
- Generación de reportes exportables a Excel (.xlsx).
- API REST para datos JSON (integrable con herramientas de BI).
- Gráficos interactivos para análisis de tendencias.

### Tecnologías y Librerías Utilizadas
- **PHP:** 8.2+ (con extensiones mysqli, pdo_mysql, mbstring)
- **Base de Datos:** MySQL/MariaDB
- **Frontend:** Bootstrap 5.3, Font Awesome 6
- **Utilidades:** phpdotenv (opcional), Composer
- **Seguridad:** password_hash(), password_verify(), tokens CSRF

## 6. PROYECCIÓN BIOMÉTRICA (FASE 2)

Para resolver la limitación inherente del marcado manual y elevar el nivel de seguridad, se propone la integración completa de lectores de huella dactilar como Futronic FS80H, Suprema BioMini, o dispositivos compatibles con estándares biométricos internacionales.

### Cambios en el Modelo de Datos

Se integrará una tabla especializada para el almacenamiento de templates biométricos:

```sql
CREATE TABLE `huellas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_personal` int(11) NOT NULL,
  `template` blob NOT NULL COMMENT 'Datos binarios del template biométrico',
  `fecha_registro` timestamp DEFAULT CURRENT_TIMESTAMP,
  `hash_verificacion` varchar(128) DEFAULT NULL COMMENT 'Hash para integridad del template',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_personal_huella` (`id_personal`),
  FOREIGN KEY (`id_personal`) REFERENCES `personal`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

### Innovaciones Propuestas

#### Verificación en Tiempo Real
- Comparación del template capturado contra la base de datos mediante SDKs especializados (DigitalPersona, Suprema BioSDK, o Neurotechnology).
- Algoritmos de matching biométrico con umbrales configurables de precisión (FAR/F RR - False Acceptance/Rejection Rate).

#### Seguridad Avanzada
- Encriptación AES-256 de templates biométricos antes del almacenamiento.
- Separación de datos biométricos en base de datos dedicada (opcional).
- Logs de auditoría detallados para cada acceso biométrico.
- Cumplimiento con estándares de privacidad (GDPR, LGPD).

#### Automatización Completa
- El sistema registrará automáticamente el evento de asistencia al detectar una coincidencia positiva.
- Eliminación total de la intervención humana en el proceso de marcado.
- Notificaciones en tiempo real a supervisores de eventos inusuales (tardanzas, ausencias).

#### Arquitectura de Integración
- API REST dedicada para comunicación con dispositivos biométricos.
- Soporte para múltiples dispositivos simultáneos.
- Interfaz de administración para enrolamiento y gestión de huellas.
- Sincronización offline/online para entornos con conectividad limitada.

### Beneficios Esperados de la Fase 2
- **Eliminación del Fraude:** Imposibilidad técnica del "marcado por compañeros".
- **Mayor Precisión:** Registro exacto de timestamps sin intervención humana.
- **Reducción de Conflictos:** Evidencia irrefutable de asistencia.
- **Automatización Completa:** Procesos 100% digitales desde el ingreso físico.

## 7. CONCLUSIONES Y RECOMENDACIONES

El sistema desarrollado en su Fase 1 representa un avance significativo en la modernización administrativa de las organizaciones. La arquitectura MVC implementada, junto con las mejores prácticas de seguridad, establece una base sólida para la escalabilidad futura.

La transición hacia la biometría en la Fase 2 representará un hito en la seguridad institucional y la eficiencia operativa, posicionando al sistema como referente en soluciones socio-tecnológicas para la gestión del capital humano.

### Recomendaciones Técnicas
- Realizar respaldos automáticos diarios de la base de datos con encriptación.
- Implementar monitoreo de logs para detección temprana de anomalías.
- Capacitar al personal administrativo en el uso correcto de la plataforma.
- Evaluar la latencia de red al implementar dispositivos biométricos en múltiples sedes.

### Recomendaciones Organizacionales
- Establecer políticas claras de uso del sistema biométrico.
- Definir procedimientos de contingencia para fallos técnicos.
- Realizar auditorías periódicas de los registros de asistencia.
- Considerar la integración con sistemas de nómina existentes.

### Recomendaciones para Futuras Expansiones
- Integración con sistemas de control de acceso físico (cerraduras electrónicas).
- Desarrollo de aplicación móvil para empleados.
- Implementación de reconocimiento facial como complemento biométrico.
- Análisis predictivo de ausentismo mediante machine learning.

Este proyecto no solo resuelve problemas operativos inmediatos, sino que establece las bases para una transformación digital integral de la gestión de recursos humanos.

---

## INSTRUCCIONES DE INSTALACIÓN (DEMO)

### Prerrequisitos
- Servidor web Apache/Nginx con PHP 8.2+
- MySQL/MariaDB 8.0+
- Extensiones PHP: pdo_mysql, mysqli, mbstring, fileinfo
- Composer (opcional, para dependencias)

### Pasos de Instalación
1. **Clonar/Descargar el proyecto** en el directorio raíz del servidor web (htdocs/www):
   ```bash
   cd /var/www/html/  # o C:\xampp\htdocs\
   git clone [url-del-repositorio] proyecto
   ```

2. **Configurar la base de datos:**
   - Crear base de datos `sistema_asistencia`
   - Importar el archivo `sistema_asistencia.sql`
   - Configurar credenciales en `config/Database.php`

3. **Configurar el entorno:**
   - Ajustar permisos de escritura en directorios uploads/ (para justificaciones)
   - Configurar virtual host si es necesario
   - Verificar configuración de PHP en php.ini

4. **Acceder al sistema:**
   - Abrir navegador en `http://localhost/proyecto/`
   - Credenciales de prueba:
     - Administrador: `admin` / `admin`
     - Usuario: `user` / `user`

### Verificación de Funcionamiento
- Login exitoso con ambas cuentas
- Acceso al dashboard con KPIs
- Creación/edición de personal
- Marcado de asistencia manual
- Generación de reportes

### Solución de Problemas Comunes
- **Error de conexión DB:** Verificar credenciales en Database.php
- **Página en blanco:** Revisar logs de PHP y permisos de archivos
- **Errores 404:** Verificar configuración de mod_rewrite en Apache

Para soporte técnico o consultas sobre la implementación biométrica, contactar al equipo de desarrollo.</content>
<parameter name="filePath">c:\xampp\htdocs\proyecto\README.md