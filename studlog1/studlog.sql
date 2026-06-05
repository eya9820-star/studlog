-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 04 mai 2026 à 11:08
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
-- Base de données : `studlog`
--

-- --------------------------------------------------------

--
-- Structure de la table `faculte`
--

CREATE TABLE `faculte` (
  `id` int(11) NOT NULL,
  `nom` varchar(200) NOT NULL,
  `ville` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `faculte`
--

INSERT INTO `faculte` (`id`, `nom`, `ville`) VALUES
(1, 'Faculté des Sciences de Tunis (FST)', 'Tunis'),
(2, 'Faculté de Médecine de Tunis', 'Tunis'),
(3, 'Faculté des Sciences Juridiques, Politiques et Sociales de Tunis', 'Tunis'),
(4, 'Institut Supérieur des Sciences Humaines de Tunis (ISSHT)', 'Tunis'),
(5, 'Institut Supérieur de l\'Informatique (ISI)', 'Tunis'),
(6, 'Institut Supérieur des Technologies de l\'Information et de la Communication (ISTIC)', 'Tunis'),
(7, 'Institut National des Sciences Appliquées et de Technologie (INSAT)', 'Tunis'),
(8, 'Ecole Nationale d\'Ingenieurs de Tunis (ENIT)', 'Tunis'),
(9, 'Institut Supérieur de Gestion de Tunis (ISG)', 'Tunis'),
(10, 'Institut Supérieur des Arts et Métiers de Tunis (ISAMM)', 'Tunis'),
(11, 'Institut Supérieur des Langues de Tunis (ISLT)', 'Tunis'),
(12, 'Institut Préparatoire aux Etudes d\'Ingénieurs de Tunis (IPEIT)', 'Tunis'),
(13, 'Faculté des Sciences Humaines et Sociales de Tunis (FSHS)', 'Tunis'),
(14, 'Faculté des Lettres, des Arts et des Humanités (FLAH Manouba)', 'La Manouba'),
(15, 'Ecole Nationale des Sciences de l\'Informatique (ENSI)', 'La Manouba'),
(16, 'Institut Supérieur des Sciences du Sport (ISSEP)', 'La Manouba'),
(17, 'Institut Supérieur de la Comptabilité et de l\'Administration des Entreprises (ISCAE)', 'La Manouba'),
(18, 'Ecole Nationale de Commerce et de Gestion de Tunis (ENCG)', 'La Manouba'),
(19, 'Institut Supérieur de Journalisme et des Sciences de l\'Information (IPSI)', 'La Manouba'),
(20, 'Faculté des Sciences de Bizerte', 'Bizerte'),
(21, 'Faculté des Sciences Economiques et de Gestion de Nabeul', 'Nabeul'),
(22, 'Faculté des Sciences Juridiques, Politiques et Sociales de Tunis (Carthage)', 'Tunis'),
(23, 'Institut National Agronomique de Tunisie (INAT)', 'Tunis'),
(24, 'Ecole Polytechnique de Tunisie (EPT)', 'La Marsa'),
(25, 'Ecole Supérieure de Commerce de Tunis (ESCT)', 'La Manouba'),
(26, 'Institut Supérieur des Technologies de l\'Environnement et du Batiment (ISTEUB)', 'Tunis'),
(27, 'Ecole Nationale d\'Architecture et d\'Urbanisme (ENAU)', 'Tunis'),
(28, 'Institut Supérieur des Arts Multimedia de la Manouba (ISAMM Carthage)', 'La Manouba'),
(29, 'Faculté des Sciences de Sfax (FSS)', 'Sfax'),
(30, 'Faculté de Médecine de Sfax', 'Sfax'),
(31, 'Faculté des Lettres et Sciences Humaines de Sfax (FLSH)', 'Sfax'),
(32, 'Faculté des Sciences Economiques et de Gestion de Sfax (FSEG)', 'Sfax'),
(33, 'Faculté de Droit de Sfax', 'Sfax'),
(34, 'Ecole Nationale d\'Ingenieurs de Sfax (ENIS)', 'Sfax'),
(35, 'Institut Supérieur de Gestion Industrielle de Sfax (ISGI)', 'Sfax'),
(36, 'Institut Supérieur d\'Informatique et de Multimedia de Sfax (ISIMS)', 'Sfax'),
(37, 'Institut Supérieur des Sciences Appliquées et de Technologie de Sfax (ISSAT Sfax)', 'Sfax'),
(38, 'Faculté des Sciences de Sousse (FSS)', 'Sousse'),
(39, 'Faculté de Médecine de Sousse', 'Sousse'),
(40, 'Faculté des Lettres et Sciences Humaines de Sousse (FLSH Sousse)', 'Sousse'),
(41, 'Faculté des Sciences Economiques et de Gestion de Sousse (FSEG Sousse)', 'Sousse'),
(42, 'Faculté de Droit et des Sciences Politiques de Sousse', 'Sousse'),
(43, 'Ecole Nationale d\'Ingenieurs de Sousse (ENISo)', 'Sousse'),
(44, 'Institut Supérieur des Sciences Appliquées et de Technologie de Sousse (ISSAT Sousse)', 'Sousse'),
(45, 'Institut Supérieur de Gestion de Sousse (ISG Sousse)', 'Sousse'),
(46, 'Institut Supérieur des Arts et Métiers de Sousse (ISAM Sousse)', 'Sousse'),
(47, 'Faculté des Sciences de Monastir (FSM)', 'Monastir'),
(48, 'Faculté de Médecine de Monastir', 'Monastir'),
(49, 'Faculté des Lettres et Sciences Humaines de Monastir (FLSHM)', 'Monastir'),
(50, 'Faculté de Pharmacie de Monastir', 'Monastir'),
(51, 'Faculté de Droit et des Sciences Politiques de Monastir', 'Monastir'),
(52, 'Ecole Nationale d\'Ingenieurs de Monastir (ENIM)', 'Monastir'),
(53, 'Institut Supérieur d\'Informatique de Mahdia (ISIM)', 'Mahdia'),
(54, 'Institut Supérieur des Sciences Appliquées et de Technologie de Monastir (ISSAT Monastir)', 'Monastir'),
(55, 'Faculté des Sciences de Gabes (FSG)', 'Gabes'),
(56, 'Faculté des Lettres et Sciences Humaines de Gabes (FLSH Gabes)', 'Gabes'),
(57, 'Faculté des Sciences Economiques et de Gestion de Gabes (FSEG Gabes)', 'Gabes'),
(58, 'Ecole Nationale d\'Ingenieurs de Gabes (ENIG)', 'Gabes'),
(59, 'Institut Supérieur des Sciences Appliquées et de Technologie de Gabes (ISSAT Gabes)', 'Gabes'),
(60, 'Faculté des Sciences de Gafsa', 'Gafsa'),
(61, 'Faculté des Lettres et Sciences Humaines de Gafsa', 'Gafsa'),
(62, 'Faculté des Sciences Economiques et de Gestion de Gafsa', 'Gafsa'),
(63, 'Institut Supérieur des Arts et Métiers de Gafsa (ISAM Gafsa)', 'Gafsa'),
(64, 'Faculté des Sciences Juridiques, Economiques et de Gestion de Jendouba (FSJEG)', 'Jendouba'),
(65, 'Faculté des Lettres et Sciences Humaines de Jendouba (FLSH Jendouba)', 'Jendouba'),
(66, 'Institut Supérieur des Sciences et Technologies de l\'Environnement (ISSTENV)', 'Borj Cedria'),
(67, 'Institut Supérieur de l\'Agriculture de Kef (ISAK)', 'Le Kef'),
(68, 'Faculté des Sciences de Kairouan (FSK)', 'Kairouan'),
(69, 'Faculté des Lettres et Sciences Humaines de Kairouan (FLSH Kairouan)', 'Kairouan'),
(70, 'Faculté des Sciences Economiques et de Gestion de Kairouan (FSEG Kairouan)', 'Kairouan'),
(71, 'Institut Supérieur des Sciences Appliquées et de Technologie de Kasserine (ISSAT Kasserine)', 'Kasserine'),
(72, 'Université Privée de Tunis (UPT)', 'Tunis'),
(73, 'Université Centrale (UCT)', 'Tunis'),
(74, 'Université Libre de Tunis (ULT)', 'Tunis'),
(75, 'Esprit School of Business', 'Tunis'),
(76, 'Institut des Hautes Etudes Commerciales de Carthage (IHEC)', 'Tunis'),
(77, 'Mediterranean School of Business (MSB)', 'Tunis');

-- --------------------------------------------------------

--
-- Structure de la table `logements`
--

CREATE TABLE `logements` (
  `id` int(11) NOT NULL,
  `titre` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `prix` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'en_attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `logements`
--

INSERT INTO `logements` (`id`, `titre`, `description`, `prix`, `image`, `user_id`, `statut`) VALUES
(6, 'Studio meublé à El Manar 2', 'Studio moderne entièrement meublé situé à El Manar 2, proche des facultés et des transports. Cuisine équipée, climatisation, Wi-Fi inclus. Idéal pour étudiant(e).', 600.00, '69e01228c95fc.jpg', 12, 'en_attente'),
(7, 'Appartement S+1 à La Marsa', 'Appartement S+1 lumineux à La Marsa, proche de la mer et des commerces. Salon spacieux, chambre avec placard, cuisine équipée. Quartier calme et sécurisé.', 700.00, '69e012582781b.jpg', 12, 'en_attente'),
(8, 'Chambre en colocation à Lafayette', 'Chambre disponible dans un appartement en colocation à Lafayette. Cuisine et salle de bain partagées. Proche centre-ville et moyens de transport.', 400.00, '69e01323d09f8.jpg', 6, 'en_attente'),
(9, 'Appartement S+2 à Ariana', 'Appartement S+2 spacieux à Ariana, idéal pour famille ou étudiants. Deux chambres, salon, balcon, cuisine équipée. Résidence sécurisée.', 650.00, '69e013e6ab2f0.jpg', 12, 'en_attente'),
(10, 'Studio proche INSAT à Centre Urbain Nord', 'Studio bien situé près de l’INSAT et des écoles supérieures. Meublé, climatisé, avec connexion internet. Parfait pour étudiant.', 500.00, '69e0152353cff.jpg', 12, 'en_attente'),
(11, 'Appartement S+2 à Le Bardo', 'Grand appartement à Bardo, deux chambres, salon, cuisine équipée. Quartier calme avec accès facile au métro.', 400.00, '69e016784c10b.jpg', 13, 'en_attente');

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) DEFAULT NULL,
  `receiver_id` int(11) DEFAULT NULL,
  `logement_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `date_envoi` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `logement_id`, `message`, `date_envoi`) VALUES
(4, 14, 12, 9, 'c\'est ou exactement quel quartier ', '2026-04-16 00:32:31'),
(5, 14, 12, 7, 'est ce que le prix à négocier ?', '2026-04-16 00:34:28'),
(6, 16, 6, 8, 'salut', '2026-04-16 00:38:50'),
(7, 6, 16, 8, 'bonjour ', '2026-04-16 00:40:06');

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `id_etudiant` int(11) DEFAULT NULL,
  `id_logement` int(11) DEFAULT NULL,
  `date_visite` date DEFAULT NULL,
  `heure_visite` time DEFAULT NULL,
  `statut` enum('en attente','acceptée','refusée') DEFAULT 'en attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reservations`
--

INSERT INTO `reservations` (`id`, `id_etudiant`, `id_logement`, `date_visite`, `heure_visite`, `statut`) VALUES
(3, 15, 11, '2026-07-18', '13:00:00', 'acceptée'),
(4, 15, 9, '2026-06-17', '10:00:00', 'en attente'),
(5, 14, 9, '2026-09-18', '14:00:00', 'en attente'),
(6, 14, 7, '2027-01-20', '08:00:00', 'en attente'),
(7, 16, 8, '2027-02-20', '12:12:00', 'acceptée');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('etudiant','locateur','admin') NOT NULL,
  `faculte` varchar(200) DEFAULT NULL,
  `faculte_id` int(11) DEFAULT NULL,
  `ville` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `nom`, `prenom`, `email`, `password`, `role`, `faculte`, `faculte_id`, `ville`) VALUES
