USE `sistema_certificados`;

-- Asegurar la configuración de idioma para fechas en español
SET lc_time_names = 'es_ES';

-- 1. Insertar Institución
INSERT INTO `instituciones` (`id`, `nombre`, `nit`, `resolucion`, `logo_url`) 
VALUES (1, 'CENTRO DE FORMACIÓN Y DESARROLLO TÉCNICO', '900.123.456-7', 'Res. No. 4135', 'assets/images/logo.png')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 2. Insertar Estudiante
INSERT INTO `estudiantes` (`id`, `tipo_documento`, `numero_documento`, `nombre_completo`) 
VALUES (1, 'C.C.', '1.090.123.456', 'ÓSCAR IVÁN GONZÁLEZ PEÑA')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 3. Insertar Programa
INSERT INTO `programas` (`id`, `institucion_id`, `nombre`, `intensidad_horaria`) 
VALUES (1, 1, 'ESPECIALIZACIÓN EN ARQUITECTURA DE SOFTWARE Y BASES DE DATOS', 120)
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 4. Insertar Autoridades
INSERT INTO `autoridades` (`id`, `institucion_id`, `nombre`, `cargo`, `imagen_firma_url`) VALUES
(1, 1, 'ING. CARLOS MENDOZA', 'Director Académico', 'assets/images/firma_director.png'),
(2, 1, 'DRA. MARÍA FERNANDA RÍOS', 'Secretaria General', 'assets/images/firma_secretaria.png')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 5. Insertar Certificado
INSERT INTO `certificados` (`id`, `codigo_verificacion`, `titulo_documento`, `estudiante_id`, `programa_id`, `fecha_inicio`, `fecha_fin`, `ciudad_expedicion`, `pais_expedicion`, `fecha_expedicion`) 
VALUES (1, 'CERT-2026-88942-X', 'CERTIFICADO ACADÉMICO', 1, 1, '2026-02-01', '2026-06-30', 'Cúcuta', 'Colombia', '2026-07-29')
ON DUPLICATE KEY UPDATE `codigo_verificacion`=`codigo_verificacion`;

-- 6. Asociar Firmas al Certificado
INSERT INTO `certificado_firmas` (`certificado_id`, `autoridad_id`, `orden`) 
VALUES (1, 1, 1), (1, 2, 2)
ON DUPLICATE KEY UPDATE `certificado_id`=`certificado_id`;
