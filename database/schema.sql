-- ============================================================
-- Task Management System — Database Schema
-- ============================================================
-- Run in phpMyAdmin or MySQL CLI: source /path/to/schema.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS `taskmanagement`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `taskmanagement`;

-- ============================================================
-- USERS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `full_name`  VARCHAR(150)    NOT NULL,
    `email`      VARCHAR(255)    NOT NULL,
    `password`   VARCHAR(255)    NOT NULL,
    `whatsapp`   VARCHAR(20)     NOT NULL DEFAULT '+60',
    `role`       ENUM('admin','team','client') NOT NULL DEFAULT 'client',
    `created_at` DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME        NULL     DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE  KEY `uq_users_email`   (`email`),
    INDEX       `idx_users_role`   (`role`),
    INDEX       `idx_users_deleted`(`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TASKS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS `tasks` (
    `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `title`       VARCHAR(255)    NOT NULL,
    `description` TEXT            NULL,
    `status`      ENUM('pending','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending',
    `priority`    ENUM('low','medium','high') NOT NULL DEFAULT 'medium',
    `assigned_to` INT UNSIGNED    NULL,
    `created_by`  INT UNSIGNED    NOT NULL,
    `due_date`    DATE            NULL,
    `created_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`  DATETIME        NULL     DEFAULT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_tasks_status`      (`status`),
    INDEX `idx_tasks_assigned_to` (`assigned_to`),
    INDEX `idx_tasks_created_by`  (`created_by`),
    INDEX `idx_tasks_due_date`    (`due_date`),
    INDEX `idx_tasks_deleted`     (`deleted_at`),
    CONSTRAINT `fk_tasks_assigned` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_tasks_creator`  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- SEED DATA
-- ============================================================
-- Default admin: admin@taskmanagement.com / admin123
-- Default team:  team@taskmanagement.com  / admin123
--
-- NOTE: To regenerate hashes for production, run:
--   php -r "echo password_hash('admin123', PASSWORD_BCRYPT);"
-- ============================================================

INSERT INTO `users` (`full_name`, `email`, `password`, `whatsapp`, `role`) VALUES
(
    'System Administrator',
    'admin@taskmanagement.com',
    '$2y$10$tFgaJxLcSSSk7c6Ntf6h6eMi8MjTXVXOG6/ffDU4o4IcYn3gnlL5W',
    '+601154272790',
    'admin'
),
(
    'Team Member One',
    'team@taskmanagement.com',
    '$2y$10$tFgaJxLcSSSk7c6Ntf6h6eMi8MjTXVXOG6/ffDU4o4IcYn3gnlL5W',
    '+60123456789',
    'team'
),
(
    'Sample Client',
    'client@taskmanagement.com',
    '$2y$10$tFgaJxLcSSSk7c6Ntf6h6eMi8MjTXVXOG6/ffDU4o4IcYn3gnlL5W',
    '+60198765432',
    'client'
);

INSERT INTO `tasks` (`title`, `description`, `status`, `priority`, `assigned_to`, `created_by`, `due_date`) VALUES
('Setup project repository',     'Initialize Git repository and configure CI/CD pipeline',          'completed',   'high',   1, 1, '2026-05-01'),
('Design database schema',       'Create ERD diagram and write SQL migration files',                 'completed',   'high',   1, 1, '2026-05-03'),
('Implement authentication',     'Build login, register, and session handling with roles',           'in_progress', 'high',   2, 1, '2026-05-15'),
('Build dashboard UI',           'Design stats cards and recent activity table with dark mode',      'pending',     'medium', 2, 1, '2026-05-20'),
('Write user documentation',     'Create README and deployment guide for shared hosting',            'pending',     'low',    2, 1, '2026-05-25');
