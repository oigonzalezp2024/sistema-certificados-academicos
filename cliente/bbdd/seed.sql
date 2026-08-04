USE `sistema_certificados`;

-- 1. Datos de prueba: Instituciones
INSERT INTO `instituciones` (`id`, `nombre`, `nit`, `resolucion`, `logo_url`) VALUES
(1, 'Universidad del Norte', '890123456-1', 'Resolución 12345 de 2018 - Mineducación', 'uploads/logos/uninorte.png'),
(2, 'Instituto Tecnológico Superior', '900987654-2', 'Resolución 67890 de 2020 - Mineducación', 'uploads/logos/its.png');

-- 2. Datos de prueba: Estudiantes
INSERT INTO `estudiantes` (`id`, `tipo_documento`, `numero_documento`, `nombre_completo`) VALUES
(1, 'C.C.', '1098765432', 'Carlos Alberto Mendoza Gómez'),
(2, 'C.C.', '1012345678', 'María Fernanda Torres Ríos'),
(3, 'C.E.', '554321', 'John Alexander Smith');

-- 3. Datos de prueba: Programas Académicos
INSERT INTO `programas` (`id`, `institucion_id`, `nombre`, `intensidad_horaria`) VALUES
(1, 1, 'Diplomado en Desarrollo Web Fullstack', 120),
(2, 1, 'Diplomado en Gestión de Proyectos', 100),
(3, 2, 'Curso Especializado en Ciberseguridad', 80);

-- 4. Datos de prueba: Autoridades / Firmantes
INSERT INTO `autoridades` (`id`, `institucion_id`, `nombre`, `cargo`, `imagen_firma_url`, `estado`) VALUES
(1, 1, 'Dra. Elena Rostrova', 'Rectora General', 'uploads/firmas/firma_rectora.png', 1),
(2, 1, 'Ing. Roberto Gómez', 'Decano de Ingeniería', 'uploads/firmas/firma_decano.png', 1),
(3, 1, 'Dra. Sofía López', 'Directora de Postgrados', 'uploads/firmas/firma_directora.png', 1),
(4, 2, 'Dr. Marco Antonio Solís', 'Director Académico', 'uploads/firmas/firma_director_its.png', 1);

-- 5. Datos de prueba: Promociones (Múltiples firmantes por cohorte)
-- Programa 1 (Web Fullstack):
-- Cohorte 2020: Firman Dra. Elena (1) e Ing. Roberto (2)
-- Cohorte 2021: Cambia el firmante 2 por Dra. Sofía (3)
INSERT INTO `promociones` (`programa_id`, `autoridad_id`, `nombre_promocion`, `orden_firma`) VALUES
(1, 1, '2020', 1),
(1, 2, '2020', 2),
(1, 1, '2021', 1),
(1, 3, '2021', 2),

-- Programa 3 (Ciberseguridad):
-- Cohorte 2020-I: Firma única de Dr. Marco Antonio
(3, 4, '2020-I', 1);

-- 6. Datos de prueba: Certificados Emitidos
INSERT INTO `certificados` (`id`, `codigo_verificacion`, `titulo_documento`, `estudiante_id`, `programa_id`, `fecha_inicio`, `fecha_fin`, `ciudad_expedicion`, `pais_expedicion`, `fecha_expedicion`) VALUES
(1, 'CERT-2020-001-XYZ', 'CERTIFICADO ACADÉMICO', 1, 1, '2020-02-01', '2020-06-30', 'Barranquilla', 'Colombia', '2020-07-15'),
(2, 'CERT-2021-002-ABC', 'DIPLOMA DE APROBACIÓN', 2, 1, '2021-02-01', '2021-06-30', 'Barranquilla', 'Colombia', '2021-07-10'),
(3, 'CERT-2020-003-DEF', 'CERTIFICADO ACADÉMICO', 3, 3, '2020-03-01', '2020-05-15', 'Bogotá', 'Colombia', '2020-05-30');

-- 7. Datos de prueba: Firmas asociadas a cada Certificado
-- Certificado 1 (Cohorte 2020 de Fullstack -> Firmantes 1 y 2)
INSERT INTO `certificado_firmas` (`certificado_id`, `autoridad_id`, `orden`) VALUES
(1, 1, 1),
(1, 2, 2),

-- Certificado 2 (Cohorte 2021 de Fullstack -> Firmantes 1 y 3)
(2, 1, 1),
(2, 3, 2),

-- Certificado 3 (Cohorte 2020-I Ciberseguridad -> Firmante 4)
(3, 4, 1);