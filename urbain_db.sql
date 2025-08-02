-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 13 mai 2025 à 03:58
-- Version du serveur : 10.4.27-MariaDB
-- Version de PHP : 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `urbain_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `adminn`
--

CREATE TABLE `adminn` (
  `id_ad` int(11) NOT NULL,
  `firstname_ad` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `email` varchar(80) NOT NULL,
  `password` varchar(255) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `adminn`
--

INSERT INTO `adminn` (`id_ad`, `firstname_ad`, `lastname`, `email`, `password`, `telephone`, `reset_token`, `reset_expiry`) VALUES
(1, 'ahmed', 'admin', 'admin@admin.com', '123', '96584713', NULL, NULL),
(2, 'anas', 'admin', 'anas@admin.com', '123456', '24512847', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `avis_terrain`
--

CREATE TABLE `avis_terrain` (
  `id_avis` int(11) NOT NULL,
  `id_terrain` int(11) NOT NULL,
  `id_client` int(11) NOT NULL,
  `note` int(11) NOT NULL CHECK (`note` between 1 and 5),
  `commentaire` text DEFAULT NULL,
  `date_avis` datetime DEFAULT current_timestamp(),
  `reponse_admin` text DEFAULT NULL,
  `date_reponse` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `avis_terrain`
--

INSERT INTO `avis_terrain` (`id_avis`, `id_terrain`, `id_client`, `note`, `commentaire`, `date_avis`, `reponse_admin`, `date_reponse`) VALUES
(1, 1, 1, 3, 'bien ', '2025-04-29 20:16:35', NULL, NULL),
(2, 2, 1, 4, 'Très bien', '2025-04-29 20:19:04', NULL, NULL),
(3, 3, 1, 3, 'pas male ', '2025-04-29 20:40:11', NULL, NULL),
(4, 1, 2, 4, 'Très bien ', '2025-04-29 20:44:00', NULL, NULL),
(5, 4, 2, 4, 'jolie', '2025-04-30 09:18:21', NULL, NULL),
(6, 2, 2, 4, 'OK ', '2025-05-12 15:49:22', 'a plus', '2025-05-13 00:04:38'),
(7, 2, 2, 5, 'TRES BELLEE', '2025-05-12 22:16:04', 'Merci beaucoup', '2025-05-13 00:04:16'),
(8, 4, 2, 5, 'bien structuré', '2025-05-12 22:25:00', 'Merci', '2025-05-12 23:57:16'),
(9, 2, 2, 5, '???? ooo', '2025-05-13 01:01:35', 'merci❤️', '2025-05-13 02:54:32');

--
-- Déclencheurs `avis_terrain`
--
DELIMITER $$
CREATE TRIGGER `update_terrain_rating` AFTER INSERT ON `avis_terrain` FOR EACH ROW BEGIN
    UPDATE terrain 
    SET note = (
        SELECT AVG(note) 
        FROM avis_terrain 
        WHERE id_terrain = NEW.id_terrain
    ),
    nombre_avis = (
        SELECT COUNT(*) 
        FROM avis_terrain 
        WHERE id_terrain = NEW.id_terrain
    )
    WHERE id_terrain = NEW.id_terrain;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `id` int(11) NOT NULL,
  `firstname` varchar(20) NOT NULL,
  `lastname` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id`, `firstname`, `lastname`, `email`, `password`, `telephone`, `reset_token`, `reset_expiry`) VALUES
