-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : lun. 03 août 2026 à 16:18
-- Version du serveur : 12.3.2-MariaDB-ubu2204
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `croi_cedb`
--

-- --------------------------------------------------------

--
-- Structure de la table `activiteprogrammes`
--

CREATE TABLE `activiteprogrammes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(191) NOT NULL,
  `description` text NOT NULL,
  `dateactivite` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `emplacement` varchar(191) DEFAULT NULL,
  `typeactivite` enum('Jeudi saint','Pie X','Investiture','Aspiranant','Promesse','Journee eucharistique','Sesssion paroiciale','Session decanale','Session diocesaine','Jeudi Adoration','Christ Roi','Autre') DEFAULT NULL,
  `image1` varchar(191) NOT NULL,
  `image2` varchar(191) DEFAULT NULL,
  `image3` varchar(191) DEFAULT NULL,
  `statut` enum('en attente','effectif') DEFAULT NULL,
  `doyenne_id` bigint(20) UNSIGNED DEFAULT NULL,
  `paroisse_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `slug` varchar(191) NOT NULL,
  `nombre_vues` bigint(20) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `activiteprogrammes`
--

INSERT INTO `activiteprogrammes` (`id`, `titre`, `description`, `dateactivite`, `start_time`, `end_time`, `emplacement`, `typeactivite`, `image1`, `image2`, `image3`, `statut`, `doyenne_id`, `paroisse_id`, `created_at`, `updated_at`, `slug`, `nombre_vues`) VALUES
(1, 'Relance des travaux de construction du Bureau diocésain de Goma', 'Après une longue période d’arrêt, les travaux de construction du Bureau diocésain de Goma reprennent enfin à la paroisse Notre-Dame d’Afrique. Jadis suspendu pour diverses raisons, ce chantier connaît aujourd’hui un nouveau départ, porté par la volonté de doter le diocèse d’un cadre administratif moderne, fonctionnel et adapté à ses missions pastorales.\n\nCette relance marque une étape importante pour la communauté, témoignant d’un engagement renouvelé en faveur du développement des infrastructures de l’Église  et de notre groupe la CE. Le futur bâtiment servira de centre de coordination pour les activités diocésaines, renforçant ainsi l’organisation et l’efficacité des services au sein du diocèse de Goma.\n\nLes croisés, les  fidèles, et partenaires sont invités à soutenir cette initiative, symbole d’espoir, de persévérance et de foi en un avenir meilleur pour la communauté.', '2026-05-05', '11:00:00', '17:00:00', 'Paroisse Notre dame d\'Afrique', 'Autre', 'activites/1778014793_1_1.jpeg', '', NULL, 'effectif', 1, 1, '2026-05-05 20:59:53', '2026-08-03 14:42:24', 'relance-des-travaux-de-construction-du-bureau-diocesain-de-goma', 96),
(2, 'Session diocésaine de formation spirituelle 2026 des Responsables de la Croisade Eucharistique du Diocèse de Goma', 'Sous le thème :\n« Croisés, bâtissons une famille unie autour du Christ dans l’Eucharistie, à l’exemple du Bienheureux Floribert Bwana Chui Bin Kositi »,\nla Coordination diocésaine de la Croisade Eucharistique du Diocèse de Goma organise la Session diocésaine de formation spirituelle 2026 qui se tiendra du 13 au 17 août 2026 à la Paroisse Saint Joseph de Bobandana.\n\nCette grande rencontre spirituelle réunira les Responsables paroissiaux et décanaux autour des moments de prière, d’enseignement, de partage fraternel et de renforcement des capacités apostoliques afin de mieux accompagner les enfants et les jeunes dans la spiritualité eucharistique.\n\nLa Coordination diocésaine invite toutes les paroisses et doyennés à prendre part activement à cette session, véritable temps de ressourcement spirituel et de communion ecclésiale placé sous la protection de la Très Sainte Vierge Marie, Reine de la Croisade Eucharistique, et sous l’intercession du Bienheureux Floribert Bwana Chui Bin Kositi.\n\n« Dieu le veut ! Toujours plus, toujours mieux ! »', '2026-08-13', '07:00:00', '20:00:00', 'Bobandana du 13-08 au 17-08-2026', 'Session diocesaine', 'activites/1778518249_1_sessionCE.jpeg', 'activites/1778518249_2_sessionCE1.jpeg', NULL, 'effectif', 7, 7, '2026-05-11 16:50:49', '2026-08-03 14:42:24', 'session-diocesaine-de-formation-spirituelle-2026-des-responsables-de-la-croisade-eucharistique-du-diocese-de-goma', 106),
(3, 'Ahadi ya kupokelewa kama mwanamemba mpya wa C.E', 'Diocèse de Kasongo \nParoisse Saint Pierre de Kalima \nCroisade Eucharistique \n\nCroisé croisé!!\n\nNous croisés de la paroisse Saint Pierre de Kalima avons une immense joie de vous faire part à nos différentes activités culturelles et spirituelles qui sont prévues ce dimanche 14.06.2026 au sein d la paroisse.\nSachant que seuls nous ne pouvons rien, nous nous recommandons suffisamment dans vos prières pour que cette journée soit une réussite pour nous surtout que pour la première fois on va faire entendre les résonances de la croisade Eucharistique par sa première étape : KUPOKELEWA UPYA sûr de votre accompagnement, nous vous remercions d\'avance et vous invitons à venir célébrer avec nous cette grande fête \n\nCroisé un jour ! Croisé toujours et partout ✌️✌️✌️✌️', '2026-06-14', '08:00:00', '12:00:00', 'Paroisse Saint Pierre de Kalima', 'Aspiranant', 'activites/1779350652_1_WhatsApp Image 2026-05-21 at 09.54.51.jpeg', NULL, NULL, 'effectif', 8, 9, '2026-05-21 08:04:12', '2026-08-03 14:42:24', 'ahadi-ya-kupokelewa-kama-mwanamemba-mpya-wa-ce', 102);

-- --------------------------------------------------------

--
-- Structure de la table `biens`
--

