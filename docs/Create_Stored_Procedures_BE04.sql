CREATE PROCEDURE sp_Be04_Allergenen()
SELECT Id, Naam FROM Allergeen WHERE IsActief = 1 ORDER BY Naam, Id;

CREATE PROCEDURE sp_Be04_Product(IN p_product_id INT)
SELECT Id, Naam FROM Product WHERE Id = p_product_id AND IsActief = 1;

CREATE PROCEDURE sp_Be04_AllergenenAantal(IN p_allergeen_id INT)
SELECT COUNT(DISTINCT p.Id) AS Aantal
FROM ProductPerAllergeen pa
JOIN Product p ON p.Id = pa.ProductId AND p.IsActief = 1
JOIN Allergeen a ON a.Id = pa.AllergeenId AND a.IsActief = 1
WHERE pa.IsActief = 1 AND (p_allergeen_id IS NULL OR a.Id = p_allergeen_id);

CREATE PROCEDURE sp_Be04_AllergenenProducten(IN p_allergeen_id INT, IN p_limit INT, IN p_offset INT)
SELECT p.Id AS ProductId, p.Naam AS ProductNaam,
    GROUP_CONCAT(DISTINCT a.Naam ORDER BY a.Naam SEPARATOR ', ') AS AllergeenNaam,
    GROUP_CONCAT(DISTINCT a.Omschrijving ORDER BY a.Naam SEPARATOR ', ') AS Omschrijving,
    m.AantalAanwezig
FROM ProductPerAllergeen pa
JOIN Product p ON p.Id = pa.ProductId AND p.IsActief = 1
JOIN Allergeen a ON a.Id = pa.AllergeenId AND a.IsActief = 1
LEFT JOIN (
    SELECT ProductId, SUM(AantalAanwezig) AS AantalAanwezig
    FROM Magazijn WHERE IsActief = 1 GROUP BY ProductId
) m ON m.ProductId = p.Id
WHERE pa.IsActief = 1 AND (p_allergeen_id IS NULL OR a.Id = p_allergeen_id)
GROUP BY p.Id, p.Naam, m.AantalAanwezig
ORDER BY p.Naam, p.Id LIMIT p_limit OFFSET p_offset;

CREATE PROCEDURE sp_Be04_LeveranciersAantal(IN p_product_id INT)
SELECT COUNT(DISTINCT l.Id) AS Aantal
FROM Leverancier l
JOIN ProductPerLeverancier pl ON pl.LeverancierId = l.Id AND pl.IsActief = 1
WHERE pl.ProductId = p_product_id AND l.IsActief = 1;

CREATE PROCEDURE sp_Be04_Leveranciers(IN p_product_id INT, IN p_limit INT, IN p_offset INT)
SELECT DISTINCT l.Id, l.Naam, l.ContactPersoon, l.Mobiel, c.Stad, c.Straatnaam, c.Huisnummer
FROM Leverancier l
JOIN ProductPerLeverancier pl ON pl.LeverancierId = l.Id AND pl.IsActief = 1
LEFT JOIN Contact c ON c.Id = l.ContactId AND c.IsActief = 1
WHERE pl.ProductId = p_product_id AND l.IsActief = 1
ORDER BY l.Naam, l.Id LIMIT p_limit OFFSET p_offset;
