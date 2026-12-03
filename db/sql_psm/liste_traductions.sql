

DROP FUNCTION IF EXISTS liste_traductions;
DELIMITER //
CREATE FUNCTION liste_traductions(oeuvre_id INT) RETURNS VARCHAR(2000)
BEGIN
    DECLARE res VARCHAR(2000);
    SELECT GROUP_CONCAT(tra_contenu) INTO res
    FROM t_traduction_tra
    WHERE oxp_id = oeuvre_id;
    RETURN res;
END;
//
DELIMITER ;