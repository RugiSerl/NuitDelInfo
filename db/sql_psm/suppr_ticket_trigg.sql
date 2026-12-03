

DROP TRIGGER IF EXISTS suppr_ticket_trigg;
DELIMITER //
CREATE TRIGGER suppr_ticket_trigg
BEFORE DELETE ON t_ticket_tic
FOR EACH ROW
BEGIN
    DECLARE nbt INT;
    DELETE FROM t_commentaire_com WHERE tic_id = OLD.tic_id;
    SET nbt = nb_ticket(OLD.tic_id);
    IF nbt = 1 THEN
        SET @visid = (SELECT vis_id FROM t_ticket_tic WHERE tic_id=OLD.tic_id);
        UPDATE t_ticket_tic SET vis_id=NULL WHERE tic_id=OLD.tic_id;
        DELETE FROM t_visiteur_vis WHERE vis_id = @visid;
    END IF;
END;
//
DELIMITER ;