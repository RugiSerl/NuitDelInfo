

DROP FUNCTION IF EXISTS nb_ticket;
DELIMITER //
CREATE FUNCTION nb_ticket(ticket_id INT) RETURNS INT
BEGIN
  IF (SELECT t_ticket_tic.tic_id FROM t_ticket_tic WHERE t_ticket_tic.tic_id=ticket_id) IS NULL THEN
    RETURN -1;
  ELSE
    SELECT t_ticket_tic.vis_id INTO @vis_id FROM t_ticket_tic WHERE t_ticket_tic.tic_id = ticket_id;
    RETURN (SELECT COUNT(*) FROM t_ticket_tic WHERE t_ticket_tic.vis_id = @vis_id);
  END IF;

END
//
DELIMITER ;