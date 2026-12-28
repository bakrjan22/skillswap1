USE skillswap;


INSERT INTO utilisateurs (nom, email, password, role, date_inscription) VALUES
('Admin SkillSwap', 'admin@skillswap.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'administrateur', '2026-10-01'),
('Sara El Amrani', 'sara@skillswap.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'membre', '2026-10-15'),
('Karim Haddad', 'karim@skillswap.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'membre', '2026-11-02'),
('Nadia Chraibi', 'nadia@skillswap.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'membre', '2026-11-10'),
('Omar Tazi', 'omar@skillswap.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'membre', '2026-12-01'),
('Youssef Benali', 'youssef@skillswap.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'membre', '2026-12-18');


INSERT INTO competences (nom, domaine) VALUES
('Mécanique vélo', 'Bricolage'),        
('Soudure', 'Bricolage'),               
('Électronique', 'Bricolage'),          
('Cuisine marocaine', 'Cuisine'),       
('Pâtisserie', 'Cuisine'),              
('HTML / CSS', 'Numérique'),            
('Bureautique', 'Numérique'),           
('Anglais oral', 'Langues'),            
('Espagnol', 'Langues'),                
('Jardinage urbain', 'Nature'),         
('Compostage', 'Nature'),               
('Photographie argentique', 'Art');     


INSERT INTO ateliers (titre, description, date_heure, lieu, places, prix, niveau, animateur_id) VALUES
('Réparer sa crevaison vélo', 'Apprenez à changer une chambre à air et régler vos freins.', '2027-01-10 10:00:00', 'Local Associatif - Salle A', 10, 0.00, 'debutant', 2),
('Soudure et petits circuits', 'Initiation au fer à souder et aux composants de base.', '2027-01-12 14:00:00', 'Atelier Technique', 8, 15.00, 'intermediaire', 2),
('Entretien vélo avancé', 'Réglage dérailleur, purge de freins et diagnostic complet.', '2027-01-15 09:30:00', 'Garage Communautaire', 6, 20.00, 'avance', 2),
('Couscous traditionnel', 'Préparation de la semoule à la main et bouillon de légumes.', '2027-01-18 11:00:00', 'Cuisine Partagée', 12, 12.50, 'debutant', 3),
('Pâtisserie orientale', 'Cornes de gazelle et briouates aux amandes.', '2027-01-20 15:00:00', 'Cuisine Partagée', 10, 18.00, 'intermediaire', 3),
('Créer sa première page web', 'Découverte de HTML5 et CSS3 pour un CV en ligne.', '2027-01-22 18:00:00', 'Salle Informatique', 15, 0.00, 'debutant', 4),
('Excel et gestion de budget', 'Formules de base, tableaux croisés et graphiques.', '2027-01-25 18:30:00', 'Salle Informatique', 14, 5.00, 'intermediaire', 4),
('Conversation anglaise', 'Échanges libres autour du thé pour gagner en fluidité.', '2027-01-27 17:00:00', 'Médiathèque - Salle B', 12, 0.00, 'intermediaire', 5),
('Espagnol pour voyageurs', 'Les phrases essentielles pour se débrouiller en voyage.', '2027-01-29 17:30:00', 'Médiathèque - Salle B', 10, 5.00, 'debutant', 5),
('Potager sur balcon', 'Choisir ses pots, semis et plantes aromatiques.', '2027-02-02 10:00:00', 'Jardin Collectif', 16, 0.00, 'debutant', 4),
('Réussir son compost', 'Équilibrer déchets verts et bruns sans odeur.', '2027-02-05 14:00:00', 'Jardin Collectif', 12, 0.00, 'debutant', 3),
('Domotique maison avec Arduino', 'Câbler un capteur et afficher les données sur une page web.', '2027-02-10 14:00:00', 'Atelier Technique', 8, 25.00, 'avance', 2);


INSERT INTO ateliers_competences (atelier_id, competence_id) VALUES

(1, 1),

(2, 2),
(2, 3),

(3, 1),
(3, 2),

(4, 4),

(5, 4),
(5, 5),

(6, 6),
(6, 7),

(7, 7),

(8, 8),

(9, 9),

(10, 10),
(10, 11),

(11, 11),
(11, 10),

(12, 2),
(12, 3),
(12, 6);