
-- Procédure originale
DELIMITER //
CREATE PROCEDURE ajout_commentaire(
    IN matricule CHAR(6),
    IN mdp CHAR(15),
    IN contenu VARCHAR(500),
    IN visiteur_mail VARCHAR(100),
    IN visiteur_prenom VARCHAR(45),
    IN visiteur_nom VARCHAR(45),
    IN visiteur_departement VARCHAR(45),
    OUT code_erreur INT
)
BEGIN
    SELECT tic_id, tic_date INTO @ticket_id, @ticket_date FROM t_ticket_tic WHERE tic_matricule = matricule AND tic_mdp = mdp;
    SELECT vis_id INTO @visiteur_id FROM t_visiteur_vis WHERE vis_mail = visiteur_mail;
    SET code_erreur = 0;
    IF @ticket_id IS NOT NULL THEN
        IF @ticket_id NOT IN (SELECT tic_id FROM t_commentaire_com) THEN
            IF TIMESTAMPDIFF(HOUR, @ticket_date, CURTIME()) <= 3 THEN
                INSERT INTO t_commentaire_com VALUES (@ticket_id, contenu,CURTIME(),'A');
                IF @visiteur_id IS NULL THEN
                    INSERT INTO t_visiteur_vis VALUES (NULL, visiteur_mail, visiteur_prenom, visiteur_nom, visiteur_departement);
                    SELECT vis_id INTO @visiteur_id FROM t_visiteur_vis WHERE vis_mail = visiteur_mail;
                ELSE
                    IF visiteur_prenom IS NOT NULL THEN
                        UPDATE t_visiteur_vis SET vis_prenom = visiteur_prenom WHERE vis_id = @visiteur_id;
                    END IF; 
                    IF visiteur_nom IS NOT NULL THEN
                        UPDATE t_visiteur_vis SET vis_nom = visiteur_nom WHERE vis_id = @visiteur_id;
                    END IF; 
                    IF visiteur_departement IS NOT NULL THEN
                        UPDATE t_visiteur_vis SET vis_departement = visiteur_departement WHERE vis_id = @visiteur_id;
                    END IF;  
                END IF;
                UPDATE t_ticket_tic SET vis_id = @visiteur_id WHERE tic_id = @ticket_id;
            ELSE
                SET code_erreur = -1;
            END IF;
        ELSE
            SET code_erreur = -2;
        END IF;
    ELSE
        SET code_erreur = -3;
    END IF;
END;
//
DELIMITER ;