
-- Fonction originale
DROP FUNCTION IF EXISTS liste_langues;
DELIMITER //
CREATE FUNCTION liste_langues(oeuvre_id INT) RETURNS VARCHAR(255)
BEGIN
    DECLARE res VARCHAR(255);
    SELECT GROUP_CONCAT(lan_nom SEPARATOR ', ') INTO res
    FROM t_traduction_tra
    NATURAL JOIN t_langue_lan
    WHERE oxp_id = oeuvre_id;
    RETURN res;
END;
//
DELIMITER ;