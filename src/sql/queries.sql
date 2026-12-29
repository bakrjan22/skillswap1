USE skillswap

--1
SELECT *, u.nom FROM ateliers AS a JOIN utilisateurs AS u ON a.animateur_id = u.id;


--2
SELECT 
    u.id,
    u.nom,
    COUNT(a.id) AS nb_ateliers
FROM utilisateurs u
LEFT JOIN ateliers a ON u.id = a.animateur_id
GROUP BY u.id, u.nom
ORDER BY nb_ateliers DESC, u.id ASC;

--3
SELECT 
    a.titre AS atelier,
    c.nom AS competence,
    c.domaine
FROM ateliers a
INNER JOIN ateliers_competences ac ON a.id = ac.atelier_id
INNER JOIN competences c ON ac.competence_id = c.id
ORDER BY a.titre ASC, c.nom ASC;

--4
SELECT 
    c.nom AS competence,
    c.domaine,
    COUNT(ac.atelier_id) AS nb_ateliers
FROM competences c
LEFT JOIN ateliers_competences ac ON c.id = ac.competence_id
GROUP BY c.id, c.nom, c.domaine
ORDER BY nb_ateliers DESC, c.nom ASC;

--5
SELECT 
    domaine,
    COUNT(*) AS nb_ateliers_distincts,
    ROUND(AVG(prix), 2) AS prix_moyen
FROM (
    SELECT DISTINCT 
        c.domaine, 
        a.id AS atelier_id, 
        a.prix
    FROM competences c
    INNER JOIN ateliers_competences ac ON c.id = ac.competence_id
    INNER JOIN ateliers a ON ac.atelier_id = a.id
) AS ateliers_par_domaine
GROUP BY domaine
ORDER BY nb_ateliers_distincts DESC;

--6
SELECT 
    c.nom AS competence,
    COUNT(ac.atelier_id) AS nb_ateliers
FROM competences c
INNER JOIN ateliers_competences ac ON c.id = ac.competence_id
GROUP BY c.id, c.nom
HAVING COUNT(ac.atelier_id) >= 3
ORDER BY nb_ateliers DESC;

--7
SELECT 
    u.id,
    u.nom,
    u.email
FROM utilisateurs u
LEFT JOIN ateliers a ON u.id = a.animateur_id
WHERE a.id IS NULL;

--8
SELECT 
    c.id,
    c.nom,
    c.domaine
FROM competences c
LEFT JOIN ateliers_competences ac ON c.id = ac.competence_id
WHERE ac.atelier_id IS NULL;

--9
SELECT 
    u.id,
    u.nom,
    COUNT(a.id) AS nb_ateliers,
    SUM(a.places) AS total_places
FROM utilisateurs u
INNER JOIN ateliers a ON u.id = a.animateur_id
GROUP BY u.id, u.nom
ORDER BY total_places DESC, u.id ASC
LIMIT 3;