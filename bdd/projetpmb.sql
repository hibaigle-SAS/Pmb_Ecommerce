-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 24 juil. 2025 à 00:19
-- Version du serveur : 10.4.22-MariaDB
-- Version de PHP : 8.0.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `projetpmb`
--

-- --------------------------------------------------------

--
-- Structure de la table `administrateurs`
--

CREATE TABLE `administrateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mot_de_passe` varchar(255) DEFAULT NULL,
  `cree_le` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure de la table `agences`
--

CREATE TABLE `agences` (
  `id_agence` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `agences`
--

INSERT INTO `agences` (`id_agence`, `nom`) VALUES
(1, 'Goma'),
(2, 'Beni'),
(3, 'Butembo'),
(4, 'Butembo'),
(5, 'Kinshasa'),
(6, 'Bunia');

-- --------------------------------------------------------

--
-- Structure de la table `caisse`
--

CREATE TABLE `caisse` (
  `id` int(11) NOT NULL,
  `nomCaisse` varchar(100) NOT NULL,
  `pourcentage` float NOT NULL,
  `recette` float DEFAULT 0,
  `depense` float DEFAULT 0,
  `balance` float DEFAULT 0,
  `dette` float DEFAULT 0,
  `montant` float DEFAULT 0,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `caisse`
--

INSERT INTO `caisse` (`id`, `nomCaisse`, `pourcentage`, `recette`, `depense`, `balance`, `dette`, `montant`, `date`) VALUES
(1, 'Fonctionnement', 10, 167.5, 0, 178.5, 420, 6, '2024-11-12'),
(2, 'Investissement', 90, 1537.5, 0, 1606.5, 0, 58, '2024-11-12');

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `catalogue`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `catalogue` (
`id_commande` bigint(20)
,`status` varchar(50)
,`agence` varchar(50)
,`id_catalogue` bigint(20)
,`idProduit` bigint(20)
,`nomProduit` varchar(100)
,`prixVente` float
,`quantite` int(11)
,`total` float
);

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `cataloguereq`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `cataloguereq` (
`idReq` bigint(20)
,`agenceSource` varchar(50)
,`agenceCible` varchar(50)
,`idCatReq` bigint(20)
,`idProduit` bigint(20)
,`nomProduit` varchar(100)
,`prixAchat` float
,`prixVente` float
,`quantite` float
,`total` float
);

-- --------------------------------------------------------

--
-- Structure de la table `catalogue_commande`
--

CREATE TABLE `catalogue_commande` (
  `id` bigint(20) NOT NULL,
  `id_commande` bigint(20) NOT NULL,
  `idProduit` bigint(20) NOT NULL,
  `prixVente` float DEFAULT 0,
  `quantite` int(11) DEFAULT 0,
  `total` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `catalogue_commande`
--

INSERT INTO `catalogue_commande` (`id`, `id_commande`, `idProduit`, `prixVente`, `quantite`, `total`) VALUES
(3, 1, 6, 45, 2, 90),
(4, 1, 2, 40, 1, 40),
(9, 2, 2, 40, 1, 40),
(10, 3, 15, 45, 3, 135),
(11, 4, 35, 100, 1, 100),
(13, 4, 6, 45, 2, 90),
(14, 5, 28, 100, 2, 200),
(15, 5, 6, 45, 2, 90),
(16, 5, 2, 40, 1, 40),
(17, 5, 6, 45, 2, 90),
(18, 6, 6, 45, 2, 90),
(19, 6, 2, 40, 2, 80);

-- --------------------------------------------------------

--
-- Structure de la table `catalogue_requisition`
--

CREATE TABLE `catalogue_requisition` (
  `id` bigint(20) NOT NULL,
  `idReq` bigint(20) NOT NULL,
  `idProduit` bigint(20) NOT NULL,
  `prixAchat` float NOT NULL,
  `prixVente` float NOT NULL,
  `quantite` float NOT NULL,
  `total` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `catalogue_requisition`
--

INSERT INTO `catalogue_requisition` (`id`, `idReq`, `idProduit`, `prixAchat`, `prixVente`, `quantite`, `total`) VALUES
(1, 1, 1, 25, 45, 2, 90),
(2, 1, 14, 20, 40, 2, 80),
(3, 2, 6, 25, 45, 2, 90),
(4, 3, 1, 25, 45, 6, 270);

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `id` bigint(20) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `agence` varchar(50) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`id`, `nom`, `agence`, `date`) VALUES
(1, 'Appareil', 'Goma', '2024-04-09'),
(2, 'reactif', 'Goma', '2024-04-13'),
(3, 'Appareil', 'Beni', '2024-04-09'),
(4, 'reactif', 'Beni', '2024-04-09'),
(5, 'Appareil', 'Butembo', '2024-04-09'),
(6, 'reactif', 'Butembo', '2024-04-09'),
(7, 'Appareil', 'Bunia', '2024-04-09'),
(8, 'reactif', 'Bunia', '2024-04-09'),
(9, 'Appareil', 'Kinshasa', '2024-04-09'),
(10, 'reactif', 'Kinshasa', '2024-04-09');

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `id` bigint(20) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `agence` varchar(100) NOT NULL,
  `telephone` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id`, `nom`, `agence`, `telephone`, `email`, `created`) VALUES
(1, 'hopital_de_kyeshero', 'Goma', '0998956985', '', '2024-04-09'),
(2, 'Bethesta', 'Goma', '0998956985', '', '2024-04-09'),
(4, 'BAMBA', 'Beni', '0998956985', 'hd@gmail.com', '2024-04-23'),
(6, 'christelle b', 'Butembo', '0998956985', 'blondy@gmail.com', '2024-04-23'),
(7, 'ChristobalMok', 'Bunia', '0887766554', 'hd@gmail.com', '2024-04-23'),
(8, 'BAMBA MUGOLI Christelle', 'Kinshasa', '0998956985', 'christellebambaolivia@gmail.com', '2024-11-13'),
(9, 'olv olv', 'Bunia', '0998956988', 'admin@gmail.com', '2024-11-13'),
(10, 'BAMBA MUGOLI Christelle', 'Goma', '0998956985', 'christellebambaolivia@gmail.com', '2024-11-15'),
(11, 'Cristobal', 'Goma', '09989569857', 'Cristobal@gmail.com', '2025-05-20');

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `cmd`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `cmd` (
`id` bigint(20)
,`agence` varchar(50)
,`status` varchar(50)
,`vente` varchar(20)
,`dateCmd` date
,`nom` varchar(100)
);

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

CREATE TABLE `commande` (
  `id` bigint(20) NOT NULL,
  `idclient` bigint(20) NOT NULL,
  `agence` varchar(50) NOT NULL,
  `vente` varchar(20) NOT NULL,
  `status` varchar(50) NOT NULL,
  `dateCmd` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `commande`
--

INSERT INTO `commande` (`id`, `idclient`, `agence`, `vente`, `status`, `dateCmd`) VALUES
(1, 10, 'Goma', 'NonConfimée', 'Validée', '2024-11-15'),
(2, 10, 'Goma', 'Confirmée', 'Validée', '2024-11-15'),
(3, 8, 'Kinshasa', 'Confirmée', 'Validée', '2024-11-15'),
(5, 10, 'Goma', 'Confirmée', 'Validée', '2025-02-08'),
(6, 11, 'Goma', 'Confirmée', 'Validée', '2025-05-20');

-- --------------------------------------------------------

--
-- Structure de la table `commande_user`
--

CREATE TABLE `commande_user` (
  `id` bigint(20) NOT NULL,
  `id_user` bigint(20) NOT NULL,
  `total` float NOT NULL DEFAULT 0,
  `date_cmd` datetime DEFAULT current_timestamp(),
  `statut` varchar(50) DEFAULT 'en attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `commande_user`
--

INSERT INTO `commande_user` (`id`, `id_user`, `total`, `date_cmd`, `statut`) VALUES
(1, 1, 600, '2025-07-15 14:44:07', 'Valider'),
(2, 1, 140, '2025-07-15 15:49:46', 'en attente'),
(3, 1, 145, '2025-07-15 16:00:30', 'en attente'),
(4, 1, 10045, '2025-07-15 16:02:34', 'en attente'),
(5, 1, 190, '2025-07-23 03:13:04', 'en attente'),
(6, 1, 90, '2025-07-23 03:33:52', 'en attente');

-- --------------------------------------------------------

--
-- Structure de la table `commission`
--

CREATE TABLE `commission` (
  `id` bigint(20) NOT NULL,
  `pourcentage` float DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `commission`
--

INSERT INTO `commission` (`id`, `pourcentage`) VALUES
(1, 1);

-- --------------------------------------------------------

--
-- Structure de la table `contenus`
--

CREATE TABLE `contenus` (
  `id` int(11) NOT NULL,
  `titre` varchar(100) DEFAULT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `contenu` text DEFAULT NULL,
  `mis_a_jour_le` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `facture`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `facture` (
`id_commande` bigint(20)
,`nom` varchar(100)
,`agence` varchar(50)
,`idProduit` bigint(20)
,`nomProduit` varchar(100)
,`prixVente` float
,`quantite` int(11)
,`dateCmd` date
);

-- --------------------------------------------------------

--
-- Structure de la table `historiquecaisse`
--

CREATE TABLE `historiquecaisse` (
  `id` bigint(20) NOT NULL,
  `libelle` varchar(100) NOT NULL,
  `statut` varchar(100) NOT NULL,
  `agence` varchar(50) NOT NULL,
  `montant` float DEFAULT 0,
  `commission` float DEFAULT 0,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `historiquecaisse`
--

INSERT INTO `historiquecaisse` (`id`, `libelle`, `statut`, `agence`, `montant`, `commission`, `date`) VALUES
(1, 'ApprovisionnementProduit', 'Dépense', 'Goma', 600, 0, '2024-01-09'),
(2, 'ApprovisionnementProduit', 'Dépense', 'Goma', 600, 0, '2024-01-09'),
(3, 'ApprovisionnementProduit', 'Dépense', 'Goma', 1250, 0, '2024-02-09'),
(4, 'ApprovisionnementProduit', 'Dépense', 'Goma', 500, 0, '2024-02-09'),
(5, 'ApprovisionnementProduit', 'Dépense', 'Goma', 400, 0, '2024-03-09'),
(6, 'ApprovisionnementProduit', 'Dépense', 'Goma', 600, 0, '2024-03-09'),
(7, 'ApprovisionnementProduit', 'Dépense', 'Goma', 9744, 0, '2024-04-09'),
(8, 'VenteProduit', 'Récette', 'Goma', 270, 2.7, '2024-04-09'),
(9, 'ApprovisionnementProduit', 'Dépense', 'Beni', 400, 0, '2024-07-09'),
(10, 'ApprovisionnementProduit', 'Dépense', 'Beni', 900, 0, '2024-07-09'),
(11, 'ApprovisionnementProduit', 'Dépense', 'Beni', 500, 0, '2024-08-09'),
(12, 'ApprovisionnementProduit', 'Dépense', 'Butembo', 400, 0, '2024-08-09'),
(13, 'ApprovisionnementProduit', 'Dépense', 'Butembo', 500, 0, '2024-09-09'),
(14, 'ApprovisionnementProduit', 'Dépense', 'Butembo', 600, 0, '2024-09-09'),
(15, 'ApprovisionnementProduit', 'Dépense', 'Bunia', 600, 0, '2024-10-09'),
(16, 'ApprovisionnementProduit', 'Dépense', 'Bunia', 400, 0, '2024-10-09'),
(17, 'ApprovisionnementProduit', 'Dépense', 'Bunia', 750, 0, '2024-11-09'),
(18, 'ApprovisionnementProduit', 'Dépense', 'Kinshasa', 600, 0, '2024-04-09'),
(19, 'ApprovisionnementProduit', 'Dépense', 'Kinshasa', 600, 0, '2024-04-09'),
(20, 'ApprovisionnementProduit', 'Dépense', 'Kinshasa', 625, 0, '2024-04-09'),
(21, 'PaiementCredit', 'Payé', 'Goma', 70, 0, '2024-04-09'),
(22, 'PaiementCredit', 'Payé', 'Goma', 50, 0, '2024-04-09'),
(23, 'PaiementCredit', 'Payé', 'Goma', 50, 0, '2024-06-09'),
(24, 'PaiementCredit', 'Payé', 'Goma', 50, 0, '2024-06-09'),
(25, 'ApprovisionnementProduit', 'Dépense', 'Goma', 66, 0, '2024-06-09'),
(26, 'ApprovisionnementProduit', 'Dépense', 'Goma', 224, 0, '2024-06-09'),
(27, 'Transport', 'Retrait', 'Goma', 5, 0, '2024-05-05'),
(28, 'Réamenagement', 'Fonctionnement', '', 5, 0, '2024-05-10'),
(29, 'Réaménagement', 'Investissement', 'Goma', 5, 0, '2024-05-10'),
(30, 'Réamenagement', 'Fonctionnement', 'Goma', 5, 0, '2024-05-10'),
(31, 'VenteProduit', 'Récette', 'Goma', 270, 0, '2024-04-15'),
(32, 'VenteProduit', 'Récette', 'Goma', 270, 2.7, '2024-04-15'),
(33, 'PaiementCredit', 'Payé', 'Goma', 70, 0, '2024-04-15'),
(34, 'PaiementCredit', 'Payé', 'Goma', 100, 0, '2024-04-15'),
(35, 'PaiementCredit', 'Payé', 'Goma', 100, 0, '2024-04-15'),
(36, 'PaiementCredit', 'Payé', 'Goma', 20, 0, '2024-05-11'),
(37, 'VenteProduit', 'Récette', 'Goma', 90, 0.9, '2024-11-11'),
(38, 'Transport', 'Retrait', 'Goma', 6, 0, '2024-11-12'),
(39, 'Transport', 'Retrait', 'Goma', 58, 0, '2024-11-12'),
(40, 'ApprovisionnementProduit', 'Dépense', 'Butembo', 896, 0, '2024-11-14'),
(41, 'VenteProduit', 'Récette', 'Kinshasa', 135, 0, '2024-11-15'),
(42, 'VenteProduit', 'Récette', 'Goma', 40, 0, '2024-11-15'),
(43, 'ApprovisionnementProduit', 'Dépense', 'Goma', 160, 0, '2024-11-26'),
(44, 'ApprovisionnementProduit', 'Dépense', 'Goma', 672, 0, '2024-11-26'),
(45, 'ApprovisionnementProduit', 'Dépense', 'Goma', 2400, 0, '2024-11-30'),
(46, 'ApprovisionnementProduit', 'Dépense', 'Goma', 2400, 0, '2024-11-30'),
(47, 'ApprovisionnementProduit', 'Dépense', 'Goma', 226800, 0, '2024-11-30'),
(48, 'ApprovisionnementProduit', 'Dépense', 'Goma', 226688, 0, '2024-11-30'),
(49, 'ApprovisionnementProduit', 'Dépense', 'Goma', 2400, 0, '2024-11-30'),
(50, 'ApprovisionnementProduit', 'Dépense', 'Goma', 226800, 0, '2024-11-30'),
(51, 'ApprovisionnementProduit', 'Dépense', 'Goma', 226800, 0, '2024-11-30'),
(52, 'ApprovisionnementProduit', 'Dépense', 'Goma', 226688, 0, '2024-11-30'),
(53, 'ApprovisionnementProduit', 'Dépense', 'Goma', 226688, 0, '2024-11-30'),
(54, 'ApprovisionnementProduit', 'Dépense', 'Goma', 2400, 0, '2024-11-30'),
(55, 'ApprovisionnementProduit', 'Dépense', 'Goma', 2400, 0, '2024-11-30'),
(56, 'ApprovisionnementProduit', 'Dépense', 'Goma', 2400, 0, '2024-11-30'),
(57, 'ApprovisionnementProduit', 'Dépense', 'Goma', 2400, 0, '2024-11-30'),
(58, 'ApprovisionnementProduit', 'Dépense', 'Goma', 2400, 0, '2024-11-30'),
(59, 'ApprovisionnementProduit', 'Dépense', 'Goma', 160, 0, '2024-11-30'),
(60, 'ApprovisionnementProduit', 'Dépense', 'Goma', 160, 0, '2024-11-30'),
(61, 'ApprovisionnementProduit', 'Dépense', 'Goma', 672, 0, '2024-11-30'),
(62, 'PaiementCredit', 'Payé', 'Goma', 30, 0, '2025-01-11'),
(63, 'PaiementCredit', 'Payé', 'Goma', 70, 0, '2025-05-20'),
(64, 'PaiementCredit', 'Payé', 'Goma', 50, 0, '2025-05-20'),
(65, 'PaiementCredit', 'Payé', 'Goma', 50, 0, '2025-05-20'),
(66, 'ApprovisionnementProduit', 'Dépense', '', 400, 0, '2025-07-23'),
(67, 'ApprovisionnementProduit', 'Dépense', '5', 400, 0, '2025-07-23'),
(68, 'ApprovisionnementProduit', 'Dépense', '5', 400, 0, '2025-07-23');

-- --------------------------------------------------------

--
-- Structure de la table `marques`
--

CREATE TABLE `marques` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure de la table `paiementcredit`
--

CREATE TABLE `paiementcredit` (
  `id` bigint(20) NOT NULL,
  `idVente` bigint(20) NOT NULL,
  `idclient` bigint(20) NOT NULL,
  `montant` float DEFAULT 0,
  `agence` varchar(50) NOT NULL,
  `datePaiement` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `paiementcredit`
--

INSERT INTO `paiementcredit` (`id`, `idVente`, `idclient`, `montant`, `agence`, `datePaiement`) VALUES
(1, 2, 2, 70, 'Goma', '2024-04-09'),
(2, 2, 2, 50, 'Goma', '2024-04-09'),
(3, 2, 2, 50, 'Goma', '2024-04-09'),
(4, 2, 2, 50, 'Goma', '2024-04-09'),
(5, 5, 2, 70, 'Goma', '2024-04-15'),
(6, 5, 2, 100, 'Goma', '2024-04-15'),
(7, 5, 2, 100, 'Goma', '2024-04-15'),
(8, 2, 2, 20, 'Goma', '2024-05-11'),
(9, 2, 10, 30, 'Goma', '2025-01-11'),
(10, 10, 11, 70, 'Goma', '2025-05-20'),
(11, 10, 11, 50, 'Goma', '2025-05-20'),
(12, 10, 11, 50, 'Goma', '2025-05-20');

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `paiementcredits`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `paiementcredits` (
`id` bigint(20)
,`idclient` bigint(20)
,`idVente` bigint(20)
,`nom` varchar(100)
,`montant` float
,`agence` varchar(50)
,`datePaiement` date
);

-- --------------------------------------------------------

--
-- Structure de la table `panier`
--

CREATE TABLE `panier` (
  `id` bigint(20) NOT NULL,
  `id_commande` bigint(20) NOT NULL,
  `id_produit` bigint(20) NOT NULL,
  `quantite` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `panier`
--

INSERT INTO `panier` (`id`, `id_commande`, `id_produit`, `quantite`) VALUES
(1, 1, 101, 2),
(2, 1, 102, 1),
(3, 2, 1, 2),
(4, 2, 2, 1),
(5, 3, 5, 2),
(6, 3, 6, 1),
(7, 4, 5, 200),
(8, 4, 6, 1),
(9, 5, 5, 3),
(10, 5, 7, 1),
(11, 6, 5, 1),
(12, 6, 7, 1);

-- --------------------------------------------------------

--
-- Structure de la table `panier_tmp`
--

CREATE TABLE `panier_tmp` (
  `id` bigint(20) NOT NULL,
  `id_user` bigint(20) NOT NULL,
  `id_produit` bigint(20) NOT NULL,
  `quantite` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `panier_tmp`
--

INSERT INTO `panier_tmp` (`id`, `id_user`, `id_produit`, `quantite`) VALUES
(1, 1, 1, 2),
(3, 1, 2, 3000);

-- --------------------------------------------------------

--
-- Structure de la table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(100) DEFAULT NULL,
  `token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure de la table `prime`
--

CREATE TABLE `prime` (
  `id` bigint(20) NOT NULL,
  `montant` float NOT NULL,
  `commission` float NOT NULL,
  `user` varchar(50) NOT NULL,
  `agence` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `etat` varchar(20) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `prime`
--

INSERT INTO `prime` (`id`, `montant`, `commission`, `user`, `agence`, `status`, `etat`, `date`) VALUES
(1, 270, 2.7, 'Gestionnaire_Vente', 'Goma', 'NonAccorder', 'Cash', '2024-04-09'),
(6, 270, 2.7, 'Gestionnaire_Vente', 'Goma', 'NonAccorder', 'Cash', '2024-04-09'),
(7, 270, 2.7, 'Gestionnaire_Vente', 'Goma', 'NonAccorder', 'Crédit', '2024-04-09'),
(9, 270, 2.7, 'Gestionnaire_Vente', 'Goma', 'NonAccorder', 'Cash', '2024-04-15'),
(10, 270, 2.7, 'Gestionnaire_Vente', 'Goma', 'NonAccorder', 'Credit', '2024-04-15'),
(11, 90, 0.9, 'Gestionnaire_Vente', 'Goma', 'NonAccorder', 'Cash', '2024-11-11'),
(14, 420, 4.2, 'SuperAdmin', 'Goma', 'NonAccorder', 'Credit', '2025-02-08'),
(15, 170, 1.7, 'Gestionnaire_Vente', 'Goma', 'NonAccorder', 'Credit', '2025-05-20');

-- --------------------------------------------------------

--
-- Structure de la table `produit`
--

CREATE TABLE `produit` (
  `id` bigint(20) NOT NULL,
  `nomProduit` varchar(100) NOT NULL,
  `id_categorie` int(11) NOT NULL,
  `id_agence` int(11) NOT NULL,
  `prixAchat` float NOT NULL,
  `prixVente` float NOT NULL,
  `quantite` float NOT NULL,
  `qtReq` int(11) NOT NULL,
  `stock` varchar(50) NOT NULL,
  `statut` varchar(50) NOT NULL,
  `libelle` varchar(50) NOT NULL,
  `total` float NOT NULL,
  `date` date NOT NULL,
  `date_expiration` date DEFAULT NULL,
  `description_produit` text NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `produit`
--

INSERT INTO `produit` (`id`, `nomProduit`, `id_categorie`, `id_agence`, `prixAchat`, `prixVente`, `quantite`, `qtReq`, `stock`, `statut`, `libelle`, `total`, `date`, `date_expiration`, `description_produit`, `image`) VALUES
(1, 'Incubateur', 2, 1, 30, 50, 4, 89, 'Normal', 'Dépense', 'Approvisionnement', 200, '2024-04-09', NULL, '', NULL),
(2, 'Calcium ggg', 1, 2, 20, 40, 4, 9, 'Normal', 'Dépense', 'Approvisionnement', -200, '2024-04-09', NULL, '', NULL),
(3, 'Hepatite bv', 4, 2, 25, 45, 10, 1, 'Normal', 'Dépense', 'Approvisionnement', 450, '2024-04-09', NULL, '', NULL),
(4, 'Incubateur', 4, 1, 20, 50, 16, 4, 'Normal', 'Dépense', 'Approvisionnement', 800, '2024-04-09', NULL, '', NULL),
(5, 'calcium sgm h', 5, 6, 30, 50, 28, 2, 'Normal', 'Dépense', 'Approvisionnement', 1400, '2024-04-09', NULL, '', NULL),
(6, 'Hepatite mn', 1, 3, 25, 45, 4, 11, 'Normal', 'Dépense', 'Approvisionnement', 180, '2024-04-09', NULL, '', NULL),
(7, 'Incubateur gv', 5, 4, 20, 40, 20, 0, 'Normal', 'Dépense', 'Approvisionnement', 800, '2024-04-09', NULL, '', NULL),
(8, 'Calcium n bn', 3, 4, 25, 45, 14, 6, 'Normal', 'Dépense', 'Approvisionnement', 630, '2024-04-09', '2025-03-31', '                                                                                Description                        ', NULL),
(10, 'Incubateur', 8, 5, 20, 40, 30, 0, 'Normal', 'Dépense', 'Approvisionnement', 1200, '2024-04-09', NULL, '', NULL),
(11, 'Calcium', 7, 1, 20, 40, 20, 0, 'Normal', 'Dépense', 'Approvisionnement', 800, '2024-04-09', NULL, '', NULL),
(12, 'Hepatite', 8, 1, 25, 45, 30, 0, 'Normal', 'Dépense', 'Approvisionnement', 1350, '2024-04-09', NULL, '', NULL),
(13, 'Incubateur', 9, 3, 30, 50, 20, 0, 'Normal', 'Dépense', 'Approvisionnement', 1000, '2024-04-09', NULL, '', NULL),
(14, 'Calcium', 9, 3, 20, 40, 28, 2, 'Normal', 'Dépense', 'Approvisionnement', 1120, '2024-04-09', NULL, '', NULL),
(15, 'Hepatite mn', 10, 2, 25, 45, 20, 2, 'Normal', 'Dépense', 'Approvisionnement', 900, '2024-04-09', '2025-03-30', 'desc                                                                        ', 'images/Capture.PNG'),
(16, 'Paracetamol bmn', 10, 2, 112, 1245, 8, 0, 'Normal', 'Dépense', 'Approvisionnement', 9960, '2024-11-14', NULL, '', NULL),
(25, 'Fanta', 2, 4, 112, 348, 2025, 0, 'Normal', 'Dépense', 'Approvisionnement', 704700, '2024-11-30', '0000-00-00', 'k', 'images/Capture2.PNG'),
(26, 'Fanta', 1, 6, 112, 348, 2024, 0, 'Normal', 'Dépense', 'Approvisionnement', 704352, '2024-11-30', '0000-00-00', 'jljn', 'images/Capture7.PNG'),
(27, 'Fanta', 2, 4, 112, 348, 2024, 0, 'Normal', 'Dépense', 'Approvisionnement', 704352, '2024-11-30', '0000-00-00', 'jn ', 'Array'),
(28, 'ProduitX', 10, 5, 80, 100, 28, 0, 'Normal', 'Dépense', 'Approvisionnement', 2800, '2024-11-30', '2025-07-24', '                                                        Description                                                ', 'images/Capture.PNG'),
(29, 'ProduitX', 2, 6, 80, 100, 30, 0, 'Normal', 'Dépense', 'Approvisionnement', 3000, '2024-11-30', '0000-00-00', 'Description', 'Array'),
(30, 'ProduitX', 10, 5, 80, 100, 30, 0, 'Normal', 'Dépense', 'Approvisionnement', 3000, '2024-11-30', '2026-09-24', '                                                                                                                Description                                                                                                ', 'images/Capture.PNG'),
(31, 'ProduitX', 2, 1, 80, 100, 30, 0, 'Normal', 'Dépense', 'Approvisionnement', 3000, '2024-11-30', '0000-00-00', 'Description', 'images/Photo_Passport.PNG'),
(32, 'ProduitX', 1, 1, 80, 100, 30, 0, 'Normal', 'Dépense', 'Approvisionnement', 3000, '2024-11-30', '0000-00-00', 'Description', 'images/Photo_Passport.PNG'),
(33, 'ProduitXr', 2, 2, 80, 100, 2, 0, 'Normal', 'Dépense', 'Approvisionnement', 200, '2024-11-30', '2024-12-29', '                            Description    lorem                    ', 'images/Photo_Passport.PNG'),
(34, 'ProduitX', 9, 4, 80, 100, 2, 0, 'Normal', 'Dépense', 'Approvisionnement', 200, '2024-11-30', '2025-02-28', '                            Description                        ', 'images/Capture2.PNG'),
(35, 'ProduitXvv b', 8, 3, 80, 100, 2, 0, 'Normal', 'Dépense', 'Approvisionnement', 200, '2024-11-30', '2025-01-30', '                                                lorem    ', 'images/Capture7.PNG'),
(38, 'insilune', 9, 5, 20, 30, 20, 0, 'Normal', 'Dépense', 'Approvisionnement', 600, '2025-07-23', '2026-01-23', '                                                        lorem                                      ', 'images/Capture.PNG');

-- --------------------------------------------------------

--
-- Structure de la table `promotions`
--

CREATE TABLE `promotions` (
  `id` int(11) NOT NULL,
  `produit_id` int(11) DEFAULT NULL,
  `pourcentage_reduction` int(11) DEFAULT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `promotions`
--

INSERT INTO `promotions` (`id`, `produit_id`, `pourcentage_reduction`, `date_debut`, `date_fin`) VALUES
(1, 2, 30, '2025-07-22', '2025-08-22');

-- --------------------------------------------------------

--
-- Structure de la table `refresh_token`
--

CREATE TABLE `refresh_token` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `refresh_token` longtext NOT NULL,
  `expiry` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `refresh_token`
--

INSERT INTO `refresh_token` (`id`, `user_id`, `refresh_token`, `expiry`, `created_at`) VALUES
(2, 1, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzUxMiJ9.eyJpYXQiOiIxOC0wNy0yMDIzIDAxOjE2OjI5IiwiaXNzIjoibG9jYWxob3N0IiwiZXhwIjoiMTgtMDctMjAyMyAwMToyNjoyOSIsInVzZXJOYW1lIjoiaF9tYWhhbmF5In0.2xmwpq4HXX7oZe_HoQzclOxWgYP_kpWtGMVgjQZdIzbEvU5rMuQaVxqreFvd6d5Rw93EKNhThX1pjFv3UQymqA', '18-07-2023 01:26:29', '2023-07-17 15:16:29');

-- --------------------------------------------------------

--
-- Structure de la table `requisition`
--

CREATE TABLE `requisition` (
  `id` bigint(20) NOT NULL,
  `agenceSource` varchar(50) NOT NULL,
  `agenceCible` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `livraison` varchar(50) NOT NULL,
  `dateValidate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `requisition`
--

INSERT INTO `requisition` (`id`, `agenceSource`, `agenceCible`, `date`, `livraison`, `dateValidate`) VALUES
(1, 'Goma', 'Kinshasa', '2024-11-12', 'Confirmée', '2024-11-12'),
(2, 'Beni', 'Goma', '2024-11-23', 'Confirmée', '2024-11-23'),
(3, 'Goma', 'Beni', '2024-11-23', 'Confirmée', '2024-11-23'),
(4, 'Goma', '', '2024-11-25', 'NonConfirmée', '0000-00-00');

-- --------------------------------------------------------

--
-- Structure de la table `stock_agence`
--

CREATE TABLE `stock_agence` (
  `id_stock` bigint(20) NOT NULL,
  `id_agence` int(11) NOT NULL,
  `id_produit` bigint(20) NOT NULL,
  `quantite` int(11) NOT NULL,
  `date_ajout` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `agence` varchar(50) NOT NULL,
  `role` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `created` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `agence`, `role`, `password`, `created`) VALUES
(1, 'SuperAdmin', 'superadmin@gmail.com', 'Goma', 'Admin', 'YWRtaW4=', '2023-11-15'),
(2, 'bonane', 'bonane@gmail.com', 'Butembo', 'Vendeur', 'MTIzNDU=', '2023-12-21'),
(3, 'jampy', 'jampy@gmail.com', 'Beni', 'Vendeur', 'MTIzNDU=', '2023-12-21'),
(4, 'Blondy Bwira', 'blondy@gmail.com', 'Goma', 'Admin', 'MTIzNDU=', '2024-02-03'),
(5, 'Jason', 'Jason@gmail.com', 'Kinshasa', 'Vendeur', 'MTIzNDU=', '2024-02-03'),
(6, 'GestionnaireStock', 'gestgoma@gmail.com', 'Goma', 'GestionnaireStock', 'MTIzNDU=', '2024-03-24'),
(7, 'GestionnaireStock', 'gestbeni@gmail.com', 'Beni', 'GestionnaireStock', 'MTIzNDU=', '2024-03-24'),
(8, 'GestionnaireStock', 'gestbutembo@gmail.com', 'Butembo', 'GestionnaireStock', 'MTIzNDU=', '2024-03-24'),
(9, 'GestionnaireStock', 'gestkin@gmail.com', 'Kinshasa', 'GestionnaireStock', 'MTIzNDU=', '2024-03-24'),
(10, 'GestionnaireStock', 'gestbunia@gmail.com', 'Bunia', 'GestionnaireStock', 'MTIzNDU=', '2024-03-24'),
(11, 'Caissier', 'caissier@gmail.com', 'Goma', 'Caissier', 'MTIzNDU=', '2024-03-24'),
(12, 'Gerant', 'gerantgoma@gmail.com', 'Goma', 'Gerant', 'MTIzNDU=', '2024-03-24'),
(13, 'Gerant', 'gerantbeni@gmail.com', 'Beni', 'Gerant', 'MTIzNDU=', '2024-03-24'),
(14, 'Gerant', 'gerantbutembo@gmail.com', 'Butembo', 'Gerant', 'MTIzNDU=', '2024-03-24'),
(15, 'Gerant', 'gerantkin@gmail.com', 'Kinshasa', 'Gerant', 'MTIzNDU=', '2024-03-24'),
(16, 'Gerant', 'gerantbunia@gmail.com', 'Bunia', 'Gerant', 'MTIzNDU=', '2024-03-24'),
(17, 'Gestionnaire_Vente', 'Vendeurgoma@gmail.com', 'Goma', 'Vendeur', 'MTIzNDU=', '2024-03-24'),
(18, 'Gestionnaire_Vente', 'Vendeurbeni@gmail.com', 'Beni', 'Vendeur', 'MTIzNDU=', '2024-03-24'),
(19, 'Gestionnaire_Vente', 'Vendeurbutembo@gmail.com', 'Butembo', 'Vendeur', 'MTIzNDU=', '2024-03-24'),
(20, 'Gestionnaire_Vente', 'Vendeurkin@gmail.com', 'Kinshasa', 'Vendeur', 'MTIzNDU=', '2024-03-24'),
(21, 'Gestionnaire_Vente', 'Vendeurbunia@gmail.com', 'Bunia', 'Vendeur', 'MTIzNDU=', '2024-03-24'),
(22, 'Olivia ', 'blon@gmail.com', 'Goma', 'Vendeur', 'MTIzNDU=', '2024-03-28'),
(23, 'Blondy Bwira', 'blo@gmail.com', 'Goma', 'Aucun_Acces', 'MTIzNDU=', '2024-03-28'),
(24, 'Kavota', 'alicekavota2@gmail.com', 'Goma', 'Aucun_Acces', 'MDQwMw==', '2024-04-29'),
(25, 'BAMBA MUGOLI Christelle', 'christellebambaolivia@gmail.com', 'Goma', 'Admin', 'MTIzNDU=', '2024-11-14');

-- --------------------------------------------------------

--
-- Structure de la table `users_tokens`
--

CREATE TABLE `users_tokens` (
  `id` int(11) NOT NULL,
  `logins` varchar(255) NOT NULL,
  `pswd` varchar(255) NOT NULL,
  `token` longtext NOT NULL,
  `token_expires` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `users_tokens`
--

INSERT INTO `users_tokens` (`id`, `logins`, `pswd`, `token`, `token_expires`, `created_at`, `update_at`) VALUES
(1, 'pmb', '7f41153e66ac0ccc62e8415a73d71c0a9d6f1ef0', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzUxMiJ9.eyJpYXQiOiIxOC0wNy0yMDIzIDAxOjE2OjI5IiwiaXNzIjoibG9jYWxob3N0IiwiZXhwIjoiMTgtMDctMjAyMyAwMToxNjoyOSIsImxvZ2lucyI6ImhfbWFoYW5heSIsInBhc3N3b3JkIjoiN2Y0MTE1M2U2NmFjMGNjYzYyZTg0MTVhNzNkNzFjMGE5ZDZmMWVmMCJ9.thQ31VsbnHA4pzixikOBIQ1RGbfTtIY5N2qrGRIe7F1f5U54zW6NdWItVtTu7a0ne-lr8wx1mHK0U6LzmbVpQQ', '18-07-2023 01:16:29', '2023-07-17 13:07:06', '2023-07-17 13:07:06');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `mot_de_passe` varchar(255) DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `prenom`, `email`, `telephone`, `mot_de_passe`, `date`) VALUES
(1, 'Basilaa', 'Ayanee', 'ayanee@mail.com', '+2434567880', '7c222fb2927d828af22f592134e8932480637c0d', '2025-07-07 20:07:18');

-- --------------------------------------------------------

--
-- Structure de la table `vente`
--

CREATE TABLE `vente` (
  `id` bigint(20) NOT NULL,
  `idcommande` bigint(20) NOT NULL,
  `total` float DEFAULT 0,
  `typePaiement` varchar(50) NOT NULL,
  `commission` int(11) NOT NULL,
  `agence` varchar(50) NOT NULL,
  `status` varchar(11) DEFAULT NULL,
  `dateVente` date NOT NULL DEFAULT current_timestamp(),
  `user` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `vente`
--

INSERT INTO `vente` (`id`, `idcommande`, `total`, `typePaiement`, `commission`, `agence`, `status`, `dateVente`, `user`) VALUES
(1, 1, 270, 'Cash', 1, 'Goma', 'Payé', '2024-04-09', 'Gestionnaire_Vente'),
(2, 2, 0, 'Credit', 1, 'Goma', 'Payé', '2024-11-26', 'Gestionnaire_Vente'),
(3, 2, 270, 'Cash', 0, 'Goma', 'Payé', '2024-11-26', 'Gestionnaire_Vente'),
(4, 2, 270, 'Cash', 1, 'Goma', 'Payé', '2024-04-15', 'Gestionnaire_Vente'),
(5, 2, 0, 'Credit', 1, 'Goma', 'Payé', '2024-04-15', 'Gestionnaire_Vente'),
(6, 3, 90, 'Cash', 1, 'Goma', 'Payé', '2024-11-11', 'Gestionnaire_Vente'),
(7, 3, 135, 'Cash', 0, 'Kinshasa', 'Payé', '2024-11-15', 'SuperAdmin'),
(8, 2, 40, 'Cash', 0, 'Goma', 'Payé', '2024-11-15', 'SuperAdmin'),
(9, 5, 420, 'Credit', 1, 'Goma', 'Non Payé', '2025-02-08', 'SuperAdmin'),
(10, 6, 0, 'Credit', 1, 'Goma', 'Payé', '2025-05-20', 'Gestionnaire_Vente');

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `ventes`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `ventes` (
`id` bigint(20)
,`idcommande` bigint(20)
,`total` float
,`typePaiement` varchar(50)
,`commission` int(11)
,`agence` varchar(50)
,`status` varchar(11)
,`dateVente` date
,`user` varchar(50)
,`idclient` bigint(20)
,`nom` varchar(100)
);

-- --------------------------------------------------------

--
-- Structure de la table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` bigint(20) NOT NULL,
  `id_user` bigint(20) NOT NULL,
  `id_produit` bigint(20) NOT NULL,
  `date_ajout` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `wishlist`
--

INSERT INTO `wishlist` (`id`, `id_user`, `id_produit`, `date_ajout`) VALUES
(2, 1, 3, '2025-07-21 01:05:57'),
(3, 1, 6, '2025-07-21 01:10:58');

-- --------------------------------------------------------

--
-- Structure de la vue `catalogue`
--
DROP TABLE IF EXISTS `catalogue`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `catalogue`  AS SELECT `commande`.`id` AS `id_commande`, `commande`.`status` AS `status`, `commande`.`agence` AS `agence`, `catalogue_commande`.`id` AS `id_catalogue`, `produit`.`id` AS `idProduit`, `produit`.`nomProduit` AS `nomProduit`, `catalogue_commande`.`prixVente` AS `prixVente`, `catalogue_commande`.`quantite` AS `quantite`, `catalogue_commande`.`total` AS `total` FROM ((`catalogue_commande` join `commande` on(`catalogue_commande`.`id_commande` = `commande`.`id`)) join `produit` on(`catalogue_commande`.`idProduit` = `produit`.`id`)) ;

-- --------------------------------------------------------

--
-- Structure de la vue `cataloguereq`
--
DROP TABLE IF EXISTS `cataloguereq`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `cataloguereq`  AS SELECT `requisition`.`id` AS `idReq`, `requisition`.`agenceSource` AS `agenceSource`, `requisition`.`agenceCible` AS `agenceCible`, `catalogue_requisition`.`id` AS `idCatReq`, `produit`.`id` AS `idProduit`, `produit`.`nomProduit` AS `nomProduit`, `catalogue_requisition`.`prixAchat` AS `prixAchat`, `catalogue_requisition`.`prixVente` AS `prixVente`, `catalogue_requisition`.`quantite` AS `quantite`, `catalogue_requisition`.`total` AS `total` FROM ((`catalogue_requisition` join `requisition` on(`catalogue_requisition`.`idReq` = `requisition`.`id`)) join `produit` on(`catalogue_requisition`.`idProduit` = `produit`.`id`)) ;

-- --------------------------------------------------------

--
-- Structure de la vue `cmd`
--
DROP TABLE IF EXISTS `cmd`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `cmd`  AS SELECT `commande`.`id` AS `id`, `commande`.`agence` AS `agence`, `commande`.`status` AS `status`, `commande`.`vente` AS `vente`, `commande`.`dateCmd` AS `dateCmd`, `client`.`nom` AS `nom` FROM (`commande` join `client` on(`commande`.`idclient` = `client`.`id`)) ;

-- --------------------------------------------------------

--
-- Structure de la vue `facture`
--
DROP TABLE IF EXISTS `facture`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `facture`  AS SELECT `catalogue_commande`.`id_commande` AS `id_commande`, `client`.`nom` AS `nom`, `commande`.`agence` AS `agence`, `catalogue_commande`.`idProduit` AS `idProduit`, `produit`.`nomProduit` AS `nomProduit`, `catalogue_commande`.`prixVente` AS `prixVente`, `catalogue_commande`.`quantite` AS `quantite`, `commande`.`dateCmd` AS `dateCmd` FROM (((`client` join `commande`) join `catalogue_commande`) join `produit`) WHERE `client`.`id` = `commande`.`idclient` AND `catalogue_commande`.`id_commande` = `commande`.`id` AND `catalogue_commande`.`idProduit` = `produit`.`id` ;

-- --------------------------------------------------------

--
-- Structure de la vue `paiementcredits`
--
DROP TABLE IF EXISTS `paiementcredits`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `paiementcredits`  AS SELECT `paiementcredit`.`id` AS `id`, `client`.`id` AS `idclient`, `paiementcredit`.`idVente` AS `idVente`, `client`.`nom` AS `nom`, `paiementcredit`.`montant` AS `montant`, `paiementcredit`.`agence` AS `agence`, `paiementcredit`.`datePaiement` AS `datePaiement` FROM (`client` join `paiementcredit`) WHERE `client`.`id` = `paiementcredit`.`idclient` ;

-- --------------------------------------------------------

--
-- Structure de la vue `ventes`
--
DROP TABLE IF EXISTS `ventes`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `ventes`  AS SELECT `vente`.`id` AS `id`, `vente`.`idcommande` AS `idcommande`, `vente`.`total` AS `total`, `vente`.`typePaiement` AS `typePaiement`, `vente`.`commission` AS `commission`, `vente`.`agence` AS `agence`, `vente`.`status` AS `status`, `vente`.`dateVente` AS `dateVente`, `vente`.`user` AS `user`, `commande`.`idclient` AS `idclient`, `client`.`nom` AS `nom` FROM ((`vente` join `commande` on(`vente`.`idcommande` = `commande`.`id`)) join `client` on(`commande`.`idclient` = `client`.`id`)) ;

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
-- Index pour la table `agences`
--
ALTER TABLE `agences`
  ADD PRIMARY KEY (`id_agence`);

--
-- Index pour la table `caisse`
--
ALTER TABLE `caisse`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `catalogue_commande`
--
ALTER TABLE `catalogue_commande`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `catalogue_requisition`
--
ALTER TABLE `catalogue_requisition`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `commande`
--
ALTER TABLE `commande`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `commande_user`
--
ALTER TABLE `commande_user`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `commission`
--
ALTER TABLE `commission`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `contenus`
--
ALTER TABLE `contenus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Index pour la table `historiquecaisse`
--
ALTER TABLE `historiquecaisse`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `marques`
--
ALTER TABLE `marques`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `paiementcredit`
--
ALTER TABLE `paiementcredit`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `panier`
--
ALTER TABLE `panier`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `panier_tmp`
--
ALTER TABLE `panier_tmp`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user` (`id_user`);

--
-- Index pour la table `prime`
--
ALTER TABLE `prime`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `produit`
--
ALTER TABLE `produit`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- Index pour la table `refresh_token`
--
ALTER TABLE `refresh_token`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_t` (`user_id`);

--
-- Index pour la table `requisition`
--
ALTER TABLE `requisition`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `stock_agence`
--
ALTER TABLE `stock_agence`
  ADD PRIMARY KEY (`id_stock`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users_tokens`
--
ALTER TABLE `users_tokens`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `vente`
--
ALTER TABLE `vente`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `wishlist`
--
ALTER TABLE `wishlist`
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
-- AUTO_INCREMENT pour la table `agences`
--
ALTER TABLE `agences`
  MODIFY `id_agence` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `caisse`
--
ALTER TABLE `caisse`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `catalogue_commande`
--
ALTER TABLE `catalogue_commande`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `catalogue_requisition`
--
ALTER TABLE `catalogue_requisition`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `client`
--
ALTER TABLE `client`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `commande`
--
ALTER TABLE `commande`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `commande_user`
--
ALTER TABLE `commande_user`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `contenus`
--
ALTER TABLE `contenus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `historiquecaisse`
--
ALTER TABLE `historiquecaisse`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT pour la table `marques`
--
ALTER TABLE `marques`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `paiementcredit`
--
ALTER TABLE `paiementcredit`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `panier`
--
ALTER TABLE `panier`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `panier_tmp`
--
ALTER TABLE `panier_tmp`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `prime`
--
ALTER TABLE `prime`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `produit`
--
ALTER TABLE `produit`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT pour la table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `refresh_token`
--
ALTER TABLE `refresh_token`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `requisition`
--
ALTER TABLE `requisition`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `stock_agence`
--
ALTER TABLE `stock_agence`
  MODIFY `id_stock` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT pour la table `users_tokens`
--
ALTER TABLE `users_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `vente`
--
ALTER TABLE `vente`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