CREATE TABLE `biens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `categorie_bien_id` bigint(20) UNSIGNED NOT NULL,
  `designation` varchar(191) NOT NULL,
  `reference` varchar(191) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `quantite` int(11) NOT NULL DEFAULT 1,
  `prix_unitaire` decimal(12,2) DEFAULT NULL,
  `etat` enum('neuf','bon','moyen','a_reparer','hors_service') NOT NULL DEFAULT 'bon',
  `localisation` varchar(191) DEFAULT NULL,
  `proprietaire_type` enum('bureau_diocesain','doyenne','paroisse') NOT NULL DEFAULT 'bureau_diocesain',
  `doyenne_id` bigint(20) UNSIGNED DEFAULT NULL,
  `paroisse_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date_acquisition` date DEFAULT NULL,
  `valeur_estimee` decimal(12,2) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `biens`
--

INSERT INTO `biens` (`id`, `categorie_bien_id`, `designation`, `reference`, `description`, `quantite`, `prix_unitaire`, `etat`, `localisation`, `proprietaire_type`, `doyenne_id`, `paroisse_id`, `date_acquisition`, `valeur_estimee`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'PIE X', 'kikwembe ya pie x', 'un formulaire ou on va entrer le divice id, pp id , secteur id, description,type_incident, et la possibilite de recuper les coordonnee geographique lat, long, puis enregistrer,... juste ces colones,... ca doit etre vite faite pas en fluter , juste une technologie capable de faire une petit application mobile de un formulaire et generer un apk', 10, 13.00, 'neuf', 'Goma', 'bureau_diocesain', NULL, NULL, '2026-05-03', 13.00, 1, '2026-05-03 16:28:29', '2026-07-11 15:09:11'),
(2, 2, 'morce', '009788', 'jkhjhkhjh', 60, 2.00, 'bon', 'goma', 'bureau_diocesain', NULL, NULL, '2026-07-11', 2.00, 1, '2026-07-11 14:44:39', '2026-07-11 14:44:39'),
(3, 1, 'NYOTa', '886786', 'tetteerer', 20, 13.00, 'bon', 'goma', 'bureau_diocesain', NULL, NULL, '2026-07-11', 13.00, 1, '2026-07-11 15:08:35', '2026-07-11 15:08:35');

-- --------------------------------------------------------

--
-- Structure de la table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(191) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('croisade-eucharistique-goma-cache-25fbd468e8ee4d4c58505aa2f1dd154e:timer', 'i:1779372688;', 1779372688),
('croisade-eucharistique-goma-cache-25fbd468e8ee4d4c58505aa2f1dd154e', 'i:1;', 1779372688),
('croisade-eucharistique-goma-cache-987b0f6a19776e97cafd4425ccd9c756:timer', 'i:1779432557;', 1779432557),
('croisade-eucharistique-goma-cache-987b0f6a19776e97cafd4425ccd9c756', 'i:1;', 1779432557),
('croisade-eucharistique-goma-cache-09f04c0d96ce29b1b0dbfcbbc62ddd57:timer', 'i:1779643241;', 1779643241),
('croisade-eucharistique-goma-cache-09f04c0d96ce29b1b0dbfcbbc62ddd57', 'i:1;', 1779643241),
('croisade-eucharistique-goma-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1782896806;', 1782896806),
('croisade-eucharistique-goma-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1782896806),
('croisade-eucharistique-goma-cache-422ef3f645c049ac9aa19aa52d5173a9:timer', 'i:1780553260;', 1780553260),
('croisade-eucharistique-goma-cache-422ef3f645c049ac9aa19aa52d5173a9', 'i:1;', 1780553260),
('croisade-eucharistique-goma-cache-1892f64d854a446616a8426da3d0c9b5:timer', 'i:1780826086;', 1780826086),
('croisade-eucharistique-goma-cache-1892f64d854a446616a8426da3d0c9b5', 'i:1;', 1780826086),
('croisade-eucharistique-goma-cache-86a1717912301d18fec5cf1cf15c1211:timer', 'i:1782553622;', 1782553622),
('croisade-eucharistique-goma-cache-86a1717912301d18fec5cf1cf15c1211', 'i:1;', 1782553622),
('croisade-eucharistique-goma-cache-29cc9edd810caf71826de8fe4e3d4337:timer', 'i:1782643229;', 1782643229),
('croisade-eucharistique-goma-cache-29cc9edd810caf71826de8fe4e3d4337', 'i:1;', 1782643229),
('croisade-eucharistique-goma-cache-02aa521ab0c2d91a6c295dc892584e36:timer', 'i:1782749969;', 1782749969),
('croisade-eucharistique-goma-cache-02aa521ab0c2d91a6c295dc892584e36', 'i:1;', 1782749969),
('croisade-eucharistique-goma-cache-21a2b6321efaff622875b3a1d4ca1ca6:timer', 'i:1782896724;', 1782896724),
('croisade-eucharistique-goma-cache-21a2b6321efaff622875b3a1d4ca1ca6', 'i:1;', 1782896724),
('croisade-eucharistique-goma-cache-68e60a6d0adb4c5f893130cf206fa371:timer', 'i:1783959301;', 1783959301),
('croisade-eucharistique-goma-cache-68e60a6d0adb4c5f893130cf206fa371', 'i:1;', 1783959301),
('croisade-eucharistique-goma-cache-229ebc569c471afcb119b1b94c50c629:timer', 'i:1783781808;', 1783781808),
('croisade-eucharistique-goma-cache-229ebc569c471afcb119b1b94c50c629', 'i:3;', 1783781808),
('croisade-eucharistique-goma-cache-ed5a0140ba9f586164aab77cfb96c9d5:timer', 'i:1783782123;', 1783782123),
('croisade-eucharistique-goma-cache-ed5a0140ba9f586164aab77cfb96c9d5', 'i:1;', 1783782123),
('croisade-eucharistique-goma-cache-5ff272d0ae356ac5aef8ffdb04fd321a:timer', 'i:1783959284;', 1783959284),
('croisade-eucharistique-goma-cache-5ff272d0ae356ac5aef8ffdb04fd321a', 'i:1;', 1783959284),
('croisade-eucharistique-goma-cache-gsikuli@virunga.org|102.223.209.3:timer', 'i:1783959284;', 1783959284),
('croisade-eucharistique-goma-cache-gsikuli@virunga.org|102.223.209.3', 'i:1;', 1783959284),
('croisade-eucharistique-goma-cache-78c080154768fffe49edcc8f537cd5d0:timer', 'i:1784662965;', 1784662965),
('croisade-eucharistique-goma-cache-78c080154768fffe49edcc8f537cd5d0', 'i:2;', 1784662965),
('croisade-eucharistique-goma-cache-eac8de5d9031efeb18f8eb9c2495569d:timer', 'i:1784911301;', 1784911301),
('croisade-eucharistique-goma-cache-eac8de5d9031efeb18f8eb9c2495569d', 'i:1;', 1784911301),
('croisade-eucharistique-goma-cache-fa491a0f9699c7ef62ca16e3c37320b2:timer', 'i:1785766654;', 1785766654),
('croisade-eucharistique-goma-cache-fa491a0f9699c7ef62ca16e3c37320b2', 'i:1;', 1785766654);

-- --------------------------------------------------------

--
-- Structure de la table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(191) NOT NULL,
  `owner` varchar(191) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categories_biens`
--

CREATE TABLE `categories_biens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `designation` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categories_biens`
--

