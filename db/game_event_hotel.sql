-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 15 déc. 2026 à 13:52
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

--
-- Base de données : `game_event_hotel`
--

DELIMITER $$
--
-- Fonctions
--
CREATE DEFINER=`dev`@`localhost` FUNCTION `nb_inscrits_evenement` (`id_event` INT) RETURNS INT(11)  BEGIN
	DECLARE nb_inscrits int;
    
    SELECT COUNT(*) INTO nb_inscrits
    FROM inscriptions
    WHERE id_evenement = id_event;
    
    RETURN nb_inscrits;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `evenements`
--

CREATE TABLE `evenements` (
  `id_evenement` int(11) NOT NULL,
  `nom` varchar(70) DEFAULT NULL,
  `description` varchar(70) DEFAULT NULL,
  `places_max` int(11) DEFAULT NULL,
  `date_heure_debut` datetime DEFAULT NULL,
  `date_heure_fin` datetime DEFAULT NULL,
  `date_heure_fin_prevue` datetime DEFAULT NULL,
  `date_heure_debut_prevue` datetime DEFAULT NULL,
  `image_url` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `evenements`
--

INSERT INTO `evenements` (`id_evenement`, `nom`, `description`, `places_max`, `date_heure_debut`, `date_heure_fin`, `date_heure_fin_prevue`, `date_heure_debut_prevue`, `image_url`) VALUES
(1, 'Concert Jazz', 'Soirée jazz au Vieux-Port', 150, NULL, NULL, '2026-09-12 23:00:00', '2026-09-12 20:00:00', 'https://media.istockphoto.com/id/1268226158/fr/photo/jazz-band-jouant-sur-sc%C3%A8ne.jpg?s=612x612&w=0&k=20&c=f_q-ny1cPWYvFTjpTMYtwOnzF1JyJsL4fpteSC8XAp0='),
(2, 'Tournoi Gaming', 'Tournoi e-sport amateur', 64, NULL, NULL, '2026-10-03 20:00:00', '2026-10-03 14:00:00', 'https://media.gettyimages.com/id/2308508933/fr/photo/tokyo-japan-pol-urra-of-spain-competes-during-the-nations-cup-of-the-gran-turismo-world.jpg?s=612x612&w=0&k=20&c=GuNqDcyfA302C2t42gbiR4M_xUMKo0BHI9TmmEtSwhE='),
(3, 'Conférence Cyber', 'Sécurité et réseaux', 100, NULL, NULL, '2026-12-05 17:00:00', '2026-12-05 09:00:00', 'https://www.unite.ai/wp-content/uploads/2026/05/Cybersecurity-Conferences.png'),
(4, 'test', 'Salut ça va ?', 15, NULL, NULL, '2026-12-18 23:30:00', '2026-12-18 20:00:00', './IMG/uploads/886653681_1127645373560528_1885751306597734747_n.jpg'),
(5, 'Atelier Mixage', 'Initiation mixage et mastering', 5, NULL, NULL, '2026-12-14 11:30:00', '2026-12-14 11:25:00', 'https://pokaa.fr/wp-content/uploads/2021/10/wom-x-ateliers-mix-strasbourg-dj-femme-nonbinaire-300x171.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `gestions`
--

CREATE TABLE `gestions` (
  `id_evenement` int(11) NOT NULL,
  `id_organisateur` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `gestions`
--

INSERT INTO `gestions` (`id_evenement`, `id_organisateur`) VALUES
(1, 1),
(1, 2),
(2, 3),
(3, 3),
(3, 4),
(4, 1),
(4, 2),
(4, 28),
(5, 28);

-- --------------------------------------------------------

--
-- Structure de la table `inscriptions`
--

CREATE TABLE `inscriptions` (
  `id_evenement` int(11) NOT NULL,
  `id_spectateur` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `inscriptions`
--

INSERT INTO `inscriptions` (`id_evenement`, `id_spectateur`) VALUES
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(2, 6),
(2, 9),
(2, 10),
(3, 5),
(3, 11),
(3, 12),
(4, 5),
(4, 7),
(4, 8),
(4, 10),
(4, 11),
(4, 29),
(5, 6),
(5, 9),
(5, 12);

-- --------------------------------------------------------

--
-- Structure de la table `organisateurs`
--

CREATE TABLE `organisateurs` (
  `id_organisateur` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `organisateurs`
--

INSERT INTO `organisateurs` (`id_organisateur`) VALUES
(1),
(2),
(3),
(4),
(28);

-- --------------------------------------------------------

--
-- Structure de la table `spectateurs`
--

CREATE TABLE `spectateurs` (
  `id_spectateur` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `spectateurs`
--

INSERT INTO `spectateurs` (`id_spectateur`) VALUES
(5),
(6),
(7),
(8),
(9),
(10),
(11),
(12),
(29);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id_utilisateur` int(11) NOT NULL,
  `nom` varchar(70) DEFAULT NULL,
  `prenom` varchar(70) DEFAULT NULL,
  `mot_de_passe` varchar(100) DEFAULT NULL,
  `email` varchar(70) DEFAULT NULL,
  `num_tel` varchar(70) DEFAULT NULL,
  `date_naiss` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_utilisateur`, `nom`, `prenom`, `mot_de_passe`, `email`, `num_tel`, `date_naiss`) VALUES
(1, 'Martin', 'Lucas', 'test', 'lucas.martin@mail.fr', '0601020304', '1985-03-12'),
(2, 'Bernard', 'Emma', 'test', 'emma.bernard@mail.fr', '0602030405', '1990-07-25'),
(3, 'Dubois', 'Hugo', 'test', 'hugo.dubois@mail.fr', '0603040506', '1982-11-02'),
(4, 'Moreau', 'Chloé', 'test', 'chloe.moreau@mail.fr', '0604050607', '1993-01-30'),
(5, 'Petit', 'Léa', 'test', 'lea.petit@mail.fr', '0605060708', '2001-05-14'),
(6, 'Durand', 'Nathan', 'test', 'nathan.durand@mail.fr', '0606070809', '1999-09-08'),
(7, 'Leroy', 'Manon', 'test', 'manon.leroy@mail.fr', '0607080910', '2003-12-21'),
(8, 'Roux', 'Tom', 'test', 'tom.roux@mail.fr', '0608091011', '1997-04-03'),
(9, 'Fournier', 'Camille', 'test', 'camille.fournier@mail.fr', '0609101112', '2000-08-17'),
(10, 'Girard', 'Enzo', 'test', 'enzo.girard@mail.fr', '0610111213', '2002-02-27'),
(11, 'Lambert', 'Sarah', 'test', 'sarah.lambert@mail.fr', '0611121314', '1995-06-09'),
(12, 'Bonnet', 'Yanis', 'test', 'yanis.bonnet@mail.fr', '0612131415', '1998-10-31'),
(28, 'Vigier', 'Pablo', '9f86d081884c7d659a2feaa0c55ad015a3bf4f1b2b0b822cd15d6c15b0f00a08', 'test@example.com', '0252152565', '2005-05-26'),
(29, NULL, 'Lorenzo', '9f86d081884c7d659a2feaa0c55ad015a3bf4f1b2b0b822cd15d6c15b0f00a08', 'lorenzo.buonocoree@gmail.com', NULL, NULL);

--
-- Déclencheurs `utilisateurs`
--
DELIMITER $$
CREATE TRIGGER `specParDefaut` AFTER INSERT ON `utilisateurs` FOR EACH ROW BEGIN
    INSERT INTO spectateurs(id_spectateur) VALUES (NEW.id_utilisateur);
END
$$
DELIMITER ;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `evenements`
--
ALTER TABLE `evenements`
  ADD PRIMARY KEY (`id_evenement`);

--
-- Index pour la table `gestions`
--
ALTER TABLE `gestions`
  ADD PRIMARY KEY (`id_evenement`,`id_organisateur`),
  ADD KEY `id_organisateur` (`id_organisateur`);

--
-- Index pour la table `inscriptions`
--
ALTER TABLE `inscriptions`
  ADD PRIMARY KEY (`id_evenement`,`id_spectateur`),
  ADD KEY `id_spectateur` (`id_spectateur`);

--
-- Index pour la table `organisateurs`
--
ALTER TABLE `organisateurs`
  ADD KEY `id_organisateur` (`id_organisateur`);

--
-- Index pour la table `spectateurs`
--
ALTER TABLE `spectateurs`
  ADD KEY `id_spectateur` (`id_spectateur`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id_utilisateur`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `evenements`
--
ALTER TABLE `evenements`
  MODIFY `id_evenement` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `gestions`
--
ALTER TABLE `gestions`
  ADD CONSTRAINT `gestions_ibfk_1` FOREIGN KEY (`id_organisateur`) REFERENCES `organisateurs` (`id_organisateur`),
  ADD CONSTRAINT `gestions_ibfk_2` FOREIGN KEY (`id_evenement`) REFERENCES `evenements` (`id_evenement`);

--
-- Contraintes pour la table `inscriptions`
--
ALTER TABLE `inscriptions`
  ADD CONSTRAINT `inscriptions_ibfk_1` FOREIGN KEY (`id_spectateur`) REFERENCES `spectateurs` (`id_spectateur`),
  ADD CONSTRAINT `inscriptions_ibfk_2` FOREIGN KEY (`id_evenement`) REFERENCES `evenements` (`id_evenement`);

--
-- Contraintes pour la table `organisateurs`
--
ALTER TABLE `organisateurs`
  ADD CONSTRAINT `organisateurs_ibfk_1` FOREIGN KEY (`id_organisateur`) REFERENCES `utilisateurs` (`id_utilisateur`);

--
-- Contraintes pour la table `spectateurs`
--
ALTER TABLE `spectateurs`
  ADD CONSTRAINT `spectateurs_ibfk_1` FOREIGN KEY (`id_spectateur`) REFERENCES `utilisateurs` (`id_utilisateur`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
