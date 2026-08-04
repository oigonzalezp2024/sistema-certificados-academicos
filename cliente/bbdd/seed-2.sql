
INSERT INTO `instituciones` (`id`, `nombre`, `nit`, `resolucion`, `logo_url`, `created_at`, `updated_at`) VALUES
(1, 'Universidad de Pamplona', '', '300x300', 'assets/images/logo.png', '2026-08-04 01:50:41', '2026-08-04 01:57:00');

INSERT INTO `programas` (`id`, `institucion_id`, `nombre`, `intensidad_horaria`, `created_at`, `updated_at`) VALUES
(1, 1, 'Comunicación Social', 120, '2026-08-04 01:51:27', '2026-08-04 01:51:27');

INSERT INTO `autoridades` (`id`, `institucion_id`, `nombre`, `cargo`, `imagen_firma_url`, `estado`, `created_at`, `updated_at`) VALUES
(1, 1, 'Margarito Valencia', 'Director', 'assets/images/firma_director.png', 1, '2026-08-04 01:53:42', '2026-08-04 01:58:31'),
(2, 1, 'Olga Valencia', 'Secretaria', 'assets/images/firma_secretaria.png', 1, '2026-08-04 01:53:42', '2026-08-04 01:58:40');
