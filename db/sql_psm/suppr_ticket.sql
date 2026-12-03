

DROP PROCEDURE IF EXISTS suppr_ticket;
DELIMITER //
CREATE PROCEDURE suppr_ticket(IN ticket_id INT, OUT nbt INT)
BEGIN
  DELETE FROM t_commentaire_com WHERE tic_id = ticket_id;
  SET nbt = nb_ticket(ticket_id);
  IF nbt = 1 THEN
    SET @visid = (SELECT vis_id FROM t_ticket_tic WHERE tic_id=ticket_id);
    UPDATE t_ticket_tic SET vis_id=NULL WHERE tic_id=ticket_id;
    DELETE FROM t_visiteur_vis WHERE vis_id = @visid;
  END IF;
    DELETE FROM t_ticket_tic WHERE tic_id=ticket_id;
END;
//
DELIMITER ;