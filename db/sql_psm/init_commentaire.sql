
-- Trigger original.
DROP TRIGGER IF EXISTS init_commentaire;
DELIMITER //
CREATE TRIGGER init_commentaire
BEFORE INSERT ON t_commentaire_com
FOR EACH ROW
BEGIN
    SET NEW.com_etat = 'A';
    SET NEW.com_date = CURTIME();
END;
//
DELIMITER ;
