
-- Vue originale
CREATE VIEW tickets_stats AS 
SELECT  COUNT(*) AS nb_tickets,
        COUNT(com_etat) AS nb_com,
        COUNT(DISTINCT vis_id) AS nb_vis
FROM t_ticket_tic 
NATURAL LEFT JOIN t_visiteur_vis 
NATURAL LEFT JOIN t_commentaire_com;
