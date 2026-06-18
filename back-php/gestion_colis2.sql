-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 17 juin 2026 à 22:05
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
-- Base de données : `gestion_colis2`
--

-- --------------------------------------------------------

--
-- Structure de la table `envoyer`
--

CREATE TABLE `envoyer` (
  `idenvoi` int(11) NOT NULL,
  `idvoit` varchar(10) DEFAULT NULL,
  `colis` varchar(20) DEFAULT NULL,
  `nomEnvoyeur` varchar(20) DEFAULT NULL,
  `emailEnvoyeur` varchar(50) DEFAULT NULL,
  `dateEnvoi` datetime DEFAULT NULL,
  `frais` int(11) DEFAULT NULL,
  `nomRecepteur` varchar(20) DEFAULT NULL,
  `contactRecepteur` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `envoyer`
--

INSERT INTO `envoyer` (`idenvoi`, `idvoit`, `colis`, `nomEnvoyeur`, `emailEnvoyeur`, `dateEnvoi`, `frais`, `nomRecepteur`, `contactRecepteur`) VALUES
(1, 'V1', 'AKONDRO', 'ASDJKL', 'ASJKDLJ', '2026-06-17 12:18:00', 2000, 'ASKDJAL', '1232456'),
(2, 'V1', 'ANANA', 'ASDJKL', 'ASJKDLJ', '2026-06-17 12:18:00', 2000, 'ASKDJAL', '1232456'),
(3, 'V1', 'ALIKA ', 'ASDJKL', 'ASJKDLJ', '2026-06-17 12:18:00', 2000, 'ASKDJAL', '1232456'),
(8, 'V1', 'AKSDL', 'ASL;KD;', 'ASD', '2026-06-18 13:41:00', 2000, 'ASDASL;', '03256568'),
(9, 'V1', 'lamba', 'rasoa ', 'rasoa@gmail.com', '2026-06-22 13:46:00', 0, 'rasoa', '0323536587'),
(10, 'V3', 'RIVOTRA', 'RAHERY', 'RAHERY@GMAIL.COM', '2026-06-18 15:35:00', 23000, 'RASOA', '032 65 988 98'),
(11, 'V3', 'akanjo', 'rakotohavana', 'rakotohavanavalery@gmail.com', '2026-06-24 18:09:00', 2000, 'hoby', '0342692407'),
(12, 'V1', 'alika', 'asdjaskldj', 'asjdklsajlkdj', '2026-06-23 18:40:00', 200000, 'asdksjal', '30265668');

-- --------------------------------------------------------

--
-- Structure de la table `itineraire`
--

CREATE TABLE `itineraire` (
  `codeit` varchar(10) NOT NULL,
  `villedep` varchar(20) DEFAULT NULL,
  `villearr` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `itineraire`
--

INSERT INTO `itineraire` (`codeit`, `villedep`, `villearr`) VALUES
('FNR', 'FIANARANTSOA', 'ANTANANARIVO'),
('TNR', 'ANTANANARIVO', 'FIANARANTSOA');

-- --------------------------------------------------------

--
-- Structure de la table `recevoir`
--

CREATE TABLE `recevoir` (
  `idrecept` int(11) NOT NULL,
  `idenvoi` int(11) DEFAULT NULL,
  `dateRecept` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `recevoir`
--

INSERT INTO `recevoir` (`idrecept`, `idenvoi`, `dateRecept`) VALUES
(12, 11, '2026-06-25 18:09:00');

-- --------------------------------------------------------

--
-- Structure de la table `voiture`
--

CREATE TABLE `voiture` (
  `idvoit` varchar(10) NOT NULL,
  `Design` varchar(20) DEFAULT NULL,
  `codeit` varchar(10) DEFAULT NULL,
  `frais` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `voiture`
--

INSERT INTO `voiture` (`idvoit`, `Design`, `codeit`, `frais`) VALUES
('V1', 'TOYOTA', 'TNR', 2000),
('V2', 'mAZDA', 'TNR', 2000),
('V3', 'mAZDA', 'FNR', 2000);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `envoyer`
--
ALTER TABLE `envoyer`
  ADD PRIMARY KEY (`idenvoi`),
  ADD KEY `idvoit` (`idvoit`);

--
-- Index pour la table `itineraire`
--
ALTER TABLE `itineraire`
  ADD PRIMARY KEY (`codeit`);

--
-- Index pour la table `recevoir`
--
ALTER TABLE `recevoir`
  ADD PRIMARY KEY (`idrecept`),
  ADD KEY `idenvoi` (`idenvoi`);

--
-- Index pour la table `voiture`
--
ALTER TABLE `voiture`
  ADD PRIMARY KEY (`idvoit`),
  ADD KEY `codeit` (`codeit`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `envoyer`
--
ALTER TABLE `envoyer`
  MODIFY `idenvoi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `recevoir`
--
ALTER TABLE `recevoir`
  MODIFY `idrecept` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `envoyer`
--
ALTER TABLE `envoyer`
  ADD CONSTRAINT `ENVOYER_ibfk_1` FOREIGN KEY (`idvoit`) REFERENCES `voiture` (`idvoit`);

--
-- Contraintes pour la table `recevoir`
--
ALTER TABLE `recevoir`
  ADD CONSTRAINT `RECEVOIR_ibfk_1` FOREIGN KEY (`idenvoi`) REFERENCES `envoyer` (`idenvoi`);

--
-- Contraintes pour la table `voiture`
--
ALTER TABLE `voiture`
  ADD CONSTRAINT `VOITURE_ibfk_1` FOREIGN KEY (`codeit`) REFERENCES `itineraire` (`codeit`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
