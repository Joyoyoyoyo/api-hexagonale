
-- ==========================================================
-- 0. CONFIGURATION
-- ==========================================================
SET NAMES 'utf8mb4'; -- Indique à MySQL que ce fichier est en UTF-8
SET CHARACTER SET utf8mb4;

-- ==========================================================
-- 1. STRUCTURE
-- ==========================================================
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `store_schedules`;
DROP TABLE IF EXISTS `stores`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `stores` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `email` VARCHAR(255) DEFAULT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `zip_code` VARCHAR(10) NOT NULL,
    `address` TEXT NOT NULL,
    `is_active` BOOLEAN DEFAULT TRUE,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_zip` (`zip_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `store_schedules` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `store_id` INT NOT NULL,
    `day_of_week` TINYINT NOT NULL, 
    `open_time` TIME NOT NULL,
    `close_time` TIME NOT NULL,
    INDEX `idx_search_open` (`day_of_week`, `open_time`, `close_time`),
    CONSTRAINT `fk_store_schedule` FOREIGN KEY (`store_id`) REFERENCES `stores`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================================
-- 2. FIXTURES : 5 MAGASINS PAR DÉPARTEMENT (IDF)
-- ==========================================================
INSERT INTO `stores` (`id`, `name`, `slug`, `email`, `phone`, `zip_code`, `address`) VALUES
-- 75 - PARIS
(1, 'Paris Louvre', 'paris-louvre', 'louvre@store.fr', '0140000001', '75001', '10 Rue de Rivoli'),
(2, 'Paris Marais', 'paris-marais', 'marais@store.fr', '0140000002', '75004', '5 Rue des Archives'),
(3, 'Paris Bastille', 'paris-bastille', 'bastille@store.fr', '0140000003', '75011', '12 Rue de la Roquette'),
(4, 'Paris Montparnasse', 'paris-montparnasse', 'montparnasse@store.fr', '0140000004', '75014', '30 Avenue du Maine'),
(5, 'Paris Etoile', 'paris-etoile', 'etoile@store.fr', '0140000005', '75008', '1 Avenue des Champs-Élysées'),
-- 77 - SEINE-ET-MARNE
(6, 'Meaux Market', 'meaux-market', 'meaux@store.fr', '0160000006', '77100', '2 Rue de la Cordonnerie'),
(7, 'Melun Gare', 'melun-gare', 'melun@store.fr', '0160000007', '77000', '15 Avenue Thiers'),
(8, 'Chelles Central', 'chelles-central', 'chelles@store.fr', '0160000008', '77500', '8 Rue de la Résistance'),
(9, 'Fontainebleau Shop', 'fontainebleau-shop', 'fontainebleau@store.fr', '0160000009', '77300', '12 Rue de la Paroisse'),
(10, 'Torcy Bay', 'torcy-bay', 'torcy@store.fr', '0160000010', '77200', '1 Promenade du Belvédère'),
-- 78 - YVELINES
(11, 'Versailles Palace', 'versailles-palace', 'versailles@store.fr', '0130000011', '78000', '4 Rue de la Paroisse'),
(12, 'St-Germain Shop', 'st-germain-shop', 'stgermain@store.fr', '0130000012', '78100', '10 Rue au Pain'),
(13, 'Sartrouville Store', 'sartrouville-store', 'sartrouville@store.fr', '0130000013', '78500', '5 Avenue de la République'),
(14, 'Poissy Market', 'poissy-market', 'poissy@store.fr', '0130000014', '78300', '22 Rue du Général de Gaulle'),
(15, 'Mantes La Jolie', 'mantes-la-jolie', 'mantes@store.fr', '0130000015', '78200', '1 Place du Marché'),
-- 91 - ESSONNE
(16, 'Evry Centre', 'evry-centre', 'evry@store.fr', '0169000016', '91000', '2 Boulevard de l\'Europe'),
(17, 'Massy Place', 'massy-place', 'massy@store.fr', '0169000017', '91300', '5 Avenue de France'),
(18, 'Corbeil City', 'corbeil-city', 'corbeil@store.fr', '0169000018', '91100', '10 Rue Saint-Spire'),
(19, 'Palaiseau Tech', 'palaiseau-tech', 'palaiseau@store.fr', '0169000019', '91120', '3 Rue de Paris'),
(20, 'Savigny Market', 'savigny-market', 'savigny@store.fr', '0169000020', '91600', '14 Avenue Charles de Gaulle'),
-- 92 - HAUTS-DE-SEINE
(21, 'Boulogne Point', 'boulogne-point', 'boulogne@store.fr', '0141000021', '92100', '50 Route de la Reine'),
(22, 'Nanterre U', 'nanterre-u', 'nanterre@store.fr', '0141000022', '92000', '12 Rue Maurice Thorez'),
(23, 'Levallois Mall', 'levallois-mall', 'levallois@store.fr', '0141000023', '92300', '30 Rue Aristide Briand'),
(24, 'Issy Val', 'issy-val', 'issy@store.fr', '0141000024', '92130', '5 Rue du Général Leclerc'),
(25, 'Courbevoie Esplanade', 'courbevoie-esplanade', 'courbevoie@store.fr', '0141000025', '92400', '1 Place de la Défense'),
-- 93 - SEINE-SAINT-DENIS
(26, 'St-Denis Market', 'st-denis-market', 'stdenis@store.fr', '0148000026', '93000', '1 Place de la Légion'),
(27, 'Montreuil Mairie', 'montreuil-mairie', 'montreuil@store.fr', '0148000027', '93100', '8 Avenue Pasteur'),
(28, 'Aubervilliers City', 'aubervilliers-city', 'aubervilliers@store.fr', '0148000028', '93300', '15 Rue de la République'),
(29, 'Pantin Canal', 'pantin-canal', 'pantin@store.fr', '0148000029', '93500', '10 Avenue Jean Lolive'),
(30, 'Noisy Le Grand', 'noisy-le-grand', 'noisy@store.fr', '0148000030', '93160', '2 Avenue Montaigne'),
-- 94 - VAL-DE-MARNE
(31, 'Creteil Soleil', 'creteil-soleil', 'creteil@store.fr', '0145000031', '94000', 'Avenue de la France Libre'),
(32, 'Vitry Sur Seine', 'vitry-sur-seine', 'vitry@store.fr', '0145000032', '94400', '12 Quai Jules Guesde'),
(33, 'Vincennes Chateau', 'vincennes-chateau', 'vincennes@store.fr', '0145000033', '94300', '5 Avenue du Château'),
(34, 'Ivry Centre', 'ivry-centre', 'ivry@store.fr', '0145000034', '94200', '20 Rue Danielle Casanova'),
(35, 'Saint-Maur Des Fosses', 'saint-maur-des-fosses', 'stmaur@store.fr', '0145000035', '94100', '8 Avenue de la République'),
-- 95 - VAL-D'OISE
(36, 'Cergy Grand Centre', 'cergy-grand-centre', 'cergy@store.fr', '0134000036', '95000', '15 Rue aux Herbes'),
(37, 'Argenteuil Gare', 'argenteuil-gare', 'argenteuil@store.fr', '0134000037', '95100', '2 Avenue Gabriel Péri'),
(38, 'Sarcelles My Place', 'sarcelles-my-place', 'sarcelles@store.fr', '0134000038', '95200', '200 Avenue de la Division Leclerc'),
(39, 'Pontoise Ville', 'pontoise-ville', 'pontoise@store.fr', '0134000039', '95300', '5 Place de l\'Hôtel de Ville'),
(40, 'Enghien Les Bains', 'enghien-les-bains', 'enghien@store.fr', '0134000040', '95880', '10 Rue du Général de Gaulle');

