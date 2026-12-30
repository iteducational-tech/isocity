-- ISO CITY - 2026-11-26
-- 1. A flag for product sheets that have not been confirmed against a supplier
--    or factory test sheet yet. The site labels such sheets "Preliminary".
-- 2. Removes commitments nobody has documented (warranty terms, alignment with
--    national curricula, certificates) from the monitor and education-kit
--    sheets, which were carried over from the old demo catalog.
-- Safe to run more than once.

SET NAMES utf8mb4;

-- 1. the flag ---------------------------------------------------------------
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'specs_preliminary');
SET @sql := IF(@col = 0,
    'ALTER TABLE products ADD COLUMN specs_preliminary TINYINT(1) NOT NULL DEFAULT 0 AFTER is_featured',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

UPDATE products SET specs_preliminary = 1
WHERE slug IN (
    'monitor-24-fhd', 'monitor-27-qhd', 'monitor-32-curved-qhd',
    'fundamental-programming-experiment-box', 'advanced-programming-experiment-box', 'aiot-smart-home-kit'
);

-- 2. undocumented commitments ----------------------------------------------
DELETE s FROM product_specs s
JOIN products p ON p.id = s.product_id
WHERE s.spec_key = 'Warranty'
  AND p.slug IN ('monitor-24-fhd', 'monitor-27-qhd', 'monitor-32-curved-qhd');

DELETE s FROM product_specs s
JOIN products p ON p.id = s.product_id
WHERE s.spec_key = 'Curriculum'
  AND p.slug IN ('fundamental-programming-experiment-box', 'advanced-programming-experiment-box');

UPDATE product_specs s
JOIN products p ON p.id = s.product_id
SET s.spec_value    = '30-lesson curriculum in Arabic and English',
    s.spec_value_ar = 'منهاج من 30 درساً بالعربية والإنجليزية'
WHERE s.spec_key = 'Curriculum' AND p.slug = 'aiot-smart-home-kit';

UPDATE product_specs s
JOIN products p ON p.id = s.product_id
SET s.spec_value    = 'Arabic NLP module and teacher dashboard',
    s.spec_value_ar = 'وحدة معالجة لغة عربية ولوحة للمعلم'
WHERE s.spec_key = 'Special' AND p.slug = 'aiot-smart-home-kit';

UPDATE products
SET description_en = 'Hands-on coding kit for ages 8+. Includes a Micro:bit board, 20+ guided experiments, and a full Arabic manual with colourful coding cards.',
    description_ar = 'حقيبة برمجة عملية للأعمار من 8 سنوات فأكثر. تتضمن لوحة Micro:bit وأكثر من 20 تجربة موجهة ودليلاً عربياً كاملاً ببطاقات برمجة ملوّنة.'
WHERE slug = 'fundamental-programming-experiment-box';

UPDATE products
SET description_en = 'Build a miniature AI-powered smart home. Students learn IoT, voice control, Arabic NLP, and app development through hands-on projects. A 30-lesson curriculum is included with teacher support materials.',
    description_ar = 'ابنِ منزلاً ذكياً مصغراً مدعوماً بالذكاء الاصطناعي. يتعلم الطلبة إنترنت الأشياء والتحكم الصوتي ومعالجة اللغة العربية وتطوير التطبيقات عبر مشاريع عملية. يتضمن منهاجاً من 30 درساً مع مواد دعم للمعلم.'
WHERE slug = 'aiot-smart-home-kit';
