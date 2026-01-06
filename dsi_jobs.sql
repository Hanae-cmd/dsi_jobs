-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 27 juin 2025 à 16:07
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `dsi_jobs`
--

-- --------------------------------------------------------

--
-- Structure de la table `activites`
--

CREATE TABLE `activites` (
  `id` int(11) NOT NULL,
  `poste_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `activites`
--

INSERT INTO `activites` (`id`, `poste_id`, `description`) VALUES
(1, 1, 'Réaliser des études théoriques'),
(2, 1, 'Définir les spécifications'),
(3, 1, 'Réaliser le codage'),
(4, 1, 'Participer à la réception des solutions'),
(5, 1, 'Rédiger les documents techniques associés'),
(8, 2, 'kkk'),
(10, 3, 'hvg'),
(12, 8, 'voyager'),
(14, 9, 'activite 1');

-- --------------------------------------------------------

--
-- Structure de la table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'hanae', '75216c44a46bfff78f692d1fe695c02a407a2136625dcc17ca6cf3141e0c4c72'),
(2, 'imane', '$2y$10$uWvlss0QPYOvF86YDG9aM.UjI4GO0PSLjTQMglfSvdkV5fb/KBG1u');

-- --------------------------------------------------------

--
-- Structure de la table `competences`
--

CREATE TABLE `competences` (
  `id` int(11) NOT NULL,
  `poste_id` int(11) DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `domaine_id` int(11) DEFAULT NULL,
  `competence_id` int(11) DEFAULT NULL,
  `niveau_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `competences`
--

INSERT INTO `competences` (`id`, `poste_id`, `type`, `domaine_id`, `competence_id`, `niveau_id`) VALUES
(1, 1, 'spécifique', 1, 1, 2),
(2, 1, 'spécifique', 2, 2, 2),
(3, 1, 'spécifique', 3, 3, 2),
(4, 1, 'spécifique', 4, 4, 2);

-- --------------------------------------------------------

--
-- Structure de la table `competences_requises`
--

CREATE TABLE `competences_requises` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `competences_requises`
--

INSERT INTO `competences_requises` (`id`, `nom`) VALUES
(1, 'SQL Server, Oracle, MySQL'),
(2, 'UML, Merise'),
(3, 'J2EE, .NET'),
(4, 'Langages web'),
(5, 'Soft/Hard/Messagerie'),
(6, 'NT'),
(7, 'Outils bureautiques'),
(8, 'MS Project'),
(9, 'Écrit/oral'),
(10, 'Conduite de réunions'),
(11, 'Anglais'),
(12, 'Écoute, adaptation, persuasion, équipe'),
(13, 'Organisation, rigueur, analyse/synthèse, engagement, dynamisme'),
(14, 'Orientation client'),
(15, 'Mettre en avant les atouts du ministère'),
(16, 'Suivi des engagements'),
(17, 'Pilotage des résultats'),
(18, 'Leadership, développement humain'),
(19, 'Innovation, accompagnement changement');

-- --------------------------------------------------------

--
-- Structure de la table `domaines`
--

CREATE TABLE `domaines` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `domaines`
--

INSERT INTO `domaines` (`id`, `nom`) VALUES
(1, 'SGBD'),
(2, 'Méthodes d’analyse'),
(3, 'Développement'),
(4, 'Développement Web'),
(5, 'Outils internet/messagerie'),
(6, 'Plateforme réseau'),
(7, 'Bureautique'),
(8, 'Gestion projet'),
(9, 'Communication'),
(10, 'Réunion'),
(11, 'Langues'),
(12, 'Relationnel'),
(13, 'Pensée'),
(14, 'Client'),
(15, 'Suivi'),
(16, 'Pilotage'),
(17, 'Leadership'),
(18, 'Innovation'),
(19, 'SIG'),
(20, 'Données'),
(21, 'Décisionnel'),
(22, 'Outils développement'),
(23, 'Systèmes d\'information'),
(24, 'Logiciels'),
(25, 'Outils Internet'),
(26, 'Réseau'),
(27, 'Énergie');

-- --------------------------------------------------------

--
-- Structure de la table `emploi_type`
--

CREATE TABLE `emploi_type` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `intitule` varchar(255) NOT NULL,
  `sous_famille_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `emploi_type`
--

INSERT INTO `emploi_type` (`id`, `code`, `intitule`, `sous_famille_id`) VALUES
(1, '7511', 'Responsable Études et Développement Informatique', 1),
(2, '7512', 'Responsable SIG', 1),
(3, '7513', 'Responsable Décisionnel', 1),
(4, '7514', 'Webmaster', 1),
(6, '1010', 'EMPLOI TYPE 1', NULL),
(7, '88', 'emploi 1', 5),
(8, '99', 'emploi 2', 5);

-- --------------------------------------------------------

--
-- Structure de la table `environnements`
--

CREATE TABLE `environnements` (
  `id` int(11) NOT NULL,
  `poste_id` int(11) DEFAULT NULL,
  `internes` text DEFAULT NULL,
  `externes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `environnements`
--

INSERT INTO `environnements` (`id`, `poste_id`, `internes`, `externes`) VALUES
(1, 1, 'Chefs de projets, Directions centrales', 'Bureaux d’études'),
(2, 2, 'Responsables projets, Directions centrales', 'Concessionnaires'),
(3, 3, 'Chefs projets, utilisateurs de l’information', 'Prestataires statistiques'),
(4, 4, 'Chefs de projets, Directions centrales', 'Bureaux d\'études, Sociétés d\'hébergement');

-- --------------------------------------------------------

--
-- Structure de la table `familles`
--

CREATE TABLE `familles` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `familles`
--

INSERT INTO `familles` (`id`, `nom`) VALUES
(1, 'Appuis Transverses'),
(6, 'Nouvelle famille');

-- --------------------------------------------------------

--
-- Structure de la table `niveaux`
--

CREATE TABLE `niveaux` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `niveaux`
--

INSERT INTO `niveaux` (`id`, `nom`) VALUES
(1, 'E'),
(2, 'M'),
(3, 'A');

-- --------------------------------------------------------

--
-- Structure de la table `postes`
--

CREATE TABLE `postes` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `postes_afferents` varchar(255) DEFAULT NULL,
  `mission` text DEFAULT NULL,
  `conditions_acces` text DEFAULT NULL,
  `famille_id` int(11) DEFAULT NULL,
  `sous_famille_id` int(11) DEFAULT NULL,
  `emploi_type_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `postes`
--

INSERT INTO `postes` (`id`, `titre`, `postes_afferents`, `mission`, `conditions_acces`, `famille_id`, `sous_famille_id`, `emploi_type_id`) VALUES
(1, 'Ingénieur Études et Développement', 'Ingénieur Études et Développement', 'Mène les études, conçoit et développe de nouvelles applications et de nouveaux programmes.', 'Ingénieur d\'État ou Bac+5 en Génie des Logiciels ou Ingénieur Analyste. Expérience en études et développement informatique.', 1, 1, 1),
(2, 'Ingénieur SIG', 'Ingénieur SIG', 'Conçoit et administre le système d\'information géographique du ministère tout en assurant son interopérabilité et sa cohérence.', 'Bac+5 : ingénieur en informatique SIG. Expérience en base de données et analyse.', 1, 1, 2),
(3, 'Ingénieur Décisionnel', 'Ingénieur SGAD', 'Restitue les données du ministère sous forme de tableaux de bord, graphiques, cubes OLAP pour aider les choix stratégiques.', 'Bac+5 : ingénieur informatique SGAD. Expérience en BD et analyse.', 1, 1, 3),
(4, 'Développeur Web', 'Ingénieur étude et développement', 'Concevoir, développer et maintenir un site Internet/Intranet.', 'Ingénieur en informatique.', 1, 1, 4),
(7, 'd', '', '2w', 'e', NULL, NULL, 3),
(8, 'poste1', '', 'envoyer', 'test', NULL, NULL, 6),
(9, 'poste 1', 'poste 1', 'mission 1', 'condition', NULL, NULL, 7);

-- --------------------------------------------------------

--
-- Structure de la table `sous_familles`
--

CREATE TABLE `sous_familles` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `famille_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `sous_familles`
--

INSERT INTO `sous_familles` (`id`, `nom`, `famille_id`) VALUES
(1, 'SI - Projets', 1),
(4, 'd', 1),
(5, 'sous famille 1', 6);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `activites`
--
ALTER TABLE `activites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `poste_id` (`poste_id`);

--
-- Index pour la table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Index pour la table `competences`
--
ALTER TABLE `competences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `poste_id` (`poste_id`),
  ADD KEY `domaine_id` (`domaine_id`),
  ADD KEY `competence_id` (`competence_id`),
  ADD KEY `niveau_id` (`niveau_id`);

--
-- Index pour la table `competences_requises`
--
ALTER TABLE `competences_requises`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `domaines`
--
ALTER TABLE `domaines`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `emploi_type`
--
ALTER TABLE `emploi_type`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sous_famille_id` (`sous_famille_id`);

--
-- Index pour la table `environnements`
--
ALTER TABLE `environnements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `poste_id` (`poste_id`);

--
-- Index pour la table `familles`
--
ALTER TABLE `familles`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `niveaux`
--
ALTER TABLE `niveaux`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `postes`
--
ALTER TABLE `postes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_postes_famille` (`famille_id`),
  ADD KEY `fk_postes_sous_famille` (`sous_famille_id`),
  ADD KEY `fk_postes_emploi_type` (`emploi_type_id`);

--
-- Index pour la table `sous_familles`
--
ALTER TABLE `sous_familles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `famille_id` (`famille_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `activites`
--
ALTER TABLE `activites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `competences`
--
ALTER TABLE `competences`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `competences_requises`
--
ALTER TABLE `competences_requises`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `domaines`
--
ALTER TABLE `domaines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT pour la table `emploi_type`
--
ALTER TABLE `emploi_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `environnements`
--
ALTER TABLE `environnements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `familles`
--
ALTER TABLE `familles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `niveaux`
--
ALTER TABLE `niveaux`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `postes`
--
ALTER TABLE `postes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `sous_familles`
--
ALTER TABLE `sous_familles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `activites`
--
ALTER TABLE `activites`
  ADD CONSTRAINT `activites_ibfk_1` FOREIGN KEY (`poste_id`) REFERENCES `postes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `competences`
--
ALTER TABLE `competences`
  ADD CONSTRAINT `competences_ibfk_1` FOREIGN KEY (`poste_id`) REFERENCES `postes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `competences_ibfk_2` FOREIGN KEY (`domaine_id`) REFERENCES `domaines` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `competences_ibfk_3` FOREIGN KEY (`competence_id`) REFERENCES `competences_requises` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `competences_ibfk_4` FOREIGN KEY (`niveau_id`) REFERENCES `niveaux` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `emploi_type`
--
ALTER TABLE `emploi_type`
  ADD CONSTRAINT `emploi_type_ibfk_1` FOREIGN KEY (`sous_famille_id`) REFERENCES `sous_familles` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `environnements`
--
ALTER TABLE `environnements`
  ADD CONSTRAINT `environnements_ibfk_1` FOREIGN KEY (`poste_id`) REFERENCES `postes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `postes`
--
ALTER TABLE `postes`
  ADD CONSTRAINT `fk_postes_emploi_type` FOREIGN KEY (`emploi_type_id`) REFERENCES `emploi_type` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_postes_famille` FOREIGN KEY (`famille_id`) REFERENCES `familles` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_postes_sous_famille` FOREIGN KEY (`sous_famille_id`) REFERENCES `sous_familles` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Contraintes pour la table `sous_familles`
--
ALTER TABLE `sous_familles`
  ADD CONSTRAINT `sous_familles_ibfk_1` FOREIGN KEY (`famille_id`) REFERENCES `familles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
