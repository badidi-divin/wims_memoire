-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 16 août 2025 à 16:15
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
-- Base de données : `wims`
--

-- --------------------------------------------------------

--
-- Structure de la table `administrateurs`
--

CREATE TABLE `administrateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('superadmin','finance','inscription') DEFAULT 'superadmin',
  `actif` tinyint(1) DEFAULT 1,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cours`
--

CREATE TABLE `cours` (
  `id` int(11) NOT NULL,
  `designation` varchar(100) NOT NULL,
  `enseignant` varchar(100) NOT NULL,
  `promotion` varchar(100) NOT NULL,
  `option` varchar(100) NOT NULL,
  `annee_academique` varchar(100) NOT NULL,
  `dates` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `cours`
--

INSERT INTO `cours` (`id`, `designation`, `enseignant`, `promotion`, `option`, `annee_academique`, `dates`) VALUES
(15, 'Genie Logiciel', 'BADILA DIVIN', 'LPTA1', 'Informatique de Gestion', '2025', '2025-05-07 09:42:21');

-- --------------------------------------------------------

--
-- Structure de la table `enseignant`
--

CREATE TABLE `enseignant` (
  `matricule` varchar(15) NOT NULL,
  `nom` varchar(25) DEFAULT NULL,
  `prenom` varchar(25) DEFAULT NULL,
  `sexe` varchar(10) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `telephone` varchar(15) DEFAULT NULL,
  `grade` varchar(25) DEFAULT NULL,
  `mdp` varchar(255) DEFAULT NULL,
  `universite` varchar(50) NOT NULL,
  `date_enreg` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `enseignant`
--

INSERT INTO `enseignant` (`matricule`, `nom`, `prenom`, `sexe`, `email`, `telephone`, `grade`, `mdp`, `universite`, `date_enreg`) VALUES
('BA01', 'BADIDI', 'Divin', NULL, 'divinbadidi@gmail.com', NULL, NULL, '12345', 'UNIKIN', '2025-07-26 14:47:41'),
('KAB001', 'KAMBERE ', 'DANY', NULL, 'kamberedany@gmail.com', NULL, NULL, '12345', 'ISPT-KIN', '2025-07-26 12:27:04');

-- --------------------------------------------------------

--
-- Structure de la table `etudiant`
--

CREATE TABLE `etudiant` (
  `id` int(11) NOT NULL,
  `code` varchar(15) NOT NULL,
  `nomcomplet` varchar(50) DEFAULT NULL,
  `sexe` varchar(10) DEFAULT NULL,
  `option` varchar(100) DEFAULT NULL,
  `promotion` varchar(50) DEFAULT NULL,
  `annee_academique` varchar(100) DEFAULT NULL,
  `universite` varchar(50) NOT NULL,
  `telephone` varchar(15) NOT NULL,
  `dates` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `photo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `etudiant`
--

INSERT INTO `etudiant` (`id`, `code`, `nomcomplet`, `sexe`, `option`, `promotion`, `annee_academique`, `universite`, `telephone`, `dates`, `photo`) VALUES
(1, '79', 'BADIDI', 'M', '', '', '2020-2021', 'UPN', '', '2025-08-02 13:20:24', ''),
(2, '79', 'BADIDI', 'M', '', '', '2020-2021', 'ISPT-KIN', '', '2025-07-26 13:53:42', ''),
(3, '8981', 'BADIDI', 'M', 'Informatique industrielle', 'LPTA2', '2020-2021', 'ISPT-KIN', '', '2025-07-26 13:54:08', ''),
(4, '8981', 'BADIDI', 'M', 'Informatique industrielle', 'LPTA2', '2020-2021', 'ISPT-KIN', '', '2025-07-26 13:56:18', ''),
(5, 'ISPT-KIN/040559', 'BADIDI KAZIMALI', 'M', 'Informatique industrielle', 'LPTA2', '2024-2025', 'ISPT-KIN', '0817767357', '2025-07-26 14:05:59', ''),
(9, '', 'BADIDI', 'M', 'Informatique machine', 'LPTA2', '2023-2025', 'ISPT-KIN', '08176763', '2025-08-16 13:39:26', 'photo_68a08a0e2a524.png'),
(10, '080808', 'BADIDI KAZIMALI', 'M', 'Informatique machine', 'LPTA2', '2024-2025', 'ISPT-KIN', '0817767357', '2025-08-16 13:42:28', 'photo_68a08ac478cff.png'),
(11, '7900808', 'BADIDI', 'F', 'Informatique machine', 'LPTA2', '2025-2026', 'ISPT-KIN', '08979797297', '2025-08-16 13:43:59', 'photo_68a08b1f5ef20.png');

-- --------------------------------------------------------

--
-- Structure de la table `fichier`
--

CREATE TABLE `fichier` (
  `id` int(11) NOT NULL,
  `code_enseignant` varchar(15) NOT NULL,
  `universite_id` varchar(15) NOT NULL,
  `fichier` varchar(255) NOT NULL,
  `date_fichier` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `fichier`
--

INSERT INTO `fichier` (`id`, `code_enseignant`, `universite_id`, `fichier`, `date_fichier`) VALUES
(1, 'KAB001', '0', 'file_68a08144e511f.zip', '2025-08-16 15:01:56'),
(3, 'KAB001', 'ISPT-KIN', 'file_68a08195604d0.zip', '2025-08-16 15:03:17'),
(4, 'KAB001', 'ISPT-KIN', 'file_68a081a2f2ba6.zip', '2025-08-16 15:03:30');

-- --------------------------------------------------------

--
-- Structure de la table `option`
--

CREATE TABLE `option` (
  `id` int(11) NOT NULL,
  `designation` varchar(100) NOT NULL,
  `universite` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `option`
--

INSERT INTO `option` (`id`, `designation`, `universite`) VALUES
(4, 'Informatique machine', 'ISPT-KIN'),
(5, 'Informatique industrielle', 'ISPT-KIN');

-- --------------------------------------------------------

--
-- Structure de la table `promotion`
--

CREATE TABLE `promotion` (
  `id` int(11) NOT NULL,
  `designation` varchar(100) NOT NULL,
  `universite` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `promotion`
--

INSERT INTO `promotion` (`id`, `designation`, `universite`) VALUES
(3, 'LPTA3', ''),
(4, 'LPTA4', ''),
(6, 'LPTA2', 'ISPT-KIN');

-- --------------------------------------------------------

--
-- Structure de la table `universite`
--

CREATE TABLE `universite` (
  `numuniversite` int(11) NOT NULL,
  `nom_universite` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `universite`
--

INSERT INTO `universite` (`numuniversite`, `nom_universite`) VALUES
(1, 'ISPT-KIN'),
(2, 'UNIKIN'),
(3, 'ISIPA'),
(4, 'UCCM'),
(5, 'UCC'),
(6, 'UPC'),
(7, 'ISTA'),
(8, 'ISAM');

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id` int(14) NOT NULL,
  `matricule` varchar(25) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `matricule`, `password`, `role`) VALUES
(3, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `administrateurs`
--
ALTER TABLE `administrateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `cours`
--
ALTER TABLE `cours`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `enseignant`
--
ALTER TABLE `enseignant`
  ADD PRIMARY KEY (`matricule`);

--
-- Index pour la table `etudiant`
--
ALTER TABLE `etudiant`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `fichier`
--
ALTER TABLE `fichier`
  ADD PRIMARY KEY (`id`),
  ADD KEY `universite_id` (`universite_id`);

--
-- Index pour la table `option`
--
ALTER TABLE `option`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `promotion`
--
ALTER TABLE `promotion`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `universite`
--
ALTER TABLE `universite`
  ADD PRIMARY KEY (`numuniversite`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `administrateurs`
--
ALTER TABLE `administrateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `cours`
--
ALTER TABLE `cours`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `etudiant`
--
ALTER TABLE `etudiant`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `fichier`
--
ALTER TABLE `fichier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `option`
--
ALTER TABLE `option`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `promotion`
--
ALTER TABLE `promotion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `universite`
--
ALTER TABLE `universite`
  MODIFY `numuniversite` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(14) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
