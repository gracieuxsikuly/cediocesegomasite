-- Script d'upgrade pour une base croi_cedb DEJA en ligne
-- A utiliser SI tu ne veux PAS reimporter tout le dump croi_cedb.sql
-- Si tu reimportes croi_cedb.sql complet, IGNORE ce fichier.
--
-- Serveur cible: MariaDB / MySQL (phpMyAdmin OK)

START TRANSACTION;

-- 1) Paroisses: ajouter les compteurs par categorie (ignorer l'erreur si deja present)
ALTER TABLE `paroisses`
  ADD COLUMN `count_croisillons` INT(10) UNSIGNED NOT NULL DEFAULT 0 AFTER `contact`,
  ADD COLUMN `count_feunouveau` INT(10) UNSIGNED NOT NULL DEFAULT 0 AFTER `count_croisillons`,
  ADD COLUMN `count_cadets` INT(10) UNSIGNED NOT NULL DEFAULT 0 AFTER `count_feunouveau`,
  ADD COLUMN `count_equap` INT(10) UNSIGNED NOT NULL DEFAULT 0 AFTER `count_cadets`;

-- 2) Migrer l'ancien total approximatif vers les 4 categories
--    Repartition proportionnelle aux stats globales 500/600/700/400
UPDATE `paroisses`
SET
  `count_croisillons` = ROUND(`nombreaproximatifmembre` * 500 / 2200),
  `count_feunouveau` = ROUND(`nombreaproximatifmembre` * 600 / 2200),
  `count_cadets` = ROUND(`nombreaproximatifmembre` * 700 / 2200),
  `count_equap` = GREATEST(
      0,
      `nombreaproximatifmembre`
        - ROUND(`nombreaproximatifmembre` * 500 / 2200)
        - ROUND(`nombreaproximatifmembre` * 600 / 2200)
        - ROUND(`nombreaproximatifmembre` * 700 / 2200)
  )
WHERE `nombreaproximatifmembre` IS NOT NULL;

-- 3) Supprimer l'ancien champ paroisses
ALTER TABLE `paroisses` DROP COLUMN `nombreaproximatifmembre`;

-- 4) Supprimer l'ancien champ doyennes (totaux = somme des paroisses)
ALTER TABLE `doyennes` DROP COLUMN `nombreaproximatifmembre`;

-- 5) Biens: tracer qui a enregistre l'operation
ALTER TABLE `biens`
  ADD COLUMN `created_by` BIGINT(20) UNSIGNED DEFAULT NULL AFTER `valeur_estimee`;

ALTER TABLE `biens`
  ADD KEY `biens_created_by_foreign` (`created_by`);

-- 6) Marquer les migrations comme deja executees
INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_08_03_180000_update_paroisses_and_doyennes_member_counts', IFNULL(MAX(`batch`), 0) + 1
FROM `migrations`
WHERE NOT EXISTS (
  SELECT 1 FROM `migrations` m2
  WHERE m2.`migration` = '2026_08_03_180000_update_paroisses_and_doyennes_member_counts'
);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_08_03_180100_add_created_by_to_biens_table', IFNULL(MAX(`batch`), 0) + 1
FROM `migrations`
WHERE NOT EXISTS (
  SELECT 1 FROM `migrations` m2
  WHERE m2.`migration` = '2026_08_03_180100_add_created_by_to_biens_table'
);

COMMIT;

-- =========================================================
-- Role Gestionnaire Stock + compte (a executer aussi en ligne)
-- =========================================================
ALTER TABLE `users`
  MODIFY `role` ENUM(
    'user',
    'admin',
    'activites_ressources',
    'radio_maria',
    'manager_donnees',
    'secretariat',
    'zelateur',
    'tresorerie',
    'gestionnaire_stock'
  ) NOT NULL DEFAULT 'admin';

INSERT INTO `users` (`name`, `email`, `role`, `email_verified_at`, `password`, `created_at`, `updated_at`)
SELECT
  'Gestionnaire Stock',
  'stock@example.com',
  'gestionnaire_stock',
  NOW(),
  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  NOW(),
  NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM `users` WHERE `email` = 'stock@example.com'
);

-- =========================================================
-- Photos/Videos : origine diocese / doyenne / paroisse / autre
-- (executer une seule fois ; ignorer l'erreur si colonne deja presente)
-- =========================================================
ALTER TABLE `photo_videos`
  ADD COLUMN `origine_type` VARCHAR(30) NOT NULL DEFAULT 'paroisse' AFTER `liens`;

ALTER TABLE `photo_videos`
  MODIFY `doyenne_id` BIGINT(20) UNSIGNED NULL,
  MODIFY `paroisse_id` BIGINT(20) UNSIGNED NULL;

UPDATE `photo_videos` SET `origine_type` = 'paroisse' WHERE `paroisse_id` IS NOT NULL;
UPDATE `photo_videos` SET `origine_type` = 'doyenne' WHERE `paroisse_id` IS NULL AND `doyenne_id` IS NOT NULL;
UPDATE `photo_videos` SET `origine_type` = 'diocese' WHERE `paroisse_id` IS NULL AND `doyenne_id` IS NULL;
