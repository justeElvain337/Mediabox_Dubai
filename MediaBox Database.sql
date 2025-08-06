-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:8889
-- Généré le : ven. 12 jan. 2024 à 14:37
-- Version du serveur : 5.7.39
-- Version de PHP : 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `MediaBox`
--

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `name_admin` text NOT NULL,
  `last_name_admin` text NOT NULL,
  `email_admin` text NOT NULL,
  `password_admin` text NOT NULL,
  `numero_admin` int(20) NOT NULL,
  `pays_admin` text NOT NULL,
  `date_de_naissance` text NOT NULL,
  `date_admin` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`id_admin`, `name_admin`, `last_name_admin`, `email_admin`, `password_admin`, `numero_admin`, `pays_admin`, `date_de_naissance`, `date_admin`) VALUES
(1, 'ndizeye', 'Jerome', 'Jerome@gmail.com', '123456789', 61117417, 'Burundi', '09/06/1998', '2024-01-11');

-- --------------------------------------------------------

--
-- Structure de la table `Blogs`
--

CREATE TABLE `Blogs` (
  `id_Blog` int(225) NOT NULL,
  `Image` blob NOT NULL,
  `name` text NOT NULL,
  `size` int(20) NOT NULL,
  `type` text NOT NULL,
  `title_Blog` mediumtext NOT NULL,
  `text_Blog` longtext NOT NULL,
  `categories_Blog` text NOT NULL,
  `date_Blog` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `Blogs`
--

INSERT INTO `Blogs` (`id_Blog`, `Image`, `name`, `size`, `type`, `title_Blog`, `text_Blog`, `categories_Blog`, `date_Blog`) VALUES
(1, 0x2f4170706c69636174696f6e732f4d414d502f746d702f7068702f706870443064315966, 'FmDBjRkXECEE0Hr.jpeg', 329513, 'image/jpeg', 'occasion d\'échanger des enjeux de transformation digitale', '<p><span class=\"selectable-text copyable-text\">Ce fut une occasion d\'échanger autour des enjeux de transformation digitale au #Burundi ainsi que des défis du secteur des télécommunications en général et de l\'informatique en particulier</span><br></p>', 'Blog', '2023-09-13 11:48:29.000000'),
(2, 0x2f4170706c69636174696f6e732f4d414d502f746d702f7068702f706870733748356a68, 'FhBc0OoWAAMX8qD.jpeg', 362744, 'image/jpeg', 'L’Internet of Things (IoT) ', '<p><b>Contenu descriptif IOT</b></p><p>L\'Internet des objets&nbsp; (the) Internet of Things ou IoT) est l\'interconnexion entre l’internet et des objets, des lieux et des environnements physiques. Il est également définit comme une « infrastructure mondiale pour la société de l\'information, qui permet de disposer de services évolués en interconnectant des objets (physiques ou virtuels) grâce aux technologies de l\'information et de la communication interopérables existantes ou en évolution.&nbsp;</p><p><b>Fonctionnement de l’IOT<br></b>L’Internet of Things (IoT) permet l’interconnexion des différents objets intelligents via l’Internet. Ainsi, pour son fonctionnement, plusieurs systèmes technologiques sont nécessaires. Citons quelques exemples de ces technologies. L’IoT désigne diverses solutions techniques (RFID, WSN/, M2M, etc.) qui permettent d’identifier des objets, de capter, stocker, traiter, et transférer des données dans les environnements physiques, mais aussi entre des contextes physiques et des univers virtuels.</p><p><b>RFID (Radio Frequency Identification)</b></p><p>Le terme RFID englobe toutes les technologies qui utilisent les ondes radio pour identifier automatiquement des objets ou des personnes. C’est une technologie qui permet de mémoriser et de récupérer des informations à distance grâce à une étiquette qui émet des ondes radio. Il s’agit d’une méthode utilisée pour transférer les données des étiquettes à des objets, ou pour identifier les objets à distance. L’étiquette contient des informations stockées électroniquement pouvant être lues à distance.</p><p><b>WSN (Wireless Sensor Network)<br></b>C’est un ensemble de nœuds qui communiquent sans fil et qui sont organisés en un réseau coopératif. Chaque nœud possède une capacité de traitement et peut contenir différents types de mémoires, un émetteur-récepteur RF et une source d\'alimentation, comme il peut aussi tenir compte des divers capteurs et des actionneurs. Comme son nom l’indique, le WSN constitue alors un réseau de capteurs sans fil qui peut être une technologie nécessaire au fonctionnement de l’IoT.</p>', 'Blog', '2023-09-13 14:22:16.000000');

-- --------------------------------------------------------

--
-- Structure de la table `CaseStudy`
--

CREATE TABLE `CaseStudy` (
  `id_Casestudy` int(200) NOT NULL,
  `Image` blob NOT NULL,
  `name` text NOT NULL,
  `size` int(30) NOT NULL,
  `type` text NOT NULL,
  `Title_Casestudy` text NOT NULL,
  `Date_Casestudy` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `CaseStudy`
--

INSERT INTO `CaseStudy` (`id_Casestudy`, `Image`, `name`, `size`, `type`, `Title_Casestudy`, `Date_Casestudy`) VALUES
(3, 0x2f4170706c69636174696f6e732f4d414d502f746d702f7068702f70687079476d563377, 'CRAFTING A STRONG BRAND STRATEGY.pdf', 1072264, 'application/pdf', 'CRAFTING A STRONG BRAND STRATEGY', '2023-08-03 12:40:32'),
(7, 0x2f4170706c69636174696f6e732f4d414d502f746d702f7068702f706870646f49646842, 'MediaBox.bi_ SEO Dashboard _ Semrush.pdf', 1053310, 'application/pdf', 'semrush', '2023-08-03 13:10:08'),
(9, 0x2f4170706c69636174696f6e732f4d414d502f746d702f7068702f706870586a7243714a, 'BGF Mobile.pdf', 6747597, 'application/pdf', 'BGF Mobil', '2023-08-03 13:33:51');

-- --------------------------------------------------------

--
-- Structure de la table `Comment`
--

CREATE TABLE `Comment` (
  `id_Comment` int(20) NOT NULL,
  `Comment` longtext NOT NULL,
  `name_Comment` text NOT NULL,
  `email_Comment` text NOT NULL,
  `date_Comment` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `Comment`
--

INSERT INTO `Comment` (`id_Comment`, `Comment`, `name_Comment`, `email_Comment`, `date_Comment`) VALUES
(1, 'hello', 'pierre lokombe', 'pierrelokombe22@gmail.com', '2023-06-17 10:16:39'),
(2, 'hello', 'pierre lokombe', 'pierrelokombe22@gmail.com', '2023-06-17 10:26:35'),
(3, 'Good job', 'Ange salumu', 'Angesalumu@gmail.com', '2023-06-17 10:29:28'),
(4, 'mmmm', 'mmmmm', 'pierrelokombe22@gmail.com', '2023-06-17 15:38:17');

-- --------------------------------------------------------

--
-- Structure de la table `CompanyProfil`
--

CREATE TABLE `CompanyProfil` (
  `Id_company` int(11) NOT NULL,
  `Name` text NOT NULL,
  `Postname` text NOT NULL,
  `Email` text NOT NULL,
  `Numbers` int(10) NOT NULL,
  `Date_Naissance` text NOT NULL,
  `Genres` text NOT NULL,
  `Status` text NOT NULL,
  `Country` text NOT NULL,
  `Ville` text NOT NULL,
  `Business` text NOT NULL,
  `Message` longtext NOT NULL,
  `Date_Entree` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `CompanyProfil`
--

INSERT INTO `CompanyProfil` (`Id_company`, `Name`, `Postname`, `Email`, `Numbers`, `Date_Naissance`, `Genres`, `Status`, `Country`, `Ville`, `Business`, `Message`, `Date_Entree`) VALUES
(1, 'pierre lokombe', 'berthelot', 'pierrelokombe22@gmail.com', 61117417, '2000-06-09', 'Homme', 'Worker', 'Burundi', 'bujumbura', 'socco', 'hello', '2023-07-03 11:42:24'),
(2, 'pierre lokombe', 'berthelot', 'pierrelokombe22@gmail.com', 61117417, '2000-06-09', 'Homme', 'Worker', 'Burundi', 'bujumbura', 'socco', 'hello', '2023-07-03 11:47:20'),
(3, 'pierre', ' lokombe', 'pierrelokombe22@gmail.com', 61117417, '2023-07-08', 'Homme', 'Worker', 'Burundi', 'bujumbura', 'MediaBox', 'Hello', '2023-07-05 13:06:01'),
(4, 'pierre', 'lokombe', 'pierrelokombe22@gmail.com', 61117417, 'Homme', 'Homme', 'Student', 'Burundi', 'bujumbura', 'socco', 'bonsoir mamam', '2023-07-06 14:36:49');

-- --------------------------------------------------------

--
-- Structure de la table `Messages`
--

CREATE TABLE `Messages` (
  `id_Messages` int(220) NOT NULL,
  `Name` text NOT NULL,
  `Email` text NOT NULL,
  `Message` text NOT NULL,
  `DateMessage` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `Messages`
--

INSERT INTO `Messages` (`id_Messages`, `Name`, `Email`, `Message`, `DateMessage`) VALUES
(1, 'pierre lokombe', 'pierrelokombe22@gmail.com', 'Bonjour mediabox', '2023-09-13 15:44:07'),
(2, 'Chaddry mberecuti', 'Chaddry@gmail.com', 'Pour toute demande de renseignements ou de collaboration, ou pour découvrir comment MEDIABOX peut vous aider dans votre parcours numérique, veuillez nous contacter.', '2023-09-13 16:38:45'),
(3, 'lokombe josue', 'lokombejosue@gmail.com', 'Hello MEDIABOX peut vous aider dans votre parcours numérique, veuillez nous contacter.', '2023-09-13 17:04:14'),
(4, 'pierre lokombe', 'pierrelokombe22@gmail.com', 'saluttt', '2023-09-25 14:15:07'),
(5, 'Dan Lewis', 'danlewis@gmail.com', 'Bonjour Mediabox', '2023-11-17 17:04:39');

-- --------------------------------------------------------

--
-- Structure de la table `Postuler`
--

CREATE TABLE `Postuler` (
  `Id_postuler` int(11) NOT NULL,
  `Nom` text NOT NULL,
  `Prenom` varchar(30) NOT NULL,
  `Email` text NOT NULL,
  `Numero` int(20) NOT NULL,
  `Genres` text NOT NULL,
  `Pays` text NOT NULL,
  `Villes` text NOT NULL,
  `Adresse` text NOT NULL,
  `Doc` blob NOT NULL,
  `name` text NOT NULL,
  `size` int(20) NOT NULL,
  `type` text NOT NULL,
  `Messages` longtext NOT NULL,
  `Date_Envoyer` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `Postuler`
--

INSERT INTO `Postuler` (`Id_postuler`, `Nom`, `Prenom`, `Email`, `Numero`, `Genres`, `Pays`, `Villes`, `Adresse`, `Doc`, `name`, `size`, `type`, `Messages`, `Date_Envoyer`) VALUES
(1, 'lokombe', 'pierre', 'pierrelokombe22@gmail.com', 61117417, 'Homme', 'Burundi', 'bujumbura', 'burundi', 0x2f4170706c69636174696f6e732f4d414d502f746d702f7068702f706870574135724d44, 'F5livY2WIAA6Ikd.jpeg', 353818, 'image/jpeg', 'Bonjour', '2023-09-15 12:33:18'),
(2, 'lokombe', 'pierre', 'pierrelokombe22@gmail.com', 61117417, 'Homme', 'Burundi', 'bujumbura', 'burundi', 0x2f4170706c69636174696f6e732f4d414d502f746d702f7068702f7068704e6b4b557047, 'F5livY2WIAA6Ikd.jpeg', 353818, 'image/jpeg', 'Bonjour', '2023-09-15 12:34:29'),
(3, 'lokombe', 'pierre', 'pierrelokombe22@gmail.com', 61117417, 'Homme', 'Burundi', 'bujumbura', 'burundi', 0x2f4170706c69636174696f6e732f4d414d502f746d702f7068702f70687064726d557878, 'F5livY2WIAA6Ikd.jpeg', 353818, 'image/jpeg', 'Bonjour', '2023-09-15 12:36:12'),
(4, 'sakina', 'lokombe', 'sakinalokombe22@gmail.com', 66794933, 'Femme', 'Burundi', 'bujumbura', 'burundi', 0x2f4170706c69636174696f6e732f4d414d502f746d702f7068702f706870577138373059, 'Contenu descriptif IOT (1).docx', 109053, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'loremmdndk djkdnjkfle djd', '2023-09-15 15:31:27');

-- --------------------------------------------------------

--
-- Structure de la table `Projets`
--

CREATE TABLE `Projets` (
  `id_Projets` int(225) NOT NULL,
  `Image` blob NOT NULL,
  `name` text NOT NULL,
  `size` int(20) NOT NULL,
  `type` text NOT NULL,
  `title_Projets` mediumtext NOT NULL,
  `text_Projets` longtext NOT NULL,
  `date_Projets` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `Projets`
--

INSERT INTO `Projets` (`id_Projets`, `Image`, `name`, `size`, `type`, `title_Projets`, `text_Projets`, `date_Projets`) VALUES
(3, 0x2f4170706c69636174696f6e732f4d414d502f746d702f7068702f70687072487a6b6c4a, 'DSC_5379.JPG', 213384, 'image/jpeg', 'Plateforme d’enregistrement des participants et de réservation des stands pour la deuxième édition de l’EARTE ', '<p class=\"selectable-text copyable-text iq0m558w g0rxnol2\" dir=\"ltr\"><span class=\"selectable-text copyable-text\">Le gouvernement du Burundi accueillera la 2eme édition du Forum d\'Exposition Economique de l\'EAC du 23 au 27 septembre 2022 avec comme thème:\" La communauté Est-Africaine, une destination de rêve touristique.\"</span></p><p class=\"selectable-text copyable-text iq0m558w g0rxnol2\" dir=\"ltr\"><span class=\"selectable-text copyable-text\">C\'est dans ce cadre qu’INGOMAG a approché Mediabox, spécialisée dans la mise en place d’un système d’enregistrement, paiement en ligne et de gestion des profils lors du forum économique est africain pour mettre en place un système d’enregistrement, de réservations des stands et de paiement en ligne.</span></p><p class=\"selectable-text copyable-text iq0m558w g0rxnol2\" dir=\"ltr\"><span class=\"selectable-text copyable-text\">Le système mise en place aura les fonctionnalités suivantes :</span></p><ul><li><span class=\"selectable-text copyable-text\">Enregistrement des participants</span></li><li><span class=\"selectable-text copyable-text\">Réservation des stands</span></li><li><span class=\"selectable-text copyable-text\">Paiement en ligne des stands</span></li><li><span class=\"selectable-text copyable-text\">Réservation des hôtels</span></li><li><span class=\"selectable-text copyable-text\">Prise de rendez-vous en ligne des tests Covid 19</span></li><li><span class=\"selectable-text copyable-text\">Octroi des autorisations spéciales pour les journalistes et agents de sécurité</span></li></ul>', '2023-09-14 12:07:33.000000');

-- --------------------------------------------------------

--
-- Structure de la table `publication`
--

CREATE TABLE `publication` (
  `id_publication` int(11) NOT NULL,
  `date_publication` datetime NOT NULL,
  `lien_publication` text NOT NULL,
  `categories_publication` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `publication`
--

INSERT INTO `publication` (`id_publication`, `date_publication`, `lien_publication`, `categories_publication`) VALUES
(2, '2023-09-12 15:04:41', '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6126.197134201796!2d55.674709546206564!3d25.27869996305959!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ef5929a229f1c75%3A0xb28ae30eb6bb813a!2sSharjah%20Media%20City%20(Shams%20Free%20Zone)!5e0!3m2!1sfr!2sbi!4v1754483442800!5m2!1sfr!2sbi" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>', 'Facebook'),
(3, '2023-09-12 16:04:36', '<blockquote class=\"instagram-media\" data-instgrm-captioned data-instgrm-permalink=\"https://www.instagram.com/p/CjSFeILNbi6/?utm_source=ig_embed&amp;utm_campaign=loading\" data-instgrm-version=\"14\" style=\" background:#FFF; border:0; border-radius:3px; box-shadow:0 0 1px 0 rgba(0,0,0,0.5),0 1px 10px 0 rgba(0,0,0,0.15); margin: 1px; max-width:540px; min-width:326px; padding:0; width:99.375%; width:-webkit-calc(100% - 2px); width:calc(100% - 2px);\"><div style=\"padding:16px;\"> <a href=\"https://www.instagram.com/p/CjSFeILNbi6/?utm_source=ig_embed&amp;utm_campaign=loading\" style=\" background:#FFFFFF; line-height:0; padding:0 0; text-align:center; text-decoration:none; width:100%;\" target=\"_blank\"> <div style=\" display: flex; flex-direction: row; align-items: center;\"> <div style=\"background-color: #F4F4F4; border-radius: 50%; flex-grow: 0; height: 40px; margin-right: 14px; width: 40px;\"></div> <div style=\"display: flex; flex-direction: column; flex-grow: 1; justify-content: center;\"> <div style=\" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; margin-bottom: 6px; width: 100px;\"></div> <div style=\" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; width: 60px;\"></div></div></div><div style=\"padding: 19% 0;\"></div> <div style=\"display:block; height:50px; margin:0 auto 12px; width:50px;\"><svg width=\"50px\" height=\"50px\" viewBox=\"0 0 60 60\" version=\"1.1\" xmlns=\"https://www.w3.org/2000/svg\" xmlns:xlink=\"https://www.w3.org/1999/xlink\"><g stroke=\"none\" stroke-width=\"1\" fill=\"none\" fill-rule=\"evenodd\"><g transform=\"translate(-511.000000, -20.000000)\" fill=\"#000000\"><g><path d=\"M556.869,30.41 C554.814,30.41 553.148,32.076 553.148,34.131 C553.148,36.186 554.814,37.852 556.869,37.852 C558.924,37.852 560.59,36.186 560.59,34.131 C560.59,32.076 558.924,30.41 556.869,30.41 M541,60.657 C535.114,60.657 530.342,55.887 530.342,50 C530.342,44.114 535.114,39.342 541,39.342 C546.887,39.342 551.658,44.114 551.658,50 C551.658,55.887 546.887,60.657 541,60.657 M541,33.886 C532.1,33.886 524.886,41.1 524.886,50 C524.886,58.899 532.1,66.113 541,66.113 C549.9,66.113 557.115,58.899 557.115,50 C557.115,41.1 549.9,33.886 541,33.886 M565.378,62.101 C565.244,65.022 564.756,66.606 564.346,67.663 C563.803,69.06 563.154,70.057 562.106,71.106 C561.058,72.155 560.06,72.803 558.662,73.347 C557.607,73.757 556.021,74.244 553.102,74.378 C549.944,74.521 548.997,74.552 541,74.552 C533.003,74.552 532.056,74.521 528.898,74.378 C525.979,74.244 524.393,73.757 523.338,73.347 C521.94,72.803 520.942,72.155 519.894,71.106 C518.846,70.057 518.197,69.06 517.654,67.663 C517.244,66.606 516.755,65.022 516.623,62.101 C516.479,58.943 516.448,57.996 516.448,50 C516.448,42.003 516.479,41.056 516.623,37.899 C516.755,34.978 517.244,33.391 517.654,32.338 C518.197,30.938 518.846,29.942 519.894,28.894 C520.942,27.846 521.94,27.196 523.338,26.654 C524.393,26.244 525.979,25.756 528.898,25.623 C532.057,25.479 533.004,25.448 541,25.448 C548.997,25.448 549.943,25.479 553.102,25.623 C556.021,25.756 557.607,26.244 558.662,26.654 C560.06,27.196 561.058,27.846 562.106,28.894 C563.154,29.942 563.803,30.938 564.346,32.338 C564.756,33.391 565.244,34.978 565.378,37.899 C565.522,41.056 565.552,42.003 565.552,50 C565.552,57.996 565.522,58.943 565.378,62.101 M570.82,37.631 C570.674,34.438 570.167,32.258 569.425,30.349 C568.659,28.377 567.633,26.702 565.965,25.035 C564.297,23.368 562.623,22.342 560.652,21.575 C558.743,20.834 556.562,20.326 553.369,20.18 C550.169,20.033 549.148,20 541,20 C532.853,20 531.831,20.033 528.631,20.18 C525.438,20.326 523.257,20.834 521.349,21.575 C519.376,22.342 517.703,23.368 516.035,25.035 C514.368,26.702 513.342,28.377 512.574,30.349 C511.834,32.258 511.326,34.438 511.181,37.631 C511.035,40.831 511,41.851 511,50 C511,58.147 511.035,59.17 511.181,62.369 C511.326,65.562 511.834,67.743 512.574,69.651 C513.342,71.625 514.368,73.296 516.035,74.965 C517.703,76.634 519.376,77.658 521.349,78.425 C523.257,79.167 525.438,79.673 528.631,79.82 C531.831,79.965 532.853,80.001 541,80.001 C549.148,80.001 550.169,79.965 553.369,79.82 C556.562,79.673 558.743,79.167 560.652,78.425 C562.623,77.658 564.297,76.634 565.965,74.965 C567.633,73.296 568.659,71.625 569.425,69.651 C570.167,67.743 570.674,65.562 570.82,62.369 C570.966,59.17 571,58.147 571,50 C571,41.851 570.966,40.831 570.82,37.631\"></path></g></g></g></svg></div><div style=\"padding-top: 8px;\"> <div style=\" color:#3897f0; font-family:Arial,sans-serif; font-size:14px; font-style:normal; font-weight:550; line-height:18px;\">Voir cette publication sur Instagram</div></div><div style=\"padding: 12.5% 0;\"></div> <div style=\"display: flex; flex-direction: row; margin-bottom: 14px; align-items: center;\"><div> <div style=\"background-color: #F4F4F4; border-radius: 50%; height: 12.5px; width: 12.5px; transform: translateX(0px) translateY(7px);\"></div> <div style=\"background-color: #F4F4F4; height: 12.5px; transform: rotate(-45deg) translateX(3px) translateY(1px); width: 12.5px; flex-grow: 0; margin-right: 14px; margin-left: 2px;\"></div> <div style=\"background-color: #F4F4F4; border-radius: 50%; height: 12.5px; width: 12.5px; transform: translateX(9px) translateY(-18px);\"></div></div><div style=\"margin-left: 8px;\"> <div style=\" background-color: #F4F4F4; border-radius: 50%; flex-grow: 0; height: 20px; width: 20px;\"></div> <div style=\" width: 0; height: 0; border-top: 2px solid transparent; border-left: 6px solid #f4f4f4; border-bottom: 2px solid transparent; transform: translateX(16px) translateY(-4px) rotate(30deg)\"></div></div><div style=\"margin-left: auto;\"> <div style=\" width: 0px; border-top: 8px solid #F4F4F4; border-right: 8px solid transparent; transform: translateY(16px);\"></div> <div style=\" background-color: #F4F4F4; flex-grow: 0; height: 12px; width: 16px; transform: translateY(-4px);\"></div> <div style=\" width: 0; height: 0; border-top: 8px solid #F4F4F4; border-left: 8px solid transparent; transform: translateY(-4px) translateX(8px);\"></div></div></div> <div style=\"display: flex; flex-direction: column; flex-grow: 1; justify-content: center; margin-bottom: 24px;\"> <div style=\" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; margin-bottom: 6px; width: 224px;\"></div> <div style=\" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; width: 144px;\"></div></div></a><p style=\" color:#c9c8cd; font-family:Arial,sans-serif; font-size:14px; line-height:17px; margin-bottom:0; margin-top:8px; overflow:hidden; padding:8px 0 7px; text-align:center; text-overflow:ellipsis; white-space:nowrap;\"><a href=\"https://www.instagram.com/p/CjSFeILNbi6/?utm_source=ig_embed&amp;utm_campaign=loading\" style=\" color:#c9c8cd; font-family:Arial,sans-serif; font-size:14px; font-style:normal; font-weight:normal; line-height:17px; text-decoration:none;\" target=\"_blank\">Une publication partagée par Mediabox (@mediabox16)</a></p></div></blockquote> <script async src=\"//www.instagram.com/embed.js\"></script>', 'Instagram'),
(4, '2023-09-12 16:07:55', '<blockquote class=\"twitter-tweet\"><p lang=\"fr\" dir=\"ltr\"><a href=\"https://twitter.com/mediabox16?ref_src=twsrc%5Etfw\">@mediabox16</a> choisit l&#39;agence de communication <a href=\"https://twitter.com/MediaBox_Africa?ref_src=twsrc%5Etfw\">@MediaBox_Africa</a> pour assurer sa comm. Pendant un an, tous les efforts seront concentrés sur la mise en place des stratégies de contenu, de mise sur le marché et de marketing de ses produits et services<a href=\"https://twitter.com/hashtag/TurikumweBirashoboka?src=hash&amp;ref_src=twsrc%5Etfw\">#TurikumweBirashoboka</a><a href=\"https://twitter.com/hashtag/Digital?src=hash&amp;ref_src=twsrc%5Etfw\">#Digital</a> <a href=\"https://t.co/7ZlZZw4pGE\">pic.twitter.com/7ZlZZw4pGE</a></p>&mdash; Mediabox, Entreprise de Services Numériques (@mediabox16) <a href=\"https://twitter.com/mediabox16/status/1684996852553318400?ref_src=twsrc%5Etfw\">July 28, 2023</a></blockquote> <script async src=\"https://platform.twitter.com/widgets.js\" charset=\"utf-8\"></script>', 'Twiter'),
(5, '2024-01-12 16:26:59', '<blockquote class=\"twitter-tweet\"><p lang=\"fr\" dir=\"ltr\">Dans le cadre du projet de mise en place du Suivi-évaluation temps réel de l&#39;exécution du budget de l&#39;État <a href=\"https://twitter.com/hashtag/PTBA?src=hash&amp;ref_src=twsrc%5Etfw\">#PTBA</a> en mode budget programme, nos ingénieurs présentaient le module <a href=\"https://twitter.com/hashtag/PIP?src=hash&amp;ref_src=twsrc%5Etfw\">#PIP</a> (Programme d&#39;investissement Public) aux cadres du <a href=\"https://twitter.com/FinancesBdi?ref_src=twsrc%5Etfw\">@FinancesBdi</a> et des ministères sectoriels <a href=\"https://t.co/XP7zIeA6i7\">pic.twitter.com/XP7zIeA6i7</a></p>&mdash; Mediabox, Entreprise de Services Numériques (@mediabox16) <a href=\"https://twitter.com/mediabox16/status/1745685296363041125?ref_src=twsrc%5Etfw\">January 12, 2024</a></blockquote> <script async src=\"https://platform.twitter.com/widgets.js\" charset=\"utf-8\"></script>', 'Twiter');

-- --------------------------------------------------------

--
-- Structure de la table `Task`
--

CREATE TABLE `Task` (
  `Id_Task` int(11) NOT NULL,
  `Full_Name` text NOT NULL,
  `Email` text NOT NULL,
  `Numbers` int(30) NOT NULL,
  `Message` mediumtext NOT NULL,
  `Date_Send` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `Task`
--

INSERT INTO `Task` (`Id_Task`, `Full_Name`, `Email`, `Numbers`, `Message`, `Date_Send`) VALUES
(1, 'PIERRE LOKOMBE', 'pierrelokombe22@gmail.com', 90, 'DJXJDN C,', '2023-07-03 15:47:12'),
(2, 'PIERRE LOKOMBE', 'pierrelokombe22@gmail.com', 90, 'DJXJDN C,', '2023-07-03 15:49:06'),
(3, 'salut bini', 'jdmd@gmail.com', 6123, 'nene', '2023-07-10 11:27:36');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Index pour la table `Blogs`
--
ALTER TABLE `Blogs`
  ADD PRIMARY KEY (`id_Blog`);

--
-- Index pour la table `CaseStudy`
--
ALTER TABLE `CaseStudy`
  ADD PRIMARY KEY (`id_Casestudy`);

--
-- Index pour la table `Comment`
--
ALTER TABLE `Comment`
  ADD PRIMARY KEY (`id_Comment`);

--
-- Index pour la table `CompanyProfil`
--
ALTER TABLE `CompanyProfil`
  ADD PRIMARY KEY (`Id_company`);

--
-- Index pour la table `Messages`
--
ALTER TABLE `Messages`
  ADD PRIMARY KEY (`id_Messages`);

--
-- Index pour la table `Postuler`
--
ALTER TABLE `Postuler`
  ADD PRIMARY KEY (`Id_postuler`);

--
-- Index pour la table `Projets`
--
ALTER TABLE `Projets`
  ADD PRIMARY KEY (`id_Projets`);

--
-- Index pour la table `publication`
--
ALTER TABLE `publication`
  ADD PRIMARY KEY (`id_publication`);

--
-- Index pour la table `Task`
--
ALTER TABLE `Task`
  ADD PRIMARY KEY (`Id_Task`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `Blogs`
--
ALTER TABLE `Blogs`
  MODIFY `id_Blog` int(225) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `CaseStudy`
--
ALTER TABLE `CaseStudy`
  MODIFY `id_Casestudy` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `Comment`
--
ALTER TABLE `Comment`
  MODIFY `id_Comment` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `CompanyProfil`
--
ALTER TABLE `CompanyProfil`
  MODIFY `Id_company` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `Messages`
--
ALTER TABLE `Messages`
  MODIFY `id_Messages` int(220) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `Postuler`
--
ALTER TABLE `Postuler`
  MODIFY `Id_postuler` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `Projets`
--
ALTER TABLE `Projets`
  MODIFY `id_Projets` int(225) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `publication`
--
ALTER TABLE `publication`
  MODIFY `id_publication` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `Task`
--
ALTER TABLE `Task`
  MODIFY `Id_Task` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
