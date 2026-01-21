-- Brand Outlet Position Distance Report
-- Distance calculated using Haversine Formula
-- Reference Place: Monas (Jakarta)

SELECT
    b.brandId,
    b.brandName AS brand_name,
    o.outletName AS outlet_name,
    o.address,
    o.latitude,
    o.longitude,
    COUNT(p.productId) AS total_product,
    pl.placeName AS place_name,
    (
        6371 * ACOS(
            COS(RADIANS(pl.latitude))
            * COS(RADIANS(o.latitude))
            * COS(RADIANS(o.longitude) - RADIANS(pl.longitude))
            + SIN(RADIANS(pl.latitude))
            * SIN(RADIANS(o.latitude))
        )
    ) AS distance_km
FROM brands b
JOIN outlets o ON b.brandId = o.brandId
LEFT JOIN products p ON b.brandId = p.brandId
-- To change reference place:
-- Replace 'Monas' with desired place name
JOIN places pl ON pl.placeName = 'Monas' AND pl.is_active = 1
GROUP BY
    b.brandId,
    b.brandName,
    o.outletName,
    o.address,
    o.latitude,
    o.longitude,
    pl.placeName,
    pl.latitude,
    pl.longitude
ORDER BY distance_km ASC;