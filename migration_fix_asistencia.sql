-- ============================================
-- SCRIPT DE MIGRACIÓN - Sistema de Asistencia
-- ============================================
-- Este script corrige el error en la tabla asistencia
-- agregando el constraint UNIQUE necesario para evitar
-- registros duplicados por persona y fecha.
--
-- EJECUTAR ESTE SCRIPT SI YA TIENES LA BASE DE DATOS INSTALADA
-- Y NECESITAS APLICAR ESTA CORRECCIÓN
-- ============================================

USE `sistema_asistencia`;

-- Paso 1: Eliminar duplicados existentes (si los hay)
-- Mantiene solo el registro más reciente por persona/fecha
DELETE t1 FROM asistencia t1
INNER JOIN asistencia t2 
WHERE 
    t1.id < t2.id AND 
    t1.id_personal = t2.id_personal AND 
    t1.fecha = t2.fecha;

-- Paso 2: Agregar el constraint UNIQUE si no existe
-- Esto previene registros duplicados en el futuro
ALTER TABLE `asistencia`
ADD UNIQUE KEY IF NOT EXISTS `unique_personal_fecha` (`id_personal`, `fecha`);

-- Verificación
SELECT 'Migración completada exitosamente. La tabla asistencia ahora tiene el constraint UNIQUE.' as mensaje;

-- Para verificar que el constraint fue agregado, ejecuta:
-- SHOW INDEX FROM asistencia;
