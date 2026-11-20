-- Alleen uitvoeren nadat docs/Create_Database_BE03.sql een lege Jamin_BE03
-- database heeft ingericht. Niet uitvoeren op de bestaande laravel-database.
USE Jamin_BE03;

DELIMITER $$

CREATE PROCEDURE sp_Be03_GetLeveranciersPaginering(
    IN p_limit INT UNSIGNED,
    IN p_offset INT UNSIGNED
)
BEGIN
    SELECT COUNT(*) AS Totaal
    FROM Leverancier;

    SELECT
        l.Id,
        l.Naam,
        COALESCE(c.ContactPersoon, l.ContactPersoon) AS ContactPersoon,
        l.LeverancierNummer,
        l.Mobiel
    FROM Leverancier l
    LEFT JOIN Contact c ON c.Id = l.ContactId
    ORDER BY l.Naam ASC, l.Id ASC
    LIMIT p_limit OFFSET p_offset;
END$$

CREATE PROCEDURE sp_Be03_GetLeverancierDetails(
    IN p_leverancier_id INT UNSIGNED
)
BEGIN
    SELECT
        l.Id,
        l.Naam,
        COALESCE(c.ContactPersoon, l.ContactPersoon) AS ContactPersoon,
        l.LeverancierNummer,
        l.Mobiel,
        c.Straatnaam,
        c.Huisnummer,
        c.Postcode,
        c.Stad
    FROM Leverancier l
    LEFT JOIN Contact c ON c.Id = l.ContactId
    WHERE l.Id = p_leverancier_id
    LIMIT 1;
END$$

CREATE PROCEDURE sp_Be03_UpdateLeverancier(
    IN p_leverancier_id INT UNSIGNED,
    IN p_naam VARCHAR(100),
    IN p_contactpersoon VARCHAR(100),
    IN p_leveranciernummer VARCHAR(20),
    IN p_mobiel VARCHAR(20),
    IN p_straatnaam VARCHAR(100),
    IN p_huisnummer VARCHAR(20),
    IN p_postcode VARCHAR(10),
    IN p_stad VARCHAR(100),
    OUT p_result INT
)
proc: BEGIN
    DECLARE v_contact_id INT UNSIGNED DEFAULT NULL;
    DECLARE v_locked_contact_id INT UNSIGNED DEFAULT NULL;
    DECLARE v_record_exists INT DEFAULT 1;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_record_exists = 0;

    SET p_result = 0;

    SELECT ContactId
    INTO v_contact_id
    FROM Leverancier
    WHERE Id = p_leverancier_id
    FOR UPDATE;

    IF v_record_exists = 0 OR v_contact_id IS NULL THEN
        LEAVE proc;
    END IF;

    SET v_record_exists = 1;

    SELECT Id
    INTO v_locked_contact_id
    FROM Contact
    WHERE Id = v_contact_id
    FOR UPDATE;

    IF v_record_exists = 0 THEN
        LEAVE proc;
    END IF;

    UPDATE Contact
    SET ContactPersoon = p_contactpersoon,
        Straatnaam = p_straatnaam,
        Huisnummer = p_huisnummer,
        Postcode = p_postcode,
        Stad = p_stad,
        DatumGewijzigd = NOW(6)
    WHERE Id = v_contact_id;

    UPDATE Leverancier
    SET Naam = p_naam,
        ContactPersoon = p_contactpersoon,
        LeverancierNummer = p_leveranciernummer,
        Mobiel = p_mobiel,
        DatumGewijzigd = NOW(6)
    WHERE Id = p_leverancier_id;

    SET p_result = 1;
END proc$$

DELIMITER ;
