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
END
