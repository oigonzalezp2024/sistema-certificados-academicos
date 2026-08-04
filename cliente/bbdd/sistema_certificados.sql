CREATE DATABASE IF NOT EXISTS `sistema_certificados` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `sistema_certificados`;

-- 1. Tabla: Instituciones
CREATE TABLE `instituciones` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(150) NOT NULL,
    `nit` VARCHAR(30) NOT NULL UNIQUE,
    `resolucion` VARCHAR(100) NOT NULL,
    `logo_url` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabla: Estudiantes
CREATE TABLE `estudiantes` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tipo_documento` VARCHAR(10) NOT NULL, -- C.C., C.E., Pasaporte
    `numero_documento` VARCHAR(30) NOT NULL,
    `nombre_completo` VARCHAR(150) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_estudiante_doc` (`tipo_documento`, `numero_documento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabla: Programas Académicos
CREATE TABLE `programas` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `institucion_id` INT UNSIGNED NOT NULL,
    `nombre` VARCHAR(200) NOT NULL,
    `intensidad_horaria` SMALLINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_programas_instituciones` 
        FOREIGN KEY (`institucion_id`) REFERENCES `instituciones` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabla: Autoridades / Firmantes
CREATE TABLE `autoridades` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `institucion_id` INT UNSIGNED NOT NULL,
    `nombre` VARCHAR(150) NOT NULL,
    `cargo` VARCHAR(100) NOT NULL,
    `imagen_firma_url` VARCHAR(255) NOT NULL,
    `estado` TINYINT(1) NOT NULL DEFAULT 1, -- 1: Activo, 0: Inactivo
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_autoridades_instituciones` 
        FOREIGN KEY (`institucion_id`) REFERENCES `instituciones` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabla: Promociones (Relación N firmantes por cohorte/promoción)
CREATE TABLE `promociones` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `programa_id` INT UNSIGNED NOT NULL,
    `autoridad_id` INT UNSIGNED NOT NULL,
    `nombre_promocion` VARCHAR(150) NOT NULL,
    `orden_firma` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_promociones_programas` 
        FOREIGN KEY (`programa_id`) REFERENCES `programas` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_promociones_autoridades` 
        FOREIGN KEY (`autoridad_id`) REFERENCES `autoridades` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    UNIQUE KEY `uk_promocion_autoridad` (`programa_id`, `nombre_promocion`, `autoridad_id`),
    UNIQUE KEY `uk_promocion_orden` (`programa_id`, `nombre_promocion`, `orden_firma`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabla Principal: Certificados
CREATE TABLE `certificados` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `codigo_verificacion` VARCHAR(50) NOT NULL UNIQUE,
    `titulo_documento` VARCHAR(100) NOT NULL DEFAULT 'CERTIFICADO ACADÉMICO',
    `estudiante_id` INT UNSIGNED NOT NULL,
    `programa_id` INT UNSIGNED NOT NULL,
    `fecha_inicio` DATE NOT NULL,
    `fecha_fin` DATE NOT NULL,
    `ciudad_expedicion` VARCHAR(100) NOT NULL,
    `pais_expedicion` VARCHAR(100) NOT NULL DEFAULT 'Colombia',
    `fecha_expedicion` DATE NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_certificados_estudiantes` 
        FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_certificados_programas` 
        FOREIGN KEY (`programa_id`) REFERENCES `programas` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `uk_estudiante_programa` UNIQUE (`estudiante_id`, `programa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Tabla Pivot M:N: Firmas de Certificado
CREATE TABLE `certificado_firmas` (
    `certificado_id` INT UNSIGNED NOT NULL,
    `autoridad_id` INT UNSIGNED NOT NULL,
    `orden` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    PRIMARY KEY (`certificado_id`, `autoridad_id`),
    CONSTRAINT `fk_cf_certificados` 
        FOREIGN KEY (`certificado_id`) REFERENCES `certificados` (`id`) 
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_cf_autoridades` 
        FOREIGN KEY (`autoridad_id`) REFERENCES `autoridades` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