INSERT INTO `categories_biens` (`id`, `designation`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Pagne', 'kikwembe YA  kundi', '2026-05-03 16:27:27', '2026-05-03 16:56:54'),
(2, 'morce', 'pour les chefs', '2026-07-11 14:43:17', '2026-07-11 14:43:17'),
(3, 'foulards', 'foulards', '2026-07-11 14:45:28', '2026-07-11 14:45:28');

-- --------------------------------------------------------

--
-- Structure de la table `commentaires`
--

CREATE TABLE `commentaires` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `nom` varchar(191) NOT NULL,
  `activiteprogramme_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `commentaires`
--

INSERT INTO `commentaires` (`id`, `content`, `nom`, `activiteprogramme_id`, `created_at`, `updated_at`) VALUES
(1, 'Félicitations chers croisés pour cette sortie eucharistique et plus spirituelle!\nQue Jésus-Eucharistie vous accompagne katika majitoleo yenu kwake katika eklezia takatifu!\nAvec le Christ, tout est possible!\n\nFélicien BUHENDWA, RMPP archidiocèse de BUKAVU', 'Félicien BUHENDWA ', 3, '2026-05-24 06:42:12', '2026-05-24 06:42:12');

-- --------------------------------------------------------

--
-- Structure de la table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `subject` varchar(191) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `message`, `created_at`, `updated_at`) VALUES
(1, 'KAMBALE SIKULY', 'graciersikuly@gmail.com', NULL, 'un formulaire ou on va entrer le divice id, pp id , secteur id, description,type_incident, et la possibilite de recuper les coordonnee geographique lat, long, puis enregistrer,... juste ces colones,... ca doit etre vite faite pas en fluter , juste une technologie capable de faire une petit application mobile de un formulaire et generer un apk', '2026-05-03 16:54:36', '2026-05-03 16:54:36');

-- --------------------------------------------------------

--
-- Structure de la table `countmembers`
--

CREATE TABLE `countmembers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `count_croisillons` int(11) NOT NULL,
  `count_feunouveau` int(11) NOT NULL,
  `count_cadets` int(11) NOT NULL,
  `count_equap` int(11) NOT NULL,
  `annee` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `countmembers`
--

INSERT INTO `countmembers` (`id`, `created_at`, `updated_at`, `count_croisillons`, `count_feunouveau`, `count_cadets`, `count_equap`, `annee`) VALUES
(1, '2025-10-11 07:13:31', '2026-07-11 14:27:57', 500, 600, 700, 400, 2026);

-- --------------------------------------------------------

--
-- Structure de la table `documents_electroniques`
--

CREATE TABLE `documents_electroniques` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom_fichier` varchar(191) NOT NULL,
  `motif` text DEFAULT NULL,
  `type_document` enum('dossier','plan_action','lettre','rapport','courriel','autre') NOT NULL DEFAULT 'autre',
  `proprietaire_type` enum('bureau_diocesain','doyenne','paroisse') NOT NULL DEFAULT 'bureau_diocesain',
  `doyenne_id` bigint(20) UNSIGNED DEFAULT NULL,
  `paroisse_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date_document` date DEFAULT NULL,
  `fichier` varchar(191) NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `documents_electroniques`
--

INSERT INTO `documents_electroniques` (`id`, `nom_fichier`, `motif`, `type_document`, `proprietaire_type`, `doyenne_id`, `paroisse_id`, `date_document`, `fichier`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'CALENDRIER DE THEME POUR LA FORMATION DE PROMESSE 2026', 'un formulaire ou on va entrer le divice id, pp id , secteur id, description,type_incident, et la possibilite de recuper les coordonnee geographique lat, long, puis enregistrer,... juste ces colones,... ca doit etre vite faite pas en fluter , juste une technologie capable de faire une petit application mobile de un formulaire et generer un apk', 'plan_action', 'bureau_diocesain', NULL, NULL, '2026-05-03', 'documents-electroniques/1777834580_CALENDRIER DIOCESAIN DES THEMES POUR LA PROMESSE-3-1.pdf', 1, '2026-05-03 16:56:20', '2026-05-03 16:56:20'),
(3, 'REFLÉTER AU MONDE CETTE JOIE D\'ADORER L\'EUCHARISTIE', 'Notre appellation, Croisade Eucharistique, est très significative sur le plan de notre spiritualité. Il s’agit d’une Croisade autour de l’Eucharistie. Il est toujours dit : « pas de Pâques sans Vendredi saint » ;  de même, il n’existe pas de croisé sans Jeudi saint, de messe sans prêtre...  Le Jeudi saint est pour la Croisade la source de l’Église catholique, car ce jour-là le Seigneur institua le sacrement de l’Eucharistie, signe visible de son amour immense pour nous, ainsi que le sacerdoce', 'dossier', 'doyenne', 2, NULL, '2026-05-09', 'documents-electroniques/1778320793_priere_d\'adoration_special_du_croisé.pdf', 1, '2026-05-09 09:59:53', '2026-05-09 09:59:53'),
(4, 'Sollicitation pour l’accueil de la Session diocésaine ', 'Sollicitation pour l’accueil de la Session diocésaine de formation spirituelle de Responsables de la Croisade Eucharistique', 'lettre', 'bureau_diocesain', NULL, NULL, '2026-05-12', 'documents-electroniques/1778597260_Lettre de sollicitation PAROISSE BOBANDANA-2 (1).pdf', 1, '2026-05-12 14:47:40', '2026-05-12 14:47:40'),
(8, 'Sollicitation des locaux de l\'Institut Lwanga de Bobandana pour l\'accueil de la Session diocésaine', 'Objet : Sollicitation des locaux de l\'Institut Lwanga de Bobandana pour l\'accueil de la Session diocésaine de formation spirituelle des responsables de la Croisade Eucharistique en Diocèse de Goma.', 'lettre', 'bureau_diocesain', NULL, NULL, '2026-06-28', 'documents-electroniques/1782643308_DIOCESE DE GOMA.docx', 1, '2026-06-28 10:41:48', '2026-06-28 10:41:48'),
(9, 'Dispositions logistiques pour la préparation de la Session diocésaine de formation spirituelle des Croisés', 'Dispositions logistiques pour la préparation de la Session diocésaine de formation spirituelle des Croisés.                                ', 'lettre', 'bureau_diocesain', NULL, NULL, '2026-06-28', 'documents-electroniques/1782643375_Dispositions logistiques de la Session diocesaine 2026 .docx', 1, '2026-06-28 10:42:55', '2026-06-28 10:42:55'),
(7, 'Priere dodecale CE', 'Le concept dodéca vient du Grec ancien et\ndésigne Douze. La prière est un instrument chrétien qui\nmet l’homme en relation parfaite avec Dieu son ami Fidel\nou son créateur. La Prière dodécale est en effet un moyen\nde communication avec Dieu en équipe de douze à\nl’instar des douze apôtres de Jésus. ', 'autre', 'bureau_diocesain', NULL, NULL, '2026-06-07', 'documents-electroniques/1780826100_Prière dodecale CE.pdf', 1, '2026-06-07 09:55:00', '2026-06-07 09:55:00'),
(10, 'Dispositions logistiques pour la préparation de la Session diocésaine de formation spirituelle des Croisés', 'Dispositions logistiques pour la préparation de la Session diocésaine de formation spirituelle des Croisés', 'lettre', 'bureau_diocesain', NULL, NULL, '2026-06-28', 'documents-electroniques/1782643399_Dispositions logistiques de la Session diocesaine 2026 -1.pdf', 1, '2026-06-28 10:43:19', '2026-06-28 10:43:19'),
(11, 'Feuille de Route mission pastorale à BOBANDANA CE 2026', 'Mission d’état des lieux à la Paroisse St Joseph de Bobandana \nDu 30 au 31 MAI 2026 (Durée : 2 jours effectifs)\n', 'autre', 'bureau_diocesain', NULL, NULL, NULL, 'documents-electroniques/1782643456_Feuille de Route mission pastorale à BOBANDANA CE 2026.docx', 1, '2026-06-28 10:44:16', '2026-06-28 10:44:16'),
(12, 'KATIKA SHULE YA UVUMILIVU NA USTAHIMILIVU : TUJENGE FAMILIA IMARA KATIKA KRISTU KWA MWANGA WA EUKARISTIA.', 'Familia ni msingi wa Elezia na jamii. Ndani ya familia ndipo maisha hupokelewa, imani hupandikizwa, na maadili ya Kikristu hupitishwa kutoka kizazi hadi kizazi. Hata hivyo, katika nyakati hizi tunazoshuhudia changamoto nyingi kama vile umaskini, migogoro ya kifamilia, ukosefu wa mawasiliano, athari za vita, pamoja na mabadiliko ya kijamii yanayoathiri uthabiti wa familia.', 'autre', 'bureau_diocesain', NULL, NULL, NULL, 'documents-electroniques/1782643503_KATIKA SHULE YA UVUMILIVU NA USTAHIMILIVU by John KABUYAYA.docx', 1, '2026-06-28 10:45:03', '2026-06-28 10:45:03'),
(13, 'Demande d’audience pour l’état des lieux en prélude à la session diocésaine de formation spirituelle des Croisés.', 'Demande d’audience pour l’état des lieux en prélude à la session diocésaine de formation spirituelle des Croisés.', 'lettre', 'bureau_diocesain', NULL, NULL, '2026-06-28', 'documents-electroniques/1782643537_LETTRE DE DEMANDE D\'AUDIENCE BOBANDANA.docx', 1, '2026-06-28 10:45:37', '2026-06-28 10:45:37'),
(14, 'Sollicitation des locaux de l\'Institut Lwanga de Bobandana pour l\'accueil de la Session diocésaine de formation spirituelle des responsables de la Croisade Eucharistique en Diocèse de Goma.', 'Sollicitation des locaux de l\'Institut Lwanga de Bobandana pour l\'accueil de la Session diocésaine de formation spirituelle des responsables de la Croisade Eucharistique en Diocèse de Goma.', 'lettre', 'bureau_diocesain', NULL, NULL, '2026-06-28', 'documents-electroniques/1782643580_Lettre de sollicitation de l\'Institut LWANGA CE.docx', 1, '2026-06-28 10:46:20', '2026-06-28 10:46:20'),
(15, 'Sollicitation des locaux de l\'Institut Lwanga de Bobandana pour l\'accueil de la Session diocésaine de formation spirituelle des responsables de la Croisade Eucharistique en Diocèse de Goma.', 'Sollicitation des locaux de l\'Institut Lwanga de Bobandana pour l\'accueil de la Session diocésaine de formation spirituelle des responsables de la Croisade Eucharistique en Diocèse de Goma.', 'lettre', 'bureau_diocesain', NULL, NULL, '2026-06-28', 'documents-electroniques/1782643599_Lettre de sollicitation de l\'Institut LWANGA CE-1.pdf', 1, '2026-06-28 10:46:39', '2026-06-28 10:46:39'),
(16, ' INVITATION à la Session diocésaine de formation spirituelle 2026.', ' INVITATION à la Session diocésaine de formation spirituelle 2026.', 'lettre', 'bureau_diocesain', NULL, NULL, '2026-06-28', 'documents-electroniques/1782643630_LETTRE D\'INVITATION SESSION 2026-1.pdf', 1, '2026-06-28 10:47:10', '2026-06-28 10:47:10'),
(17, 'LISTE DE PARTICIPANTS A LA SESSION DIOCESAINE 2026.', 'LISTE DE PARTICIPANTS A LA SESSION DIOCESAINE 2026.', 'rapport', 'bureau_diocesain', NULL, NULL, '2026-06-28', 'documents-electroniques/1782643660_LISTE DE PARTICIPANT SESION DIOC 2026.pdf', 1, '2026-06-28 10:47:40', '2026-06-28 10:47:40'),
(18, 'PROGRAMME DE LA SESSION DIOCESAINE 2026.', 'PROGRAMME DE LA SESSION DIOCESAINE 2026.', 'plan_action', 'bureau_diocesain', NULL, NULL, '2026-06-28', 'documents-electroniques/1782643758_PROGRAMME DE LA SESSION DIOC 2026.pdf', 1, '2026-06-28 10:49:18', '2026-06-28 10:49:18'),
(19, 'THEMATIQUES DELA SESSION DIOCESAINE 2026', 'Thème Central /Annuel : « Croisés, bâtissons une Famille unie autour du Christ dans l’Eucharistie, à l’exemple du Bienheureux\n Floribert', 'plan_action', 'bureau_diocesain', NULL, NULL, '2026-06-28', 'documents-electroniques/1782643806_THEMATIQUE SESSION DIOCESAINE 2026-1.pdf', 1, '2026-06-28 10:50:06', '2026-06-28 10:50:06'),
(20, 'Suspension momentanée des projets nécessitant des moyens financiers ', 'Il est suspendu, pour une durée momentanée à dater dès ce 01 Mai 2026, tous les projets paroissiaux et doyennés nécessitant des moyens financiers importants.  Cette mesure vise à mobiliser toutes les énergies et ressources disponibles vers le grand projet commun du groupe, à savoir : « La construction des bureaux diocésains de la Croisade Eucharistique », actuellement dans sa phase de mise en œuvre des travaux de dallage (plancher). ', 'lettre', 'bureau_diocesain', NULL, NULL, '2026-04-14', 'documents-electroniques/1782896748_CIRCULAIRE DIOCESAINE DE LA CE N°04.pdf', 1, '2026-07-01 09:05:48', '2026-07-01 09:05:48');

-- --------------------------------------------------------

--
-- Structure de la table `doyennes`
--

CREATE TABLE `doyennes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `designation` varchar(191) NOT NULL,
  `localisation` varchar(191) NOT NULL,
  `responsable` varchar(191) NOT NULL,
  `fonction` enum('zelateur','zelatrice') NOT NULL,
  `contact` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `doyennes`
--

INSERT INTO `doyennes` (`id`, `designation`, `localisation`, `responsable`, `fonction`, `contact`, `created_at`, `updated_at`) VALUES
(1, 'Doyenne de Goma I', 'Nordkivu/Ville de Goma', 'Kambale muangaza', 'zelateur', '243990378202', '2025-09-26 09:55:28', '2025-10-03 10:18:55'),
(2, 'Doyenne de Goma II', 'Nordkivu Goma', 'Laurent Bayala', 'zelateur', '0993140553', '2025-09-30 08:36:04', '2026-06-04 06:07:17'),
(3, 'Doyenne de Goma III', 'Nordkivu/Ville de Goma', 'Lucien Kavughe', 'zelateur', '+243 990 157 350', '2025-10-03 10:18:03', '2025-10-03 10:18:16'),
(4, 'Doyenne de Mweso', 'Nordkivu/Mweso', 'Laetitia Mbese', 'zelatrice', '243990378202', '2025-10-03 10:19:39', '2025-10-03 10:19:39'),
(7, 'Doyenne de Matanda', 'Masisi', 'Chef Lucie', 'zelateur', '990378202', '2026-05-11 16:43:24', '2026-05-11 16:43:24'),
(8, 'Doyenne de kasongo', 'Kasongo', 'Soeur Pascaline', 'zelatrice', '+243 978 653 891', '2026-05-21 08:02:40', '2026-05-21 08:02:40'),
(9, 'Doyenne de rutshuru', 'Nordkivu-rutshuru', 'Esperance', 'zelatrice', '0990378204', '2026-07-11 14:21:24', '2026-07-11 14:21:39');

-- --------------------------------------------------------

--
-- Structure de la table `emission_radio_marias`
--

CREATE TABLE `emission_radio_marias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `date_emission` date NOT NULL,
  `paroisse_id` bigint(20) UNSIGNED NOT NULL,
  `fichier_audio` varchar(191) NOT NULL,
  `statut` enum('brouillon','publie') NOT NULL DEFAULT 'publie',
  `nombre_ecoutes` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `nombre_jaimes` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `emission_radio_marias`
--

INSERT INTO `emission_radio_marias` (`id`, `titre`, `description`, `date_emission`, `paroisse_id`, `fichier_audio`, `statut`, `nombre_ecoutes`, `nombre_jaimes`, `created_at`, `updated_at`) VALUES
(1, 'Maabudu kwa mpenzi wa ukaristiya', 'Kupitiya mafundisho yale ,mwalimu alitowa fasiriyo kuhusu kwanini twaabudu, twaabudu nani, twapatanini kwa maabudu na hali ya mwenye kuabu.\nKwa mwisho alitiya mkazo kuhusu nafasi mpenzi wa ukaristia ana mpatiya yesu katika maisha yake.', '2026-05-04', 5, 'emissions-radio-maria/1777973322_croisade du_04_05_2026.mp3_converted_mp3.mp3', 'publie', 71, 0, '2026-05-05 09:28:42', '2026-05-12 17:00:04'),
(2, 'Ukaristiya fumbo la pasaka.', 'Ilikuwa ni kipindi l\'Adoration notre Devise kinacho shikiliwa na kundi la Croisade Eucharistique kila siku ya kwanza tangu 16h30 hadi 17h30.\n Kupitiya mada haya, \nMwalikwa wetu Gervais kabuyana asindikizwa na baba kandundao piya masika waliweza tutwangaziya kuhusu Ukaritya ka ma sacramenta inayokuwa kweli ndani mwili, damu, umunguna umutu wa bwana wetu yesu christu kwa sura ya mkate na divayi. \nMwalimu alitowa fundisho akiangaziwa na agano la kale piya agano jipya.\nHapa piya anakuja kutufasiriya sababu zilizo msukuma bwana wetu yesu kuweka ukaristiya takatifu.', '2026-04-13', 6, 'emissions-radio-maria/1777983274_13_04_2026_UKARISTIYA_FUMBO_LA_PASAKA.mp3_converted_mp3.mp3', 'publie', 7, 0, '2026-05-05 12:14:35', '2026-05-12 16:17:35'),
(3, 'La croisade Eucharistique dans son histoire', 'Dieu le veut !\n\nIci, nous sommes l’émission “L’Adoration, notre devise”, émission de la Croisade Eucharistique du Diocèse de Goma.**\n\nLe lundi 17 février 2026, nous avons reçu dans notre studio de Radio Maria RDC, émettant sur 107.6 FM, la paroisse Paroisse Notre-Dame du Mont Carmel autour du thème : **« La Croisade Eucharistique dans son histoire »**.\n\nAu cours de cette émission, nous avons d’abord compris qu’un groupe sans histoire est un groupe voué à la disparition. Ensuite, il a été démontré que l’histoire nous permet de connaître le passé, de mieux vivre le présent et d’entrevoir l’avenir.\n\nL’invité du jour a présenté de manière succincte l’histoire de la Croisade Eucharistique, depuis le Concile de Clermont de 1095 jusqu’à nos jours. Il a également expliqué le sens de la dénomination croisade, en partant de l’histoire de la Sainte Croix, retrouvée selon la tradition par Sainte Hélène, mère de l’empereur Constantin.\n\nL’émission a aussi retracé les différentes croisades de l’histoire, notamment celles organisées à l’appel du pape Urbain II. Ensuite, l’intervenant a évoqué l’Apostolat de la Prière, soutenu par le pape Pie IX, ainsi que la vision pastorale du pape Pie X, qui inspira la naissance de la Croisade Eucharistique.\n\nEnfin, il a été rappelé que cette œuvre spirituelle, portée par plusieurs prêtres et directeurs spirituels au fil du temps, conduisit à la création de la Croisade Eucharistique Saint Pie X, centrée sur l’adoration, la prière et la formation chrétienne des jeunes.\n\nDieu le veut !\n', '2026-02-17', 4, 'emissions-radio-maria/1778245805_CE_dans_son_ _histoire_converted_mp3.mp3', 'publie', 13, 0, '2026-05-08 13:10:08', '2026-05-19 10:52:37'),
(4, 'Maamkiyo na Bendera ya wapenzi wa ukaristiya', 'Siku ya leo, tariki 11/05/2026 kwenye redio ya mama, tulipokeya katika kipindi chetu kipendelevu: l\'adoration Notre Devise, Wapenzi wa ukaristiya wa parokiya St Esprit ambao walitutolea mada kuhusu: maamkiyo na Bendera ya wapenzi wa ukaristiya.\n\nKupitiya mada haya walituonesha samani ya maamkiyo, namna yakusalimiana katika kundiletu, maana ya vidole vinavyo tumiwa kwakusalimiyana, mfano wa salimiyo mbalimbali, na kwa mwisho walitutoleya mafasirio kuhusu bendera, sanamu na rangi katika bendera ya wapenzi wa ukaristiya.', '2026-05-11', 8, 'emissions-radio-maria/1778573820_CE_11_05_2025_Bendera_na_salimiyo_za_wa_croisé.mp3_converted_mp3.mp3', 'publie', 89, 0, '2026-05-12 08:17:01', '2026-07-11 14:08:46'),
(5, 'La Spiritualité de la CE et les regles Deontologique d\'un Engagé croisé.', 'L\'adoration!\nR/ Notre devise!\n\nNous avons l\'honneur de vous présenter  l\'emissi de ce lundi 18/05/2026 de la CE à la radio Maternelle. \nAux antenes de la Radio nous avons reçu les jeûnes Aspirents Croisés de la paroisse notre Dame du Mont carmel qui nous ont présenté le theme portant sur : la Spiritualité de la CE et les regles Deontologique d\'un Engagé croisé.\n\nL\'exposé de cette thématique a porté deux parties: la premiere partie a brossé succinctement la spiritualité du groupe et la seconde les regles deontologique du croisé Engagé. De primme à bord les invités nous nous ont rappelé qu\'est qualifier de Croisé toute personne ayant un engagement dans ce groupe. Ils nous invites tous donc surtout ceux la repondant aux critere de se faire inscrire à la formation en notifiant leurs responsables.ils ont en suite ŕevelé que la spiritualité du groupe repose sur les quatres actes spirituelle dont voici la teneur : la prière, la communion, l\'offrende et les activités Apostoliques notamment : SPA et BA\n\nBref que la spiritualité de la CE est centré sur l\'Eucharistie.\nIl a été  aussi rappelé la notion des regles deontologique a observé pour chaque catégorie d\'engager notamment : les Aspirants ,Feux Aspirants croisé, les apostolats, feux Apostolat croisé, les chevaliers et Vrais Soldats du Christ.', '2026-05-18', 4, 'emissions-radio-maria/1779176346_CE_du_18_05_2026.mp3_converted_mp3.mp3', 'publie', 67, 0, '2026-05-19 07:39:07', '2026-07-11 14:07:23');

-- --------------------------------------------------------

--
-- Structure de la table `emission_radio_maria_commentaires`
--

CREATE TABLE `emission_radio_maria_commentaires` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `emission_radio_maria_id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(191) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(191) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(191) NOT NULL,
  `name` varchar(191) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `membres`
--

CREATE TABLE `membres` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nomcomplet` varchar(191) NOT NULL,
  `section` varchar(191) NOT NULL,
  `sexe` enum('M','F') NOT NULL,
  `photo` varchar(191) DEFAULT NULL,
  `dateenregistrement` date DEFAULT NULL,
  `paroisse_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_08_26_091144_create_doyennes_table', 1),
(5, '2025_08_26_091158_create_paroisses_table', 1),
(6, '2025_08_26_091215_create_photo_videos_table', 1),
(7, '2025_08_26_093134_create_membres_table', 1),
(8, '2025_08_26_093150_create_activiteprogrammes_table', 2),
(9, '2025_08_26_094604_create_ressources_table', 2),
(10, '2025_08_26_094620_create_contacts_table', 2),
(11, '2025_08_26_094643_create_newsletters_table', 2),
(12, '2025_09_20_090915_create_rapportdoyennes_table', 2),
(13, '2025_09_20_093408_create_commentaires_table', 2),
(14, '2025_09_20_095943_add_two_factor_columns_to_users_table', 2),
(15, '2025_09_20_100032_create_personal_access_tokens_table', 2),
(16, '2025_09_20_132252_add_role_to_users', 3),
(17, '2025_09_20_132558_add_slug_to_activiteprogramme', 4),
(20, '2025_10_08_083731_add_column_to_activiteprogrammes', 7),
(19, '2025_10_03_115314_create_niamwezis_table', 6),
(21, '2025_10_08_105101_add_typeressource_to_ressources', 8),
(22, '2025_10_07_093546_create_countmembers_table', 9),
(23, '2026_05_03_000001_create_emission_radio_marias_table', 10),
(24, '2026_05_03_000002_update_user_roles_enum', 10),
(25, '2026_05_03_000003_update_user_roles_for_administration', 11),
(26, '2026_05_03_000004_create_documents_electroniques_table', 11),
(27, '2026_05_03_000005_create_categories_biens_table', 11),
(28, '2026_05_03_000006_create_biens_table', 11),
(29, '2026_05_03_000007_create_mouvements_financiers_table', 11),
(30, '2026_05_03_000008_add_prix_unitaire_to_biens_table', 12),
(31, '2026_05_03_000009_create_sliders_table', 12),
(32, '2026_05_05_000001_add_nombre_ecoutes_to_emission_radio_marias_table', 13),
(33, '2026_05_21_000001_make_optional_fields_for_paroisses_and_activites', 14),
(34, '2026_05_21_000002_add_nombre_vues_to_activiteprogrammes_table', 14),
(35, '2026_05_21_000003_add_likes_and_comments_to_emission_radio_marias', 15),
(36, '2026_05_21_000004_add_nombre_vues_to_ressources_table', 16),
(37, '2026_08_03_180000_update_paroisses_and_doyennes_member_counts', 17),
(38, '2026_08_03_180100_add_created_by_to_biens_table', 17);

-- --------------------------------------------------------

--
-- Structure de la table `mouvements_financiers`
--

CREATE TABLE `mouvements_financiers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('revenu','depense') NOT NULL,
  `designation` varchar(191) NOT NULL,
  `motif` text DEFAULT NULL,
  `montant` decimal(12,2) NOT NULL,
  `date_operation` date NOT NULL,
  `mode_paiement` enum('espece','mobile_money','banque','autre') NOT NULL DEFAULT 'espece',
  `reference` varchar(191) DEFAULT NULL,
  `piece_jointe` varchar(191) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `mouvements_financiers`
--

INSERT INTO `mouvements_financiers` (`id`, `type`, `designation`, `motif`, `montant`, `date_operation`, `mode_paiement`, `reference`, `piece_jointe`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'revenu', 'Vente de pagne pix', 'un formulaire ou on va entrer le divice id, pp id , secteur id, description,type_incident, et la possibilite de recuper les coordonnee geographique lat, long, puis enregistrer,... juste ces colones,... ca doit etre vite faite pas en fluter , juste une technologie capable de faire une petit application mobile de un formulaire et generer un apk', 250.00, '2026-05-03', 'espece', '', NULL, 1, '2026-05-03 16:58:00', '2026-05-03 16:58:00'),
(2, 'depense', 'Achat domaine ce', 'un formulaire ou on va entrer le divice id, pp id , secteur id, description,type_incident, et la possibilite de recuper les coordonnee geographique lat, long, puis enregistrer,... juste ces colones,... ca doit etre vite faite pas en fluter , juste une technologie capable de faire une petit application mobile de un formulaire et generer un apk', 50.00, '2026-05-03', 'espece', '', NULL, 1, '2026-05-03 16:58:44', '2026-05-03 16:58:44'),
(3, 'revenu', 'enmtre', 'vente', 90.00, '2026-07-11', 'espece', '98790', NULL, 1, '2026-07-11 14:51:30', '2026-07-11 14:51:30'),
(4, 'depense', 'trnasport', 'skhjhkhkyuyu', 40.00, '2026-07-11', 'espece', '', NULL, 1, '2026-07-11 14:52:15', '2026-07-11 14:52:15');

-- --------------------------------------------------------

--
-- Structure de la table `newsletters`
--

CREATE TABLE `newsletters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `niamwezis`
--

CREATE TABLE `niamwezis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `designation` varchar(191) NOT NULL,
  `mois` enum('janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre') NOT NULL,
  `statut` enum('actif','inactif') NOT NULL DEFAULT 'inactif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `niamwezis`
--

INSERT INTO `niamwezis` (`id`, `designation`, `mois`, `statut`, `created_at`, `updated_at`) VALUES
(1, 'Nita onesha mfano wangu mwema katika mwenendo wangu wote', 'janvier', 'inactif', '2025-10-07 06:57:08', '2025-10-07 07:06:02'),
(2, 'Nita kuwa mtii kama mtoto Yesu', 'février', 'inactif', '2025-10-07 06:59:22', '2025-10-07 06:59:22'),
(3, 'Nita ombea Baba, Mama na Ndugu zangu wote', 'mars', 'inactif', '2025-10-07 06:59:49', '2025-10-07 06:59:49'),
(4, 'Nitaombea Wakristu wa Parukia yangu wapate kukomonika vema wakati wa Pasaka', 'avril', 'inactif', '2025-10-07 07:01:32', '2025-10-07 07:01:32'),
(5, 'Nitaombea Wakristu wapate kumpenda na kumheshimu Mama Bikira Maria', 'mai', 'inactif', '2025-10-07 07:02:31', '2026-06-28 10:50:22'),
(6, 'Nitaomba Usafi wa Moyo kwa mimi na kwa wenzangu; tena nitaombea Wakristu wote', 'juin', 'inactif', '2025-10-07 07:03:19', '2026-07-09 12:56:24'),
(7, 'Nitaombea Wakristu na wasioifanya Takatifu siku ya Mungu.', 'juillet', 'actif', '2025-10-07 07:07:34', '2026-07-11 14:25:58'),
(8, 'Nitaombea wa Seminariste na Watawa wote.', 'août', 'inactif', '2025-10-07 07:08:02', '2025-10-07 14:04:42'),
(9, 'Nitaombea Maaskofu, Mapadri na Waalimu wote.', 'septembre', 'inactif', '2025-10-07 07:08:17', '2025-10-07 14:03:35'),
(10, 'Nitasaidia kwa kazi kubwa ya mwenezowadini, kwa sala na kwa mali.', 'octobre', 'inactif', '2025-10-07 07:08:39', '2025-10-11 10:40:28'),
(11, 'Nitaombea Marehemu wote.', 'novembre', 'inactif', '2025-10-07 07:08:50', '2025-10-11 10:40:27'),
(12, 'Nitaombea wa Maskini na kuwasaidia.', 'décembre', 'inactif', '2025-10-07 07:09:05', '2025-10-07 07:09:05');

-- --------------------------------------------------------

--
-- Structure de la table `paroisses`
--

CREATE TABLE `paroisses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `designation` varchar(191) NOT NULL,
  `localisation` varchar(191) NOT NULL,
  `longitude` varchar(191) DEFAULT NULL,
  `latitude` varchar(191) DEFAULT NULL,
  `responsable` varchar(191) DEFAULT NULL,
  `fonction` enum('zelateur','zelatrice') DEFAULT NULL,
  `contact` varchar(191) DEFAULT NULL,
  `count_croisillons` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `count_feunouveau` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `count_cadets` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `count_equap` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `doyenne_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `paroisses`
--
-- Note: l'ancien nombreaproximatifmembre a ete repartis proportionnellement
-- selon les stats globales countmembers 2026 (500/600/700/400).
--

INSERT INTO `paroisses` (`id`, `designation`, `localisation`, `longitude`, `latitude`, `responsable`, `fonction`, `contact`, `count_croisillons`, `count_feunouveau`, `count_cadets`, `count_equap`, `doyenne_id`, `created_at`, `updated_at`) VALUES
(1, 'Notre Dame d\'Afrique', 'Nordkivu/Ville de Goma', '29,4953', '-1,3945', 'Christelle', 'zelatrice', '243990378202', 182, 218, 255, 145, 1, '2025-10-06 09:57:33', '2025-10-06 09:57:33'),
(4, 'Notre Dame du mont Carmel', 'Nordkivu/Ville de Goma', '29,4953', '-1,3945', 'Laurent Bayala', 'zelateur', '243990378204', 182, 218, 255, 145, 2, '2025-10-08 06:24:48', '2025-10-08 06:24:48'),
(5, 'Saint Joseph  cathedrale', 'Goma', NULL, NULL, 'Chef Lucie', 'zelateur', '+243 974 382 509', 114, 136, 159, 91, 1, '2026-05-05 07:26:09', '2026-05-05 07:26:09'),
(6, 'Emmanuel/Shaba', 'Goma', NULL, NULL, 'Chef Gervais', 'zelateur', '990378202', 114, 136, 159, 91, 3, '2026-05-05 12:12:46', '2026-05-05 12:12:46'),
(7, 'Saint Joseph  Bobandana', 'Bobandana', NULL, NULL, 'Chef Lucie', 'zelatrice', '990378201', 23, 27, 32, 18, 7, '2026-05-11 16:44:12', '2026-05-11 16:44:12'),
(8, 'Saint Esprit', 'Goma', NULL, NULL, 'Bruno', 'zelateur', '990378202', 45, 55, 64, 36, 2, '2026-05-12 08:14:11', '2026-05-12 08:14:11'),
(9, 'Saint Pierre de Kalima ', 'Kalima ', NULL, NULL, 'Soeur Pascaline', 'zelatrice', 'Saint Pierre de Kalima ', 23, 27, 32, 18, 8, '2026-05-21 08:03:17', '2026-05-21 08:03:17');

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('graciersikuly@gmail.com', '$2y$12$E6NTPSFkM3jEXQ7OFfXBCepXQHi6FrV8sU6MjOBxXMnbCDgIrUUtW', '2025-09-20 08:32:03');

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(191) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `photo_videos`
--

CREATE TABLE `photo_videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `designation` varchar(191) NOT NULL,
  `liens` varchar(191) NOT NULL,
  `doyenne_id` bigint(20) UNSIGNED NOT NULL,
  `paroisse_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `rapportdoyennes`
--

CREATE TABLE `rapportdoyennes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `designation` varchar(191) NOT NULL,
  `annee` varchar(191) NOT NULL,
  `dateenvoi` date NOT NULL,
  `lienfichier` varchar(191) NOT NULL,
  `envoyer_par` varchar(191) NOT NULL,
  `doyenne_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `ressources`
--

CREATE TABLE `ressources` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(191) NOT NULL,
  `description` text NOT NULL,
  `typeressource` enum('Theme','Hymne et chant','Collection theme','Collection livre','Radio maria','Autre') NOT NULL,
  `file` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `formatressource` enum('video','audio','pdf','image') DEFAULT NULL,
  `nombre_vues` bigint(20) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `ressources`
--

INSERT INTO `ressources` (`id`, `titre`, `description`, `typeressource`, `file`, `created_at`, `updated_at`, `formatressource`, `nombre_vues`) VALUES
(1, 'MON PETIT MOIS DE MARIE 2026', 'Le fichier « Mon petit mois de Marie 2026 » est un petit livret chrétien et éducatif consacré à la Vierge Marie, probablement destiné aux enfants ou aux familles catholiques pendant le mois de mai (traditionnellement dédié à Marie).\nL’idée générale du document est :\n\nencourager la prière mariale (comme le Je vous salue Marie) ;\nproposer des activités simples et créatives pour enfants ;\ntransmettre des valeurs chrétiennes de manière douce et illustrée ;\naccompagner la méditation et la dévotion à Marie avec des textes, dessins et bricolages.\n\nLe style du livret est très visuel, calme et pédagogique, avec :\n\ndes illustrations colorées ;\ndes prières ;\ndes activités manuelles ;\nune ambiance spirituelle et familiale.', 'Collection livre', 'ressources/1778157939_MON PETIT MOIS DE MARIE 2026 (BD).pdf', '2026-05-07 12:45:39', '2026-05-07 12:45:39', 'pdf', 0),
(2, 'REFLÉTER AU MONDE CETTE JOIE D\'ADORER L\'EUCHARISTIE', 'Notre appellation, Croisade Eucharistique, est très significative sur le plan de notre spiritualité. Il s’agit d’une Croisade autour de l’Eucharistie. Il est toujours dit : « pas de Pâques sans Vendredi saint » ;  de même, il n’existe pas de croisé sans Jeudi saint, de messe sans prêtre...  Le Jeudi saint est pour la Croisade la source de l’Église catholique, car ce jour-là le Seigneur institua le sacrement de l’Eucharistie, signe visible de son amour immense pour nous, ainsi que le sacerdoce', 'Collection livre', 'ressources/1778320619_priere_d\'adoration_special_du_croisé.pdf', '2026-05-09 09:56:59', '2026-07-13 16:13:26', 'pdf', 4),
(3, 'Programme de l’ émission l’Adoration Notre Devise à la Radio Maria RDC/Goma  ', 'L\'Adoration, Notre Devise » est une émission spirituelle de la Croisade Eucharistique du Diocèse de Goma, diffusée sur Radio Maria RDC/Goma. Elle a pour mission de faire grandir l\'amour de l\'Eucharistie à travers des enseignements, des moments de prière, des témoignages et des méditations, afin d\'encourager les fidèles à vivre pleinement leur foi selon la devise de la Croisade : « Prie, communie, sacrifie-toi, sois apôtre. » Cette émission est une invitation à rencontrer le Christ présent dans le Saint-Sacrement et à devenir témoin de son amour dans la vie quotidienne', 'Radio maria', 'ressources/1782750026_EMISSIONS L\'ADORATION NOTRE DEVISE Relu.pdf', '2026-06-29 16:20:26', '2026-07-08 10:45:43', 'pdf', 1);

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(191) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('dv6VTg42tGN1vhmFdNTJqrsDYpO9VLX6sKvHU36O', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/146.0.3856.109', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicUxoODN6cmZrTUhqaGZ5UjhiWG1HcHQzY1ZvZXc5RVNvMTZBYWlURiI7czoxNzoiYWN0aXZpdHlfdmlld2VkXzEiO2I6MTtzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoxMTc6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvZGV0YWlsLWFjdGl2aXRlL3JlbGFuY2UtZGVzLXRyYXZhdXgtZGUtY29uc3RydWN0aW9uLWR1LWJ1cmVhdS1kaW9jZXNhaW4tZGUtZ29tYSI7czo1OiJyb3V0ZSI7czoxNDoiZGV0YWlsYWN0aXZpdGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1785768144),
('UrZntho0Ms7N1CdGNB8785x3sAaZ5BQdDDTW2Pj0', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:149.0) Gecko/20100101 Firefox/149.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieFBRUjNsaDNTdnpkeVpsY3ZwT3BHaUljUTNhRlpQeW1iUmxSaFVVaSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvbm9zLWRveWVubmUvNyI7czo1OiJyb3V0ZSI7czoxMzoiZG95ZW5uZXMuc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785768145),
('bcDO8ACz5AGzeZj2VA2QN5BPro72xswlJ3mwVIyN', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVEVSTTlXWjN4MWg4WmtJZm1MRXppRzhOeEZaTDFBRnlkUk9VdTFtNiI7czoxNzoiYWN0aXZpdHlfdmlld2VkXzIiO2I6MTtzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoxNjc6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvZGV0YWlsLWFjdGl2aXRlL3Nlc3Npb24tZGlvY2VzYWluZS1kZS1mb3JtYXRpb24tc3Bpcml0dWVsbGUtMjAyNi1kZXMtcmVzcG9uc2FibGVzLWRlLWxhLWNyb2lzYWRlLWV1Y2hhcmlzdGlxdWUtZHUtZGlvY2VzZS1kZS1nb21hIjtzOjU6InJvdXRlIjtzOjE0OiJkZXRhaWxhY3Rpdml0ZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785768144),
('JMggBegMYkOuceQoT5q91Eza5AaWcblLFsdkURW8', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTTRJN2F1RHo4WlRBUjNNSTRNQmt2VHBFVGwzOHluSUM3N3BMSmRkaiI7czoxNzoiYWN0aXZpdHlfdmlld2VkXzMiO2I6MTtzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoxMDA6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvZGV0YWlsLWFjdGl2aXRlL2FoYWRpLXlhLWt1cG9rZWxld2Eta2FtYS1td2FuYW1lbWJhLW1weWEtd2EtY2UiO3M6NToicm91dGUiO3M6MTQ6ImRldGFpbGFjdGl2aXRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1785768144),
('nI3o8HmX0IUtyrxNrkhbqS9AllFJqkstHJHTjHie', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ3RKQ1EybDlteGlXOTNiYm92ZWtPb2IwcXV4Q3o2Q0RtaU5WN0ZlSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTg6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvbm90cmUtZ2FsbGVyaWUtcGhvdG8iO3M6NToicm91dGUiO3M6MTM6ImdhbGxlcmllcGhvdG8iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1785768144),
('TAPhb696U8TPuBz6xJ4bLveaFROkOUOBoEiyDDu2', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiajdEaFRBM09kWGxNa2tSamRDRVF6cXRYRmtWUXptZHYzc24zaGRDbyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvbm9zLWFjdGl2aXRlcyI7czo1OiJyb3V0ZSI7czo5OiJhY3Rpdml0ZXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1785768144),
('C8caGnLiAWpnr8kkOj63eovzmqARgL1zAu5JrYlu', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:149.0) Gecko/20100101 Firefox/149.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ1gySmF0ZmM1c1plUW1BRXpCNEpsTU1lS1lyWXVhOXlwUTdUZjZ1byI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTk6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvZW1pc3Npb25zLXJhZGlvLW1hcmlhIjtzOjU6InJvdXRlIjtzOjMwOiJlbWlzc2lvbnMucmFkaW8tbWFyaWEuZnJvbnRlbmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1785768143),
('nwiSmTuc2aJCK4Vm4I9Z97bhS6MkFlpQANDeQTLS', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/146.0.3856.109', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSUJBRUdqa1hjY3BGQmxIbFJTSXgwSWdiYlprellkOEhQbDlaMnd1cyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvYWNjZXVpbCI7czo1OiJyb3V0ZSI7czo3OiJhY2NldWlsIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1785768143),
('coCryhXPGSF2JjkpRTlVzfe5o8uiLd5Pc9j9kIov', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRnlwQU9FQXBOQzZyemRoS3ZBdnpOOW9YbExMMnFsTWNZd081TTNXVyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTI6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvbm9zLXJlc3NvdXJjZXMiO3M6NToicm91dGUiO3M6MTA6InJlc3NvdXJjZXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1785768143),
('w4ZpzhwVsmKr1m3gNNgoQUithlsALnuW4fZu0y7L', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMVdSYUVKSXZmRUFra1l5MVNIRHloN3l3MWlTcFUxZWpQWkxoSEt2SyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvbm9zLWRveWVubmUiO3M6NToicm91dGUiO3M6ODoiZG95ZW5uZXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1785768143),
('BON0ISOEAqyHGj6LHqaq5yUkqXxGWX4Ktr5Ibmdm', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 15_7_5) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.0 Safari/605.1.15', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVFp4WEZxN0xRa1hBN1R4ZE5ZeE9oRE1xQlltVEd5Nkg1UU1PSHNtdCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvY29udGFjdCI7czo1OiJyb3V0ZSI7czo3OiJjb250YWN0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1785768143),
('Cg0jLy67obgMiwVS7OvhsraYqI8Arw0KewLzsPWo', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/146.0.3856.109', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTkF5TlFVMWVTdTk3TnFCSUE0aVlta2FjTXVpZU05RWVBajRaeFpBQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTM6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvYXByb3Bvcy1kZS1ub3VzIjtzOjU6InJvdXRlIjtzOjc6ImFib3V0dXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1785768143),
('DycOEAPgpYpEqW0CBEfU0Sc5BG5N3yr3ZnofgO5J', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicENVRElCRW1kb3RIUVdCVFZXZ2JiUEJTZ0ZZYk5jbWEzT1ZydlV6aSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvYWNjZXVpbCI7czo1OiJyb3V0ZSI7czo3OiJhY2NldWlsIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1785768142),
('V7bDvj9nxPsF0DyU4Hod5Dvb4jEFGkBF7a0QQBhS', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 15_7_5) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.0 Safari/605.1.15', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQUlaWHVHWHhRQlc5WmpHenNWeDdXemFuSEJEMEc0T2VzY1VDYWZVVCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1785768143),
('CB9rFbCuP0z7AAKUo90MQNYFTnA0edu01O3nScVV', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWEltMUNUblNtUkFmZW5jUTdyOUluQUxVb3R2M0ZMUmlIemhnWUpIciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmciO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785768141),
('rTeF4eHvIXmM4XjKNKI7qmJjikNlUeuj0E7UebDk', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/146.0.3856.109', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiS2R0V1lTbjFya3hVMUMxYWxmaHJUeHBWMzJ3MlZiaXFJTDZXcUNVWCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1785768141),
('ubDgXWHb0bVh2wXb2I0JSBuI7HnwQE7LZLnGemK4', 1, '2605:59c0:9f3:b610:74eb:f73:6953:c31d', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiU1cxQmd3MnhkTDhVMWJlMmRjSzlFcmVyRlR4djRNVzRTMDdBQWNUMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDc6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjk6ImRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoyMToicGFzc3dvcmRfaGFzaF9zYW5jdHVtIjtzOjY0OiJlOGNkY2VmN2I0NTU4YzJhMjJjNWJkYWU5YTliYWNjNzRhNTE2YTI1OTE3NTgwNmRkOGQ1MTMwYWU0MDQ1ZTQ0Ijt9', 1785766595),
('zDeHXTvNlFh1PmpqcgweUPXGlnxpij4QZSwjSwqc', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:149.0) Gecko/20100101 Firefox/149.0', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiNFlra1pZWUxDbzFnNk40WndrNUVYQWFXWHNrcnV4WGJ5cjV2SEQxdiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1785768141),
('LnXfheJhwki1UP0bOg0HP1aBxak5PPIA0TZgZC7k', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:149.0) Gecko/20100101 Firefox/149.0', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiRldhT1lRNWtsdWRrc1hOa0xDamNrZ0lHSVNTeUZVVkdBM1pNbGMyZSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1785768140),
('JQPnDk7TsbhuSMtCH03fsfhUugrFysEUkvSgx1e0', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/146.0.3856.109', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiUWYyUURXaldIR2RiSWFENlQ1dkp4YW52TldWelBsSmdBQWxPMDZwbSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1785768140),
('BjcK60RsuH4YypuFZRNZef0aa2WxHhsZYFwDXWGb', NULL, '34.138.164.198', 'Mozilla/5.0 (compatible; CMS-Checker/1.0; +https://example.com)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaTlnUXk4MTRYazUwblRVeFBJelA3aVFvN0FzS1d1dVcyWFJ5TzBLViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmciO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785763260),
('AftS9K6s1SxRbX0ONX2uvVvKRMmVBcoEg5NCFNwC', NULL, '34.138.164.198', 'Mozilla/5.0 (compatible; CMS-Checker/1.0; +https://example.com)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSEQ3aE90YUk5Q0V2cXpRcjJzNkhwakZLazh4dmVyTnpVc1p3cFJxTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvYWNjZXVpbCI7czo1OiJyb3V0ZSI7czo3OiJhY2NldWlsIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1785763260),
('CyoeejoAznkU0lVOZlPmapCYTl2tnDzSWCzTmGJ1', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 15_7_5) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.0 Safari/605.1.15', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWWh2MFA1eDQwQ0hCelVTZmNNTldGZldDYlBBam8wektPelFWZGg0QyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvbm9zLWRveWVubmUvOCI7czo1OiJyb3V0ZSI7czoxMzoiZG95ZW5uZXMuc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785768145),
('7iArpTnHUoBPfaVAhtrlP3q3IAH6i1gGpuTVWfwP', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 15.7; rv:149.0) Gecko/20100101 Firefox/149.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS1FOTmtLcUhVUUdzYkxtSjFZbXVrTW9jcWdUcWxsekxRRm9QNkdLZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvbm9zLWRveWVubmUvMyI7czo1OiJyb3V0ZSI7czoxMzoiZG95ZW5uZXMuc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785768145),
('CHVjVzhsK3eNSH5OvlC18ea4tZ6N9uxEL59x2mcw', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS2ZkYzJkQklrR25VcXc0d2FPWDFxTDM5UTRtRHVZZ1pnMzFZeHhFTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvbm9zLWRveWVubmUvNCI7czo1OiJyb3V0ZSI7czoxMzoiZG95ZW5uZXMuc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785768145),
('NMVlsRteuAcqLITmtIyRhO9ILuyASDhbCYVA0cHc', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/146.0.3856.109', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMTlBZm5xQnFEQzdpbVdua1Q4dlpMZW5xUkxqaGF5bWJqc0c4YWZxWiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmciO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785768145),
('d6vopTc41csNqaDJUjhKxmAgYehmJgnBeTdJXJjY', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/146.0.3856.109', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMEVDUVJEYUFSOEhnYkdXNFhRR0paaFdraURTekR4b014VUp0RHlUQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvbm9zLWRveWVubmUvMiI7czo1OiJyb3V0ZSI7czoxMzoiZG95ZW5uZXMuc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785768145),
('5rge1AB5NWHaraSOrAN1G5IEAVVhlwKcZZmog24B', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSUNYeXFJbE5ZcG5KV3NmbVMyZGxsYjhVMzZZZ0lZakhFQjlpN3drMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvbm9zLWRveWVubmUvMSI7czo1OiJyb3V0ZSI7czoxMzoiZG95ZW5uZXMuc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785768145),
('MaF2upFXBgOUveXKj1FlXQP0024y7oV9COCLciwZ', NULL, '2a0b:8bc0:2:3bb6::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/146.0.3856.109', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia29TQ1EzMEFNYVlUT1pPeFFkQkJyV21oTGhZOWFMeTBMeDdBTURYYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvYWNjZXVpbCI7czo1OiJyb3V0ZSI7czo3OiJhY2NldWlsIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1785768146),
('pXiMVNmpMsUOQBndYWgqu5T08hOjn4MJ8FiNsHCk', NULL, '34.181.195.31', 'Mozilla/5.0 (compatible; CMS-Checker/1.0; +https://example.com)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRXlXMndsU0tKYWJoYWhSVnVhenZhTHJDRjQ2R2l1VlAwVFg5bFV2UyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmciO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785768234),
('fWptuLqpQOtVEYu1VyOUO4EOf3aymH5GrAt8dchO', NULL, '34.181.195.31', 'Mozilla/5.0 (compatible; CMS-Checker/1.0; +https://example.com)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNVREenRLZlJYNkI4YnI0RDBpS3R1QUtLRnNIQlhJcmc0T1U5MzRNeiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvYWNjZXVpbCI7czo1OiJyb3V0ZSI7czo3OiJhY2NldWlsIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1785768235),
('gtTxNQR8TzfxfwTi4BQt4d9wpwns1NZJWWuUZSOn', NULL, '2605:59c0:9f3:b610:74eb:f73:6953:c31d', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT3dpdmxON2FLWmJSRmJESWJhUmlSeHBQbWxrQktkaG1qTHRmY25rMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvYWNjZXVpbCI7czo1OiJyb3V0ZSI7czo3OiJhY2NldWlsIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1785771858),
('fbequgSq0Dsz6Zez8phsI4beKy3CeQkhwzSG8KVa', NULL, '45.157.112.169', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYndRVkhjUWNqM05wcFVSdjdrZ1M4WXIwTXhCZXFJbm94enhFazVlWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmciO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1785773151),
('CAmOXZYPdcraoStIjWZ1CrAi9vhQ9wcGjvNycnl9', NULL, '45.157.112.169', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidkI5cUtKZFg2dGgwOEkyUG5jWXpubDVkYkFaalVoR1AySXphekh4ViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vY3JvaXNhZGV1Y2hhcmlzdGlxdWVkZ29tYS5vcmcvYWNjZXVpbCI7czo1OiJyb3V0ZSI7czo3OiJhY2NldWlsIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1785773152);

-- --------------------------------------------------------

--
-- Structure de la table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(191) NOT NULL,
  `sous_titre` varchar(191) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(191) NOT NULL,
  `bouton_texte` varchar(191) DEFAULT NULL,
  `bouton_lien` varchar(191) DEFAULT NULL,
  `bouton_secondaire_texte` varchar(191) DEFAULT NULL,
  `bouton_secondaire_lien` varchar(191) DEFAULT NULL,
  `ordre` int(11) NOT NULL DEFAULT 1,
  `statut` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `sliders`
--

INSERT INTO `sliders` (`id`, `titre`, `sous_titre`, `description`, `image`, `bouton_texte`, `bouton_lien`, `bouton_secondaire_texte`, `bouton_secondaire_lien`, `ordre`, `statut`, `created_at`, `updated_at`) VALUES
(1, 'Notre devise', 'L\'adoration', 'Prie, communie, sacrifie-toi, sois apotre', 'sliders/seed-hero-bg-3.jpg', 'Ressources', '/nos-ressources', 'Rejoindre la croisade eucharistique', '/contact', 1, 'actif', '2026-05-03 16:51:14', '2026-05-03 16:51:14'),
(2, 'Rien n\'est impossible', 'Avec le Christ!!!', 'Une journee sans messe est une journee sans soleil', 'sliders/seed-hero-bg-4.jpg', 'Ressources', '/nos-ressources', 'Rejoindre la croisade eucharistique', '/contact', 2, 'actif', '2026-05-03 16:51:14', '2026-05-03 16:51:14');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `role` enum('user','admin','activites_ressources','radio_maria','manager_donnees','secretariat','zelateur','tresorerie') NOT NULL DEFAULT 'admin',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`) VALUES
(1, 'gracieux', 'graciersikuly@gmail.com', 'admin', NULL, '$2y$12$FdMbuHLcc9GyfwuknyrWjuY7olDIOcRHeqi8TRiG55/AHM6EdTTmG', NULL, NULL, NULL, 'LaasEpUdCIsdzD33jaHPeUQBD5W2T9HFpRONpnDQgDNqHOm1tWCFm9KYjAUx', NULL, NULL, '2025-09-20 08:31:47', '2025-09-20 08:31:47'),
(2, 'Administrateur', 'admin@example.com', 'admin', '2026-05-03 16:51:13', '$2y$12$8mU07a2U3Nr8oGVSg6LQ8ubq4erQeqds69VtL5uofTJfuEZ8lC9Xu', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-03 16:12:30', '2026-05-03 16:51:13'),
(3, 'Charge Activites et Ressources', 'activites@example.com', 'activites_ressources', '2026-05-03 16:51:13', '$2y$12$31T3GcNhxqHQ8rRXTy5gg.7F.dArkM6P5GMMOTfygYqS.Q6qxScOG', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-03 16:12:31', '2026-05-03 16:51:13'),
(4, 'Charge Radio Maria', 'radio@example.com', 'radio_maria', '2026-05-03 16:51:13', '$2y$12$fVyvY8YNnSvhEEmTvCStAOFGY3go4JPtqyIAv57U.wFVzchDT7bWO', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-03 16:12:31', '2026-05-03 16:51:14'),
(5, 'Gestionnaire Donnees', 'donnees@example.com', 'manager_donnees', '2026-05-03 16:51:14', '$2y$12$25qvizASwdwCA2QFaTRscODMv8hfz8e3KMhsJbaPCdAF2TvZjF4K6', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-03 16:12:31', '2026-07-11 14:59:46'),
(6, 'Secretariat', 'secretariat@example.com', 'secretariat', '2026-05-03 16:51:14', '$2y$12$CPyR1oc.33qygr8KBabGfeS/H4tRFF343X1Fl5lUTX4qiLo0Mlyva', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-03 16:26:19', '2026-05-03 16:51:14'),
(7, 'Zelateur', 'zelateur@example.com', 'zelateur', '2026-05-03 16:51:14', '$2y$12$wmPzZd9VyJEz7rlr3BYfaO0rZS0AaNlmNPYbMipSeNdD0pGVauL7m', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-03 16:26:19', '2026-05-03 16:51:14'),
(8, 'Tresorerie', 'tresorerie@example.com', 'tresorerie', '2026-05-03 16:51:14', '$2y$12$0VdFadeovGUYOmyDDc9HV.de9zpjNQ5fpaUF8gL51VVObivLg5g/u', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-03 16:26:20', '2026-07-11 14:56:26');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `activiteprogrammes`
--
ALTER TABLE `activiteprogrammes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `activiteprogrammes_slug_unique` (`slug`),
  ADD KEY `activiteprogrammes_doyenne_id_foreign` (`doyenne_id`),
  ADD KEY `activiteprogrammes_paroisse_id_foreign` (`paroisse_id`);

--
-- Index pour la table `biens`
--
ALTER TABLE `biens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biens_categorie_bien_id_foreign` (`categorie_bien_id`),
  ADD KEY `biens_doyenne_id_foreign` (`doyenne_id`),
  ADD KEY `biens_paroisse_id_foreign` (`paroisse_id`),
  ADD KEY `biens_created_by_foreign` (`created_by`);

--
-- Index pour la table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Index pour la table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Index pour la table `categories_biens`
--
ALTER TABLE `categories_biens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_biens_designation_unique` (`designation`);

--
-- Index pour la table `commentaires`
--
ALTER TABLE `commentaires`
  ADD PRIMARY KEY (`id`),
  ADD KEY `commentaires_activiteprogramme_id_foreign` (`activiteprogramme_id`);

--
-- Index pour la table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `countmembers`
--
ALTER TABLE `countmembers`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `documents_electroniques`
--
ALTER TABLE `documents_electroniques`
  ADD PRIMARY KEY (`id`),
  ADD KEY `documents_electroniques_doyenne_id_foreign` (`doyenne_id`),
  ADD KEY `documents_electroniques_paroisse_id_foreign` (`paroisse_id`),
  ADD KEY `documents_electroniques_created_by_foreign` (`created_by`);

--
-- Index pour la table `doyennes`
--
ALTER TABLE `doyennes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `emission_radio_marias`
--
ALTER TABLE `emission_radio_marias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `emission_radio_marias_paroisse_id_foreign` (`paroisse_id`);

--
-- Index pour la table `emission_radio_maria_commentaires`
--
ALTER TABLE `emission_radio_maria_commentaires`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ermc_emission_fk` (`emission_radio_maria_id`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Index pour la table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `membres`
--
ALTER TABLE `membres`
  ADD PRIMARY KEY (`id`),
  ADD KEY `membres_paroisse_id_foreign` (`paroisse_id`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `mouvements_financiers`
--
ALTER TABLE `mouvements_financiers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mouvements_financiers_created_by_foreign` (`created_by`);

--
-- Index pour la table `newsletters`
--
ALTER TABLE `newsletters`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `niamwezis`
--
ALTER TABLE `niamwezis`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `paroisses`
--
ALTER TABLE `paroisses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paroisses_doyenne_id_foreign` (`doyenne_id`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Index pour la table `photo_videos`
--
ALTER TABLE `photo_videos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `photo_videos_doyenne_id_foreign` (`doyenne_id`),
  ADD KEY `photo_videos_paroisse_id_foreign` (`paroisse_id`);

--
-- Index pour la table `rapportdoyennes`
--
ALTER TABLE `rapportdoyennes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rapportdoyennes_doyenne_id_foreign` (`doyenne_id`);

--
-- Index pour la table `ressources`
--
ALTER TABLE `ressources`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Index pour la table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `activiteprogrammes`
--
ALTER TABLE `activiteprogrammes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `biens`
--
ALTER TABLE `biens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `categories_biens`
--
ALTER TABLE `categories_biens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `commentaires`
--
ALTER TABLE `commentaires`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `countmembers`
--
ALTER TABLE `countmembers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `documents_electroniques`
--
ALTER TABLE `documents_electroniques`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `doyennes`
--
ALTER TABLE `doyennes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `emission_radio_marias`
--
ALTER TABLE `emission_radio_marias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `emission_radio_maria_commentaires`
--
ALTER TABLE `emission_radio_maria_commentaires`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `membres`
--
ALTER TABLE `membres`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT pour la table `mouvements_financiers`
--
ALTER TABLE `mouvements_financiers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `newsletters`
--
ALTER TABLE `newsletters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `niamwezis`
--
ALTER TABLE `niamwezis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `paroisses`
--
ALTER TABLE `paroisses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `photo_videos`
--
ALTER TABLE `photo_videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `rapportdoyennes`
--
ALTER TABLE `rapportdoyennes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `ressources`
--
ALTER TABLE `ressources`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
