USE `team5_db1`;

SET FOREIGN_KEY_CHECKS = 0;

CREATE OR REPLACE TABLE `t_visiteur_vis` (
	`vis_id` INTEGER UNSIGNED NOT NULL AUTO_INCREMENT,
	`vis_pseudo` VARCHAR(64) NOT NULL,
	`vis_avancement` INTEGER NOT NULL DEFAULT 0,
	`vis_nb_visites` INTEGER NOT NULL DEFAULT 0,
	`vis_date` DATETIME NOT NULL,
	`vis_mail` VARCHAR(128) NOT NULL,
	`vis_mdp` CHAR(128) NOT NULL,
	PRIMARY KEY (`vis_id`),
	UNIQUE KEY `uq_visiteur_pseudo` (`vis_pseudo`),
	UNIQUE KEY `uq_visiteur_mail` (`vis_mail`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE OR REPLACE TABLE `t_score_scr` (
	`scr_id` INTEGER UNSIGNED NOT NULL AUTO_INCREMENT,
	`scr_points` INTEGER NOT NULL DEFAULT 0,
	`scr_date` DATETIME NOT NULL,
	`scr_termine` TINYINT(1) NOT NULL DEFAULT 0,
	`vis_id` INTEGER UNSIGNED NOT NULL,
	PRIMARY KEY (`scr_id`),
	KEY `idx_score_visiteur` (`vis_id`),
	CONSTRAINT `fk_score_visiteur` FOREIGN KEY (`vis_id`) REFERENCES `t_visiteur_vis` (`vis_id`)
		ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE OR REPLACE TABLE `t_salle_sal` (
	`sal_id` INTEGER UNSIGNED NOT NULL AUTO_INCREMENT,
	`sal_nom` VARCHAR(128) NOT NULL,
	`sal_theme` VARCHAR(255) NOT NULL,
	`sal_description` TEXT NULL,
	`sal_ordre` INTEGER NULL,
	`sal_publie` TINYINT(1) NOT NULL DEFAULT 1,
	`vis_id` INTEGER UNSIGNED NULL,
	PRIMARY KEY (`sal_id`),
	KEY `idx_salle_visiteur` (`vis_id`),
	CONSTRAINT `fk_salle_visiteur` FOREIGN KEY (`vis_id`) REFERENCES `t_visiteur_vis` (`vis_id`)
		ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE OR REPLACE TABLE `t_question_qst` (
	`qst_id` INTEGER UNSIGNED NOT NULL AUTO_INCREMENT,
	`qst_texte` TEXT NOT NULL,
	`qst_reponse` TINYINT NOT NULL,
	`qst_points` INTEGER NOT NULL DEFAULT 10,
	`sal_id` INTEGER UNSIGNED NOT NULL,
	PRIMARY KEY (`qst_id`),
	KEY `idx_question_salle` (`sal_id`),
	CONSTRAINT `fk_question_salle` FOREIGN KEY (`sal_id`) REFERENCES `t_salle_sal` (`sal_id`)
		ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE OR REPLACE TABLE `t_choix_cho` (
	`cho_id` INTEGER UNSIGNED NOT NULL AUTO_INCREMENT,
	`cho_index` TINYINT NOT NULL,
	`cho_texte` VARCHAR(255) NOT NULL,
	`qst_id` INTEGER UNSIGNED NOT NULL,
	PRIMARY KEY (`cho_id`),
	UNIQUE KEY `uq_question_choix` (`qst_id`, `cho_index`),
	CONSTRAINT `fk_choix_question` FOREIGN KEY (`qst_id`) REFERENCES `t_question_qst` (`qst_id`)
		ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE OR REPLACE TABLE `t_element_ele` (
	`ele_id` INTEGER UNSIGNED NOT NULL AUTO_INCREMENT,
	`ele_image` VARCHAR(255) NOT NULL,
	`ele_titre` VARCHAR(128) NOT NULL,
	`ele_description` TEXT NOT NULL,
	`ele_points_bonus` INTEGER NULL,
	`sal_id` INTEGER UNSIGNED NOT NULL,
	PRIMARY KEY (`ele_id`),
	KEY `idx_element_salle` (`sal_id`),
	CONSTRAINT `fk_element_salle` FOREIGN KEY (`sal_id`) REFERENCES `t_salle_sal` (`sal_id`)
		ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE OR REPLACE TABLE `t_bonus_bon` (
	`vis_id` INTEGER UNSIGNED NOT NULL,
	`ele_id` INTEGER UNSIGNED NOT NULL,
	`bon_date` DATETIME NOT NULL,
	PRIMARY KEY (`vis_id`, `ele_id`),
	CONSTRAINT `fk_bonus_visiteur` FOREIGN KEY (`vis_id`) REFERENCES `t_visiteur_vis` (`vis_id`)
		ON UPDATE CASCADE ON DELETE CASCADE,
	CONSTRAINT `fk_bonus_element` FOREIGN KEY (`ele_id`) REFERENCES `t_element_ele` (`ele_id`)
		ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE OR REPLACE TABLE `t_like_lik` (
	`vis_id` INTEGER UNSIGNED NOT NULL,
	`sal_id` INTEGER UNSIGNED NOT NULL,
	PRIMARY KEY (`vis_id`, `sal_id`),
	CONSTRAINT `fk_like_visiteur` FOREIGN KEY (`vis_id`) REFERENCES `t_visiteur_vis` (`vis_id`)
		ON UPDATE CASCADE ON DELETE CASCADE,
	CONSTRAINT `fk_like_salle` FOREIGN KEY (`sal_id`) REFERENCES `t_salle_sal` (`sal_id`)
		ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE OR REPLACE TABLE `t_reponse_rep` (
	`scr_id` INTEGER UNSIGNED NOT NULL,
	`qst_id` INTEGER UNSIGNED NOT NULL,
	`rep_choix` TINYINT NOT NULL,
	`rep_points` INTEGER NOT NULL DEFAULT 0,
	`rep_date` DATETIME NOT NULL,
	PRIMARY KEY (`scr_id`, `qst_id`),
	CONSTRAINT `fk_reponse_score` FOREIGN KEY (`scr_id`) REFERENCES `t_score_scr` (`scr_id`)
		ON UPDATE CASCADE ON DELETE CASCADE,
	CONSTRAINT `fk_reponse_question` FOREIGN KEY (`qst_id`) REFERENCES `t_question_qst` (`qst_id`)
		ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- Données initiales : les 8 salles par défaut du Musée Qriosity (2006 - 2046)
-- ============================================================================

INSERT INTO `t_salle_sal` (`sal_id`, `sal_nom`, `sal_theme`, `sal_description`, `sal_ordre`, `sal_publie`, `vis_id`) VALUES
(1, 'Salle 1 — Reconnexion au monde animal', 'Biodiversité & compagnons robotiques (2006–2046)', 'Des espèces menacées préservées grâce aux sanctuaires connectés jusqu''aux animaux de compagnie synthétiques qui ont repeuplé nos foyers dans les années 2030.', 1, 1, NULL),
(2, 'Salle 2 — Modes passées', 'Phénomènes éphémères (2006–2046)', 'Du Dab au Hand Spinner, de l''Hoverboard au "Six Seven" et au légendaire "Quoicoubeh" : voyage dans les tendances virales qui ont fasciné puis disparu en un éclair.', 2, 1, NULL),
(3, 'Salle 3 — Réseaux sociaux oubliés', 'Archéologie numérique sociale (2006–2046)', 'Avant les flux holographiques de 2046, l''humanité personnalisait son profil HTML sur Myspace, partageait des vidéos sur Dailymotion et dansait sur Musical.ly.', 3, 1, NULL),
(4, 'Salle 4 — Évolution de l''OS Windows', 'De Vista à Windows 2046 Quantum', 'Une rétrospective affectueuse des fenêtres, écrans bleus légendaires, mises à jour interminables et interfaces cérébrales imaginées jusqu''en 2046.', 4, 1, NULL),
(5, 'Salle 5 — Évolution de l''humour d''internet', 'Du Troll Face au Brain Rot cosmique', 'Comment les mèmes ont muté en quarante ans : des rage comics dessinés sous Paint aux boucles absurdes générées par IA.', 5, 1, NULL),
(6, 'Salle 6 — Vers la diplomatie intelligente', 'Drones, conflits autonomes et traités IA', 'Comment la robotisation des conflits et les drones autonomes ont finalement poussé l''humanité vers des protocoles de médiation algorithmique.', 6, 1, NULL),
(7, 'Salle 7 — Style vestimentaire', 'Garde-robe temporelle (2006–2046)', 'Jeans slim taille basse, lunettes fluo, techwear urbain puis textiles adaptatifs : redécouvrez les choix esthétiques les plus audacieux de l''époque.', 7, 1, NULL),
(8, 'Salle 8 — Maladies et vaccins', 'Pandémies, ARNm et médecine préventive', 'De la crise de 2020 et du confinement mondial jusqu''aux vaccins programmables et diagnostics nanométriques de 2046.', 8, 1, NULL);

-- ============================================================================
-- Éléments visuels des 8 salles (certains dissimulent des bonus de +5 à +20)
-- ============================================================================

INSERT INTO `t_element_ele` (`ele_id`, `ele_image`, `ele_titre`, `ele_description`, `ele_points_bonus`, `sal_id`) VALUES
-- Salle 1
(1, 'assets/salles/salle1_panda.svg', 'Sanctuaire génétique du Panda Géant', 'En 2016, le panda géant est passé d''espèce "en danger" à "vulnérable". En 2040, des drones bio-acoustiques veillent sur chaque réserve naturelle.', NULL, 1),
(2, 'assets/salles/salle1_robodog.svg', 'Canis-9, chien compagnon autonome (2034)', 'Doté d''une fourrure synthétique autoréparatrice et d''un capteur d''empathie, il a accompagné des millions de citadins allergiques ou isolés.', 10, 1),
(3, 'assets/salles/salle1_corail.svg', 'Récif corallien imprimé en 3D', 'Des structures en biocéramique ensemencées par robot sous-marin ont permis de relancer la biodiversité côtière dès 2029.', NULL, 1),
-- Salle 2
(4, 'assets/salles/salle2_spinner.svg', 'Hand Spinner en titane (2017)', 'Objet anti-stress devenu phénomène mondial dans toutes les cours de récréation avant de disparaître des étagères en quelques mois.', NULL, 2),
(5, 'assets/salles/salle2_hoverboard.svg', 'Hoverboard à deux roues lumineuses', 'Malgré son nom emprunté à Retour vers le Futur, cet engin roulait bel et bien sur le bitume... avec des LED bleues hypnotiques.', 15, 2),
(6, 'assets/salles/salle2_dab.svg', 'Fossile chorégraphique : Le Dab & le Six Seven', 'Mouvements viraux archivés par les anthropologues du Web : un bras replié vers le ciel en 2016, suivi des répliques absurdes des années 2020.', NULL, 2),
-- Salle 3
(7, 'assets/salles/salle3_myspace.svg', 'Profil Myspace de Tom (2006)', 'À l''aube de notre période, tout le monde avait "Tom" dans ses amis et bricolait du HTML avec lecteur MP3 en lecture automatique.', 10, 3),
(8, 'assets/salles/salle3_dailymotion.svg', 'Lecteur vidéo Dailymotion d''époque', 'Pionnier français du streaming vidéo lancé en 2005, théâtre des premiers tutoriels, parodies et AMV en 360p.', NULL, 3),
(9, 'assets/salles/salle3_musically.svg', 'Capsule Musical.ly (2014–2018)', 'L''application de playbacks musicaux de 15 secondes qui a posé les bases de la vidéo verticale courte avant sa métamorphose.', NULL, 3),
-- Salle 4
(10, 'assets/salles/salle4_vista.svg', 'Boîte collector Windows Vista Aero (2007)', 'Célèbre pour ses fenêtres transparentes en verre dépoli et ses demandes incessantes de confirmation de sécurité.', NULL, 4),
(11, 'assets/salles/salle4_win10.svg', 'La mise à jour forcée à 99% (2015–2025)', 'Relique interactive : "Préparation de Windows, n''éteignez pas votre ordinateur" pendant une soutenance de projet.', NULL, 4),
(12, 'assets/salles/salle4_win2046.svg', 'Windows 2046 Neural Edition', 'Un système d''exploitation si avancé que même son écran bleu s''affiche en réalité augmentée avec une musique relaxante de Clippy.', 20, 4),
-- Salle 5
(13, 'assets/salles/salle5_trollface.svg', 'Tablette gravée Troll Face (2008)', 'Dessiné à la souris dans Microsoft Paint, ce sourire espiègle a défini toute une génération de rage comics.', 10, 5),
(14, 'assets/salles/salle5_amongus.svg', 'Cosmonaute "Sus" (2020)', 'Un petit personnage coloré sans bras qui a fait soupçonner n''importe quelle bouche d''aération pendant des années.', NULL, 5),
(15, 'assets/salles/salle5_brainrot.svg', 'Prisme du Brain Rot (2024–2046)', 'Une boucle audio-visuelle surréaliste mélangeant requins en baskets et slogans absurdes : l''apothéose de l''humour post-ironique.', NULL, 5),
-- Salle 6
(16, 'assets/salles/salle6_drones.svg', 'Drone de reconnaissance autonome', 'Symbole du basculement tactique des années 2020 où la maîtrise du ciel et du brouillage électronique est devenue centrale.', NULL, 6),
(17, 'assets/salles/salle6_robots.svg', 'Unité de neutralisation non-létale', 'Dès les années 2030, des robots spécialisés remplacent les troupes humaines pour le déminage et la sécurisation des zones civiles.', NULL, 6),
(18, 'assets/salles/salle6_paix_ia.svg', 'Table de négociation Diplomat-IA (2044)', 'Système de médiation multilingue simulant les issues économiques et humaines pour encourager les accords de paix avant tout conflit.', 15, 6),
-- Salle 7
(19, 'assets/salles/salle7_slim.svg', 'Jean slim fluo & ceinture à clous (2007)', 'Pièce maîtresse de la vague tecktonik et emo : une coupe si ajustée qu''elle défiait les lois de l''élasticité textile.', NULL, 7),
(20, 'assets/salles/salle7_techwear.svg', 'Veste Techwear multipoches (2022)', 'Sangles flottantes, tissus déperlants et coupes futuristes urbaines inspirées de la science-fiction.', 5, 7),
(21, 'assets/salles/salle7_holo.svg', 'Tissu thermorégulant caméléon (2041)', 'Fibre connectée capable de changer de motif selon la météo ou l''humeur du porteur sans aucun lavage.', NULL, 7),
-- Salle 8
(22, 'assets/salles/salle8_confinement.svg', 'Attestation papier de déplacement (2020)', 'Archive rare imprimée à la hâte pour promener son chien dans un rayon d''un kilomètre pendant les confinements.', NULL, 8),
(23, 'assets/salles/salle8_arnm.svg', 'Fiole de vaccin à ARN messager', 'Technologie médicale accélérée en 2020 qui a ouvert la voie à des thérapies ciblées contre de nombreuses pathologies.', 20, 8),
(24, 'assets/salles/salle8_nanomed.svg', 'Scanner de diagnostic instantané (2042)', 'Un simple souffle devant ce capteur détecte en trois secondes les marqueurs viraux et adapte un protocole préventif personnalisé.', NULL, 8);

-- ============================================================================
-- Questions QCM (2 par salle, 4 choix chacune, 10 points par bonne réponse)
-- ============================================================================

INSERT INTO `t_question_qst` (`qst_id`, `qst_texte`, `qst_reponse`, `qst_points`, `sal_id`) VALUES
-- Salle 1
(1, 'Quel changement majeur permet aux robots compagnons des années 2030 d''assister les personnes isolées ?', 2, 10, 1),
(2, 'Quelle technologie a été utilisée pour restaurer rapidement des récifs coralliens abîmés ?', 3, 10, 1),
-- Salle 2
(3, 'En quelle année le Hand Spinner est-il devenu un phénomène mondial dans les cours d''école ?', 2, 10, 2),
(4, 'Lequel de ces objets popularisés vers 2015 possédait en réalité deux roues au sol malgré son nom futuriste ?', 4, 10, 2),
-- Salle 3
(5, 'Quel réseau social emblématique de 2006 ajoutait automatiquement "Tom" comme premier ami de chaque inscrit ?', 1, 10, 3),
(6, 'Quelle plateforme française lancée en 2005 permettait de partager et regarder des vidéos en ligne ?', 3, 10, 3),
-- Salle 4
(7, 'Quel effet visuel caractérisait l''interface de Windows Vista sortie en 2007 ?', 2, 10, 4),
(8, 'Quel célèbre assistant virtuel en forme de trombone hante encore les clins d''œil rétro de Windows ?', 1, 10, 4),
-- Salle 5
(9, 'Avec quel logiciel rudimentaire le célèbre "Troll Face" a-t-il été dessiné en 2008 ?', 4, 10, 5),
(10, 'Quel terme d''argot issu du jeu Among Us est devenu un mème mondial en 2020 ?', 2, 10, 5),
-- Salle 6
(11, 'Quel usage civil et humanitaire prioritaire a été confié aux premiers robots terrestres autonomes en zone post-conflit ?', 3, 10, 6),
(12, 'Quel rôle joue le système Diplomat-IA imaginé pour 2044 dans cette salle ?', 1, 10, 6),
-- Salle 7
(13, 'Quel accessoire ou coupe symbolisait particulièrement la mode urbaine et musicale autour de 2006–2008 ?', 2, 10, 7),
(14, 'Quelle propriété distingue le textile futuriste exposé pour les années 2040 ?', 4, 10, 7),
-- Salle 8
(15, 'Quelle technologie vaccinale a connu un essor historique lors de la pandémie de Covid-19 ?', 3, 10, 8),
(16, 'Quel document fallait-il remplir en France lors des confinements de 2020 pour sortir de chez soi ?', 1, 10, 8);

INSERT INTO `t_choix_cho` (`cho_index`, `cho_texte`, `qst_id`) VALUES
-- Q1
(1, 'Un moteur thermique miniature', 1),
(2, 'Des capteurs d''empathie et une IA conversationnelle', 1),
(3, 'Une télécommande filaire de 10 mètres', 1),
(4, 'Des roues de tracteur tout-terrain', 1),
-- Q2
(1, 'La peinture phosphorescente', 2),
(2, 'Le collage au ruban adhésif', 2),
(3, 'L''impression 3D en biocéramique', 2),
(4, 'La congélation sous-marine', 2),
-- Q3
(1, '2007', 3),
(2, '2017', 3),
(3, '2026', 3),
(4, '2042', 3),
-- Q4
(1, 'Le Tamagotchi', 4),
(2, 'La trottinette en bois', 4),
(3, 'Le fidget cube', 4),
(4, 'L''Hoverboard', 4),
-- Q5
(1, 'Myspace', 5),
(2, 'TikTok', 5),
(3, 'Mastodon', 5),
(4, 'LinkedIn', 5),
-- Q6
(1, 'Winamp', 6),
(2, 'MSN Messenger', 6),
(3, 'Dailymotion', 6),
(4, 'Skyblog Radio', 6),
-- Q7
(1, 'Le mode terminal texte monochrome', 7),
(2, 'L''interface translucide Windows Aero', 7),
(3, 'Les hologrammes 3D olfactifs', 7),
(4, 'L''absence totale de barre des tâches', 7),
-- Q8
(1, 'Clippy', 8),
(2, 'Tux', 8),
(3, 'Mario', 8),
(4, 'Cortanoïd', 8),
-- Q9
(1, 'Blender 3D', 9),
(2, 'Figma', 9),
(3, 'AutoCAD', 9),
(4, 'Microsoft Paint', 9),
-- Q10
(1, 'Noob', 10),
(2, 'Sus', 10),
(3, 'GGWP', 10),
(4, 'AFK', 10),
-- Q11
(1, 'La distribution de tracts publicitaires', 11),
(2, 'La peinture de façades', 11),
(3, 'Le déminage et la sécurisation de zones civiles', 11),
(4, 'La livraison de pizzas militaires', 11),
-- Q12
(1, 'Modéliser les conséquences et faciliter la médiation pacifique', 12),
(2, 'Remplacer les élections par un tirage au sort', 12),
(3, 'Couper internet dans tous les pays', 12),
(4, 'Piloter des avions de chasse sans accord humain', 12),
-- Q13
(1, 'La cape médiévale en kevlar', 13),
(2, 'Le jean slim coloré et les coiffures structurées', 13),
(3, 'La combinaison spatiale argentée', 13),
(4, 'Les sandales connectées en titane', 13),
-- Q14
(1, 'Il pèse au minimum 12 kilogrammes', 14),
(2, 'Il est tissé en disquettes recyclées', 14),
(3, 'Il ne peut être porté que sous l''eau', 14),
(4, 'Il est thermorégulant et change de motif à la demande', 14),
-- Q15
(1, 'Les vaccins par rayons X', 15),
(2, 'L''homéopathie quantique', 15),
(3, 'Les vaccins à ARN messager (ARNm)', 15),
(4, 'La saignée automatisée', 15),
-- Q16
(1, 'L''attestation de déplacement dérogatoire', 16),
(2, 'Un passeport interplanétaire', 16),
(3, 'Un certificat de natation', 16),
(4, 'Un ticket de métro de 1998', 16);
