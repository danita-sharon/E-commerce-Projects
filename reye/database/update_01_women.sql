-- AI Contribution: 20%
-- Independent Contribution: 80%
--
-- AI-assisted sections:
-- - Guidance on adding the gender column and incorporating women's footwear sizes into the database.
--
-- Independently developed:
-- - Incorporated the additional product classification and tested the Women filter to ensure the new category worked correctly.
ALTER TABLE products
  ADD COLUMN gender ENUM('men','women','unisex') NOT NULL DEFAULT 'men' AFTER category_id;

-- Pouches are for everyone
UPDATE products SET gender = 'unisex' WHERE category_id = (SELECT id FROM (SELECT id FROM categories WHERE slug = 'pouches') AS c);
