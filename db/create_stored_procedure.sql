USE rijschool_opdracht_8;

DROP PROCEDURE IF EXISTS sp_verwijder_voertuig_toewijzing;

DELIMITER //

CREATE PROCEDURE sp_verwijder_voertuig_toewijzing(IN p_toewijzing_id INT)
BEGIN
    UPDATE VoertuigInstructeur
    SET IsActief = 0,
        Opmerking = 'Voertuig verwijderd uit toewijzing',
        DatumGewijzigd = CURRENT_TIMESTAMP(6)
    WHERE Id = p_toewijzing_id
      AND IsActief = 1;
END//

DELIMITER ;
