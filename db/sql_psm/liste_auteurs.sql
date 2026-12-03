

DROP FUNCTION IF EXISTS liste_auteurs;
DELIMITER //
CREATE FUNCTION liste_auteurs(oeuvre_id INT) RETURNS VARCHAR(255)
BEGIN
    DECLARE res VARCHAR(255);
    SELECT GROUP_CONCAT(
        CONCAT_WS(' ',t_exposant_exp.exp_prenom,t_exposant_exp.exp_nom)
        SEPARATOR ', '
    )
    INTO res
    FROM t_collaboration_clb
    NATURAL JOIN t_exposant_exp
    WHERE t_collaboration_clb.oxp_id = oeuvre_id;
    RETURN res;
END;
//
DELIMITER ;