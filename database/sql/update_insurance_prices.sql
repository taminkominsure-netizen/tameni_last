-- ============================================================
-- تحديث أسعار التأمين بقيم ثابتة واقعية
-- Insurance Pricing Update - Fixed Realistic Prices
-- Date: 2025-11-09
-- ============================================================

-- تحديث أسعار التأمين ضد الغير (Third Party Insurance)
-- السعر يتراوح من 300 إلى 1500 ريال

UPDATE insurances SET price = 450.00 WHERE id = 1;  -- Medgulf - ضد الغير
UPDATE insurances SET price = 550.00 WHERE id = 2;  -- Rajhi - ضد الغير
UPDATE insurances SET price = 380.00 WHERE id = 3;  -- Alsagr - ضد الغير
UPDATE insurances SET price = 620.00 WHERE id = 4;  -- Arabia - ضد الغير
UPDATE insurances SET price = 490.00 WHERE id = 5;  -- Liva - ضد الغير
UPDATE insurances SET price = 720.00 WHERE id = 6;  -- ACIG - ضد الغير
UPDATE insurances SET price = 580.00 WHERE id = 7;  -- Etihad - ضد الغير
UPDATE insurances SET price = 850.00 WHERE id = 8;  -- GGI - ضد الغير
UPDATE insurances SET price = 420.00 WHERE id = 9;  -- Gulf Union - ضد الغير
UPDATE insurances SET price = 690.00 WHERE id = 10; -- Walaa - ضد الغير
UPDATE insurances SET price = 520.00 WHERE id = 11; -- Buruj - ضد الغير
UPDATE insurances SET price = 640.00 WHERE id = 12; -- Malath - ضد الغير
UPDATE insurances SET price = 780.00 WHERE id = 13; -- Salama - ضد الغير

-- تحديث أسعار التأمين الشامل (Comprehensive Insurance)
-- السعر يتراوح من 2000 إلى 5000 ريال

UPDATE insurances SET price = 2450.00 WHERE id = 14; -- Medgulf - شامل
UPDATE insurances SET price = 3200.00 WHERE id = 15; -- Rajhi - شامل
UPDATE insurances SET price = 2850.00 WHERE id = 16; -- Alsagr - شامل
UPDATE insurances SET price = 3750.00 WHERE id = 17; -- Arabia - شامل
UPDATE insurances SET price = 2950.00 WHERE id = 18; -- Liva - شامل
UPDATE insurances SET price = 4200.00 WHERE id = 19; -- ACIG - شامل
UPDATE insurances SET price = 3500.00 WHERE id = 20; -- Etihad - شامل
UPDATE insurances SET price = 4650.00 WHERE id = 21; -- GGI - شامل
UPDATE insurances SET price = 2650.00 WHERE id = 22; -- Gulf Union - شامل
UPDATE insurances SET price = 3950.00 WHERE id = 23; -- Walaa - شامل
UPDATE insurances SET price = 3150.00 WHERE id = 24; -- Buruj - شامل
UPDATE insurances SET price = 3850.00 WHERE id = 25; -- Malath - شامل
UPDATE insurances SET price = 4350.00 WHERE id = 26; -- Salama - شامل

-- التحقق من النتائج
SELECT 
    id,
    CASE 
        WHEN insurance_type = 1 THEN 'ضد الغير'
        WHEN insurance_type = 2 THEN 'شامل'
    END AS النوع,
    SUBSTRING_INDEX(SUBSTRING_INDEX(image, '/', -1), '.', 1) AS الشركة,
    CONCAT(FORMAT(price, 2), ' ريال') AS السعر,
    CASE 
        WHEN status = 1 THEN 'نشط'
        WHEN status = 2 THEN 'غير نشط'
    END AS الحالة
FROM insurances
ORDER BY insurance_type, price;