-- ==========================================================
-- 3. ATTRIBUTION DES HORAIRES DIFFÉRENCIÉS
-- ==========================================================

-- TYPE PARIS (ID 1-5) : Non-stop 10h-21h + Dimanche
INSERT INTO `store_schedules` (`store_id`, `day_of_week`, `open_time`, `close_time`)
SELECT id, d.day, '10:00:00', '21:00:00' FROM `stores` CROSS JOIN (SELECT 0 AS day UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) d WHERE id <= 5;

-- TYPE PROVINCE (ID 6-40) : 09h-19h (Sauf Dimanche)
INSERT INTO `store_schedules` (`store_id`, `day_of_week`, `open_time`, `close_time`)
SELECT id, d.day, '09:00:00', '19:00:00' FROM `stores` CROSS JOIN (SELECT 1 AS day UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) d WHERE id > 5;

-- PAUSE MIDI POUR LES MAGASINS PAIRS (6-40)
DELETE FROM `store_schedules` WHERE id > 5 AND store_id % 2 = 0;
INSERT INTO `store_schedules` (`store_id`, `day_of_week`, `open_time`, `close_time`)
SELECT id, d.day, '09:00:00', '12:30:00' FROM `stores` CROSS JOIN (SELECT 1 AS day UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) d WHERE id > 5 AND id % 2 = 0
UNION ALL
SELECT id, d.day, '14:00:00', '19:00:00' FROM `stores` CROSS JOIN (SELECT 1 AS day UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) d WHERE id > 5 AND id % 2 = 0;