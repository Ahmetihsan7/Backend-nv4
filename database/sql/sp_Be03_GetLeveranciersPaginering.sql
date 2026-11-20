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
END