(2, 'Admin', 'Stud', 'admin@studlog.tn', '$2y$10$Xv.dhbgwJCUddm0UBYOAkuoeEhjrYQK7lIpcpPIs0PzybOFbpM.c.', 'admin', NULL, NULL, NULL),
(3, 'nefzi', 'elaa', 'elaa60@gmail.com', '$2y$10$Gkh7DDoy/iUMEmlaSf5Pju5lcMh6ygpYDQakb8ORrsXUSPYzgNhuy', 'etudiant', 'Faculté des Sciences de Gafsa', 60, 'Gafsa'),
(6, 'youssef', 'nefzi', 'youssef60@gmail.com', '$2y$10$YuyBZfCKqWDUFgz.kPS3Ze/ye1ElfolZQkR1k4AsGLjMSf5tN.JDq', 'locateur', NULL, NULL, NULL),
(8, 'may', 'maya', 'mayou89@gmail.com', '$2y$10$Dwxx1vSZn2N4Ik3ZBdVHTuRlj1Vv4y/Ulq.LoKplOVq2x3bbom/dq', 'etudiant', 'Institut Supérieur des Langues de Tunis (ISLT)', 11, 'Tunis'),
(9, 'may', 'maya', 'maya9@gmail.com', '$2y$10$oPo6X.xkhOCtguW08armMeF4c2ZP0RJKVipTUc4BIJRElhI71/w4q', 'etudiant', 'Institut Supérieur des Langues de Tunis (ISLT)', 11, 'Tunis'),
(11, 'kamoun', 'nour', 'nour88@gmail.com', '$2y$10$z7ki.eB8OIS5o5YRJIhBLOQQrwM14wXyt5guhC7jr604acOX5.TRG', 'etudiant', 'Ecole Supérieure de Commerce de Tunis (ESCT)', 25, 'La Manouba'),
(12, 'mejri', 'riadh', 'riadh9820@gmail.com', '$2y$10$BsUBoCc4dxHWiOu.Zg91lOh9yA3bgPF9vkU9d7LmSarBQ8dgDfDWa', 'locateur', NULL, NULL, NULL),
(13, 'massmoudi', 'ranim', 'ranim987@gmail.com', '$2y$10$VbrVED3bXjrWh77UcBMzeOQlAIIa4GFvADKqTK.OuzzLh5CDrjufi', 'locateur', NULL, NULL, NULL),
(14, 'mokni', 'maya', 'maya9785@gmail.com', '$2y$10$IEYfMPYRGAIv9cMZDnTyy.F/DLvQvB.otQ3TU5QdNWmJ4xwexviRK', 'etudiant', 'Ecole Nationale des Sciences de l\'Informatique (ENSI)', 15, 'La Manouba'),
(15, 'maghraoui', 'jannah', 'janah147@gmail.com', '$2y$10$0ItcfHp4YgXMEEeCbqtI5.TrBQoqHv0QUnBlkFnPY6x5HkpFg/QRm', 'etudiant', 'Faculté des Lettres, des Arts et des Humanités (FLAH Manouba)', 14, 'La Manouba'),
(16, 'lamloum', 'nourchen ', 'nourchen258@gmail.com', '$2y$10$c4s/zsQn2anqYWeJy17Wz.mR5BX/n7JshUNVUkCN1j4FghTWd1L3G', 'etudiant', 'Faculté des Sciences de Bizerte', 20, 'Bizerte');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `faculte`
--
ALTER TABLE `faculte`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `logements`
--
ALTER TABLE `logements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`),
  ADD KEY `logement_id` (`logement_id`);

--
-- Index pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_etudiant` (`id_etudiant`),
  ADD KEY `id_logement` (`id_logement`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_faculte` (`faculte_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `faculte`
--
ALTER TABLE `faculte`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT pour la table `logements`
--
ALTER TABLE `logements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `logements`
--
ALTER TABLE `logements`
  ADD CONSTRAINT `logements_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_3` FOREIGN KEY (`logement_id`) REFERENCES `logements` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`id_etudiant`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`id_logement`) REFERENCES `logements` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_faculte` FOREIGN KEY (`faculte_id`) REFERENCES `faculte` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
