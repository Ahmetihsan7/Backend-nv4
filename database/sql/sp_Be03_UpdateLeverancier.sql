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
END proc