(1, 'anas', 'missoum', 'anas.missoum@gmail.com', 'An@s2015', '92233973', NULL, NULL),
(2, 'ahmed', 'afli', 'ahmedyassineafli94@gmail.com', 'AZERTY123', '93615609', '21261fed248c7454296c93895a6f4ebcfae29a45a50a36a21a096fcdcb7eabba', '2025-05-12 21:52:42'),
(4, 'medanas', 'benmissoum', 'medanas.missoum@gmail.com', 'Anas2000', '92233973', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

CREATE TABLE `commande` (
  `id_commande` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `id` int(11) NOT NULL,
  `date_commande` date NOT NULL,
  `heure_commande` time NOT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'en attente',
  `montant_total` decimal(10,2) NOT NULL,
  `adresse_livraison` text NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `date_debut_location` date NOT NULL,
  `date_fin_location` date NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `type_location` enum('location','vente') NOT NULL DEFAULT 'location',
  `mode_paiement` varchar(50) DEFAULT 'en ligne',
  `reference_paiement` varchar(100) DEFAULT NULL,
  `date_paiement` datetime DEFAULT NULL,
  `id_reservation` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `commande`
--

INSERT INTO `commande` (`id_commande`, `nom`, `id`, `date_commande`, `heure_commande`, `statut`, `montant_total`, `adresse_livraison`, `telephone`, `date_debut_location`, `date_fin_location`, `heure_debut`, `heure_fin`, `type_location`, `mode_paiement`, `reference_paiement`, `date_paiement`, `id_reservation`) VALUES
(1, '', 2, '2025-05-12', '00:00:00', 'en attente', '115.00', '', '93615609', '2025-05-30', '0000-00-00', '22:00:00', '00:00:00', 'location', 'en ligne', NULL, NULL, 10),
(2, '', 2, '2025-05-12', '00:00:00', 'en attente', '110.00', '', '93615609', '2025-05-23', '0000-00-00', '21:00:00', '00:00:00', 'location', 'en ligne', NULL, NULL, 11),
(3, '', 2, '2025-05-13', '00:00:00', 'en attente', '68.00', '', '93615609', '2025-05-13', '0000-00-00', '08:00:00', '00:00:00', 'location', 'en ligne', NULL, NULL, 12);

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

CREATE TABLE `contact` (
  `id_message` int(11) NOT NULL,
  `id_clt` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `date_envoi` date NOT NULL,
  `phone` varchar(50) NOT NULL,
  `message` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `detail_commande`
--

CREATE TABLE `detail_commande` (
  `id_detail` int(11) NOT NULL,
  `id_commande` int(11) NOT NULL,
  `id_product` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `detail_commande`
--

INSERT INTO `detail_commande` (`id_detail`, `id_commande`, `id_product`, `quantite`, `prix_unitaire`) VALUES
(1, 1, 78, 3, '15.00'),
(2, 2, 77, 4, '10.00'),
(3, 3, 80, 2, '2.00'),
(4, 3, 81, 1, '2.00'),
(5, 3, 88, 1, '2.00');

-- --------------------------------------------------------

--
-- Structure de la table `disponibilite_terrain`
--

CREATE TABLE `disponibilite_terrain` (
  `id_disponibilite` int(11) NOT NULL,
  `id_terrain` int(11) NOT NULL,
  `date_dispo` date NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'disponible'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `faq_bot`
--

CREATE TABLE `faq_bot` (
  `id` int(11) NOT NULL,
  `question` varchar(255) NOT NULL,
  `reponse` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `faq_bot`
--

INSERT INTO `faq_bot` (`id`, `question`, `reponse`) VALUES
(1, 'Je veux réserver un terrain', 'Très bien, pour quelle date et quelle heure souhaitez-vous réserver le terrain ?'),
(2, 'Quels sont les tarifs ?', 'Le tarif dépend du créneau et du type de terrain. Voulez-vous plus de détails ?');

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id_notification` int(11) NOT NULL,
  `id_client` int(11) NOT NULL,
  `type_notification` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `date_notification` datetime NOT NULL DEFAULT current_timestamp(),
  `lu` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `product`
--

CREATE TABLE `product` (
  `id_product` int(11) NOT NULL,
  `nom_produit` varchar(50) NOT NULL,
  `prix` float NOT NULL,
  `photo` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `type` varchar(50) NOT NULL,
  `disponibilite` enum('disponible','indisponible') NOT NULL DEFAULT 'disponible',
  `quantite` int(11) NOT NULL DEFAULT 0,
  `type_location` enum('louer','non louer') NOT NULL DEFAULT 'non louer',
  `date_disponibilite` date DEFAULT NULL,
  `heure_disponibilite` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `product`
--

INSERT INTO `product` (`id_product`, `nom_produit`, `prix`, `photo`, `description`, `category`, `type`, `disponibilite`, `quantite`, `type_location`, `date_disponibilite`, `heure_disponibilite`) VALUES
(76, 'BALLON CHAMPIONS LEAGUE', 12, '14.jpg', 'ballon champions league 2023', 'adultes', 'ballon', 'disponible', 10, 'non louer', NULL, NULL),
(77, 'Ballon paris', 10, '1.jpg', 'ballon paris saint germain entrainement', 'adultes', 'ballon', 'disponible', 11, 'non louer', NULL, NULL),
(78, 'ballon nike', 15, '2.jpg', 'ballon nike originale 2022', 'adultes', 'ballon', 'disponible', 5, 'non louer', NULL, NULL),
(79, 'ballon mondiale', 15, '3.jpeg', 'ballon mondiale al hilm 2022', 'adultes', 'ballon', 'disponible', 5, 'non louer', NULL, NULL),
(80, 'gant de gardien', 2, '6.jpg', 'gant de gardien kipsta ', 'adultes', 'gant', 'disponible', 10, 'non louer', NULL, NULL),
(81, 'chaussures de foot', 2, '11.jpeg', 'Chaussures De Foot nike original pro', 'adultes', 'chaussure', 'disponible', 5, 'non louer', NULL, NULL),
(84, 'chaussettes', 15, '8.jpg', 'chaussettes mini ', 'adultes', 'chaussure', 'disponible', 50, 'non louer', NULL, NULL),
(85, 'short de foot', 15, '7.jpg', 'short de foot original', 'adultes', 'tenue', 'indisponible', 0, 'non louer', NULL, NULL),
(88, 'chaussures de foot', 2, '5.jpg', 'Chaussures De Foot adidas original pro', 'adultes', 'chaussure', 'disponible', 4, 'non louer', NULL, NULL);

--
-- Déclencheurs `product`
--
DELIMITER $$
CREATE TRIGGER `update_product_availability` BEFORE UPDATE ON `product` FOR EACH ROW BEGIN
    IF NEW.quantite <= 0 THEN
        SET NEW.disponibilite = 'indisponible';
    ELSE
        SET NEW.disponibilite = 'disponible';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

CREATE TABLE `reservation` (
  `id_reservation` int(11) NOT NULL,
  `id_Terrain` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `date_r` date NOT NULL,
  `time_r` time NOT NULL,
  `id_clt` int(11) NOT NULL,
  `etat_reservation` varchar(20) NOT NULL DEFAULT 'en cours',
  `annule_at` datetime DEFAULT NULL,
  `duree` int(11) NOT NULL DEFAULT 60 COMMENT 'Durée en minutes',
  `nombre_joueurs` int(11) NOT NULL DEFAULT 10,
  `type_match` varchar(50) DEFAULT 'amical',
  `statut_paiement` varchar(20) DEFAULT 'en attente',
  `montant_total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `reservation`
--

INSERT INTO `reservation` (`id_reservation`, `id_Terrain`, `nom`, `email`, `phone`, `date_r`, `time_r`, `id_clt`, `etat_reservation`, `annule_at`, `duree`, `nombre_joueurs`, `type_match`, `statut_paiement`, `montant_total`) VALUES
(7, 1, 'anas missoum', 'anas.missoum@gmail.com', '92233973', '2025-04-29', '21:00:00', 1, 'annule', NULL, 60, 10, 'amical', 'en attente', NULL),
(8, 1, 'anas missoum', 'anas.missoum@gmail.com', '92233973', '2025-04-30', '08:00:00', 1, 'annule', NULL, 60, 10, 'amical', 'en attente', NULL),
(9, 4, 'ahmed afli', 'ahmedyassineafli94@gmail.com', '93615609', '2025-05-12', '18:00:00', 2, 'annule', NULL, 60, 10, 'amical', 'en attente', NULL),
(10, 4, 'ahmed afli', 'ahmedyassineafli94@gmail.com', '93615609', '2025-05-30', '22:00:00', 2, 'confirme', NULL, 60, 10, 'amical', 'en attente', NULL),
(11, 4, 'ahmed afli', 'ahmedyassineafli94@gmail.com', '93615609', '2025-05-23', '21:00:00', 2, 'annule', NULL, 60, 10, 'amical', 'en attente', NULL),
(12, 1, 'ahmed afli', 'ahmedyassineafli94@gmail.com', '93615609', '2025-05-13', '08:00:00', 2, 'confirme', NULL, 60, 10, 'amical', 'en attente', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `terrain`
--

CREATE TABLE `terrain` (
  `id_terrain` int(11) NOT NULL,
  `Libelle_Terrain` varchar(255) NOT NULL,
  `disponibilite` varchar(50) NOT NULL DEFAULT 'disponible',
  `prix` decimal(10,2) NOT NULL DEFAULT 50.00,
  `description` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT 'default_terrain.jpg',
  `note` decimal(3,2) DEFAULT 0.00,
  `nombre_avis` int(11) DEFAULT 0,
  `capacite` int(11) NOT NULL DEFAULT 10,
  `surface` varchar(50) NOT NULL DEFAULT 'synthétique',
  `eclairage` tinyint(1) NOT NULL DEFAULT 1,
  `vestiaires` tinyint(1) NOT NULL DEFAULT 1,
  `parking` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `terrain`
--

INSERT INTO `terrain` (`id_terrain`, `Libelle_Terrain`, `disponibilite`, `prix`, `description`, `photo`, `note`, `nombre_avis`, `capacite`, `surface`, `eclairage`, `vestiaires`, `parking`) VALUES
(1, 'Terrain Maracana', 'disponible', '60.00', 'Un terrain mythique inspiré du stade Maracanã de Rio de Janeiro. Surface synthétique de haute qualité, parfait pour les matchs à 5 contre 5.', 'maracana.jpg', '3.50', 2, 10, 'synthétique', 1, 1, 1),
(2, 'Terrain Forest', 'disponible', '55.00', 'Terrain couvert avec une excellente surface synthétique, idéal pour jouer par tous les temps. Éclairage LED de dernière génération.', 'forest.jpg', '4.50', 4, 10, 'synthétique', 1, 1, 1),
(3, 'Terrain San Siro', 'disponible', '65.00', 'Un terrain moderne avec des buts professionnels et un revêtement de qualité supérieure. Parfait pour les matchs compétitifs.', 'san_siro.jpg', '3.00', 1, 10, 'synthétique', 1, 1, 1),
(4, 'Terrain Camp Nou', 'disponible', '70.00', 'Notre plus grand terrain, inspiré du célèbre Camp Nou. Surface synthétique premium et équipements de qualité professionnelle.', 'camp_nou.jpg', '4.50', 2, 10, 'synthétique', 1, 1, 1);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `adminn`
--
ALTER TABLE `adminn`
  ADD PRIMARY KEY (`id_ad`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `avis_terrain`
--
ALTER TABLE `avis_terrain`
  ADD PRIMARY KEY (`id_avis`),
  ADD KEY `id_terrain` (`id_terrain`),
  ADD KEY `id_client` (`id_client`);

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `commande`
--
ALTER TABLE `commande`
  ADD PRIMARY KEY (`id_commande`),
  ADD KEY `id` (`id`),
  ADD KEY `id_reservation` (`id_reservation`);

--
-- Index pour la table `detail_commande`
--
ALTER TABLE `detail_commande`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_commande` (`id_commande`),
  ADD KEY `id_product` (`id_product`);

--
-- Index pour la table `disponibilite_terrain`
--
ALTER TABLE `disponibilite_terrain`
  ADD PRIMARY KEY (`id_disponibilite`),
  ADD KEY `id_terrain` (`id_terrain`);

--
-- Index pour la table `faq_bot`
--
ALTER TABLE `faq_bot`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id_notification`),
  ADD KEY `id_client` (`id_client`);

--
-- Index pour la table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id_product`);

--
-- Index pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`id_reservation`),
  ADD KEY `id_Terrain` (`id_Terrain`),
  ADD KEY `id_clt` (`id_clt`);

--
-- Index pour la table `terrain`
--
ALTER TABLE `terrain`
  ADD PRIMARY KEY (`id_terrain`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `adminn`
--
ALTER TABLE `adminn`
  MODIFY `id_ad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `avis_terrain`
--
ALTER TABLE `avis_terrain`
  MODIFY `id_avis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `client`
--
ALTER TABLE `client`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `commande`
--
ALTER TABLE `commande`
  MODIFY `id_commande` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `detail_commande`
--
ALTER TABLE `detail_commande`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `disponibilite_terrain`
--
ALTER TABLE `disponibilite_terrain`
  MODIFY `id_disponibilite` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `faq_bot`
--
ALTER TABLE `faq_bot`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id_notification` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `product`
--
ALTER TABLE `product`
  MODIFY `id_product` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT pour la table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `id_reservation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `terrain`
--
ALTER TABLE `terrain`
  MODIFY `id_terrain` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `avis_terrain`
--
ALTER TABLE `avis_terrain`
  ADD CONSTRAINT `avis_terrain_ibfk_1` FOREIGN KEY (`id_terrain`) REFERENCES `terrain` (`id_terrain`) ON DELETE CASCADE,
  ADD CONSTRAINT `avis_terrain_ibfk_2` FOREIGN KEY (`id_client`) REFERENCES `client` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `commande`
--
ALTER TABLE `commande`
  ADD CONSTRAINT `commande_ibfk_1` FOREIGN KEY (`id`) REFERENCES `client` (`id`),
  ADD CONSTRAINT `commande_ibfk_2` FOREIGN KEY (`id_reservation`) REFERENCES `reservation` (`id_reservation`);

--
-- Contraintes pour la table `detail_commande`
--
ALTER TABLE `detail_commande`
  ADD CONSTRAINT `detail_commande_ibfk_1` FOREIGN KEY (`id_commande`) REFERENCES `commande` (`id_commande`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_commande_ibfk_2` FOREIGN KEY (`id_product`) REFERENCES `product` (`id_product`);

--
-- Contraintes pour la table `disponibilite_terrain`
--
ALTER TABLE `disponibilite_terrain`
  ADD CONSTRAINT `disponibilite_terrain_ibfk_1` FOREIGN KEY (`id_terrain`) REFERENCES `terrain` (`id_terrain`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `client` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `reservation_ibfk_1` FOREIGN KEY (`id_Terrain`) REFERENCES `terrain` (`id_terrain`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservation_ibfk_2` FOREIGN KEY (`id_clt`) REFERENCES `client` (`id`);

DELIMITER $$
--
-- Évènements
--
CREATE DEFINER=`root`@`localhost` EVENT `cleanup_annule_reservation` ON SCHEDULE EVERY 1 MINUTE STARTS '2025-04-29 19:25:34' ON COMPLETION NOT PRESERVE ENABLE DO DELETE FROM reservation
  WHERE etat_reservation = 'annule'
    AND annule_at IS NOT NULL
    AND annule_at < DATE_SUB(NOW(), INTERVAL 2 MINUTE)$$

DELIMITER ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
