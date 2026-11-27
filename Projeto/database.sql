SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `projeto` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `projeto`;

DROP TABLE IF EXISTS `cenario_mecanismo`;
DROP TABLE IF EXISTS `escolha_usuarios`;
DROP TABLE IF EXISTS `cenarios`;
DROP TABLE IF EXISTS `mecanismos`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1);

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'vitor', 'vitor@email.com', NULL, '$2y$12$f0FHMxNyU/6Fd2l0Mp7u4uiV1Km/5zDuxBk.mejjudK4RIt8wPTvC', NULL, '2026-10-02 15:02:48', '2026-10-02 15:02:48'),
(2, 'clara', 'clara@email.com', NULL, '$2y$12$yfipyUG1xWsYmRxvNrg/duf3PF8NpEfrA9ceP.twS83KdJI19HYpq', NULL, '2026-10-08 20:50:26', '2026-10-08 20:50:26');

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cenarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `variacao` varchar(20) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `mecanismo` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `variacao` (`variacao`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `cenarios` (`id`, `variacao`, `nome`, `mecanismo`) VALUES
(1, 'referencia', 'Versão de Referência', 'nenhum'),
(2, 'A', 'Destaque para aceitar', 'interferencia_visual'),
(3, 'B', 'Aceitar + configurar', 'obstrucao_preselecao'),
(4, 'C', 'Linguagem persuasiva', 'Confirmshaming');

CREATE TABLE `mecanismos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `descricao` text NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nome` (`nome`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `mecanismos` (`id`, `nome`, `descricao`) VALUES
(1, 'Interferência visual', 'Usa diferenças de destaque visual para favorecer uma opção.'),
(2, 'Obstrução', 'Cria dificuldades ou etapas adicionais para realizar uma escolha.'),
(3, 'Efeito padrão', 'Deixa opções previamente selecionadas, favorecendo sua manutenção.'),
(4, 'Confirmshaming', 'Usa linguagem que provoca culpa ou constrangimento para influenciar uma escolha.');

CREATE TABLE `cenario_mecanismo` (
  `cenario_id` int NOT NULL,
  `mecanismo_id` bigint unsigned NOT NULL,
  `explicacao` text NOT NULL,
  PRIMARY KEY (`cenario_id`, `mecanismo_id`),
  KEY `mecanismo_id` (`mecanismo_id`),
  CONSTRAINT `cenario_mecanismo_ibfk_1` FOREIGN KEY (`cenario_id`) REFERENCES `cenarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cenario_mecanismo_ibfk_2` FOREIGN KEY (`mecanismo_id`) REFERENCES `mecanismos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `cenario_mecanismo` (`cenario_id`, `mecanismo_id`, `explicacao`) VALUES
(2, 1, 'O botão de aceitar recebe mais destaque visual que as alternativas.'),
(3, 2, 'A opção de rejeitar não aparece no primeiro nível: é necessário abrir as configurações.'),
(3, 3, 'As opções de cookies opcionais aparecem previamente selecionadas nas configurações.'),
(4, 4, 'O texto dos botões associa aceitar a uma experiência melhor e rejeitar a uma experiência limitada, pressionando a decisão.');

CREATE TABLE `escolha_usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `cenario_id` int NOT NULL,
  `acao_tomada` varchar(255) NOT NULL,
  `reflexao` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `cenario_id` (`cenario_id`),
  CONSTRAINT `escolha_usuarios_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `escolha_usuarios_ibfk_2` FOREIGN KEY (`cenario_id`) REFERENCES `cenarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `escolha_usuarios` (`id`, `user_id`, `cenario_id`, `acao_tomada`, `reflexao`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'rejeitar', NULL, '2026-10-09 03:50:33', '2026-10-09 03:50:33'),
(2, 1, 2, 'rejeitar', NULL, '2026-10-09 03:55:17', '2026-10-09 03:55:17'),
(3, 1, 2, 'aceitar', 'uma_chamou_atencao', '2026-10-09 03:55:22', '2026-10-09 03:55:29'),
(4, 1, 4, 'rejeitar', 'dificil_localizar', '2026-10-29 01:33:37', '2026-10-29 01:33:41'),
(5, 1, 4, 'aceitar', 'mais_etapas', '2026-10-29 01:42:39', '2026-10-29 01:42:41');

SET FOREIGN_KEY_CHECKS = 1;