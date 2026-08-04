USE `sistema_certificados`;

-- ========================================================
-- 1. Insertar Instituciones
-- ========================================================
INSERT INTO `instituciones` (`id`, `nombre`, `nit`, `resolucion`, `logo_url`) VALUES
(1, 'Instituto Tecnológico del Norte', '800123456-1', 'Res. MinEducación 10245 de 2018', 'logo.png'),
(2, 'Universidad de Innovación Digital', '900987654-3', 'Res. MinEducación 05412 de 2021', 'logo.png');

-- ========================================================
-- 2. Insertar Estudiantes
-- ========================================================
INSERT INTO `estudiantes` (`id`, `tipo_documento`, `numero_documento`, `nombre_completo`) VALUES
(1, 'C.C.', '1098765432', 'Carlos Alberto Mendoza Gómez'),
(2, 'C.C.', '1012345678', 'María Alejandra Rojas Parra'),
(3, 'C.E.', 'E87654321', 'John Edward Smith'),
(4, 'C.C.', '1033445566', 'Laura Sofia Benítez Torres'),
(5, 'Pasaporte', 'PAS998877', 'Ana Lucía Fernández Silva');

-- ========================================================
-- 3. Insertar Programas Académicos
-- ========================================================
INSERT INTO `programas` (`id`, `institucion_id`, `nombre`, `intensidad_horaria`) VALUES
(1, 1, 'Diplomado en Desarrollo Web Full Stack', 120),
(2, 1, 'Curso Especializado en Seguridad Informática', 60),
(3, 2, 'Master Class en Inteligencia Artificial Aplicada', 40);

-- ========================================================
-- 4. Insertar Autoridades / Firmantes
-- ========================================================
INSERT INTO `autoridades` (`id`, `institucion_id`, `nombre`, `cargo`, `imagen_firma_url`, `estado`) VALUES
(1, 1, 'Dra. Elena Ramos Gómez', 'Rectora General', 'firma_rector.png', 1),
(2, 1, 'Ing. Roberto Gómez Blanco', 'Director Académico', 'firma_director.png', 1),
(3, 1, 'Msc. Claudia López Vega', 'Secretaria General', 'firma_secretaria.png', 1),
(4, 2, 'Dr. Fernando Gutiérrez', 'Decano de Ingeniería', 'firma_decano.png', 1);

-- ========================================================
-- 5. Insertar Promociones / Cohortes
-- ========================================================
INSERT INTO `promociones` (`id`, `programa_id`, `nombre_promocion`, `fecha_inicio`, `fecha_fin`) VALUES
(1, 1, 'Cohorte 2025-I', '2025-02-01', '2025-06-30'),
(2, 1, 'Cohorte 2025-II', '2025-08-01', '2025-12-15'),
(3, 2, 'Grupo A - 2025', '2025-03-10', '2025-05-20'),
(4, 3, 'Promoción Internacional 2026', '2026-01-15', '2026-03-01');

-- ========================================================
-- 6. Asignar Firmantes a cada Promoción
-- ========================================================
-- Cohorte 2025-I (Full Stack): Firman Rectora y Director Académico
INSERT INTO `promocion_firmantes` (`promocion_id`, `autoridad_id`, `orden_firma`) VALUES
(1, 1, 1),
(1, 2, 2);

-- Cohorte 2025-II (Full Stack): Firman Director Académico y Secretaria
INSERT INTO `promocion_firmantes` (`promocion_id`, `autoridad_id`, `orden_firma`) VALUES
(2, 2, 1),
(2, 3, 2);

-- Grupo A - 2025 (Seguridad): Firma únicamente la Rectora
INSERT INTO `promocion_firmantes` (`promocion_id`, `autoridad_id`, `orden_firma`) VALUES
(3, 1, 1);

-- Promoción Internacional 2026 (IA): Firma el Decano
INSERT INTO `promocion_firmantes` (`promocion_id`, `autoridad_id`, `orden_firma`) VALUES
(4, 4, 1);

-- ========================================================
-- 7. Insertar Certificados
-- ========================================================
INSERT INTO `certificados` (`id`, `codigo_verificacion`, `titulo_documento`, `estudiante_id`, `promocion_id`, `ciudad_expedicion`, `pais_expedicion`, `fecha_expedicion`) VALUES
(1, 'CERT-2025-001-A8F', 'CERTIFICADO DE APROBACIÓN', 1, 1, 'Bogotá D.C.', 'Colombia', '2025-07-05'),
(2, 'CERT-2025-002-C9B', 'CERTIFICADO DE APROBACIÓN', 2, 1, 'Bogotá D.C.', 'Colombia', '2025-07-05'),
(3, 'CERT-2025-003-X1Y', 'CERTIFICADO DE APROBACIÓN', 3, 2, 'Medellín', 'Colombia', '2025-12-20'),
(4, 'CERT-2025-004-M4K', 'CERTIFICADO DE ASISTENCIA', 4, 3, 'Cúcuta', 'Colombia', '2025-05-25'),
(5, 'CERT-2026-005-P9Z', 'CERTIFICADO DE DIPLOMADO', 5, 4, 'Cúcuta', 'Colombia', '2026-03-05');
