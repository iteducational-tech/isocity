-- ============================================================
-- ISO CITY — Database Seeders v1.0
-- Run AFTER migrations.sql
-- Default admin password: IsoCityAdmin@2026
-- NOTE: Admin password hash is inserted by admin/setup.php
-- ============================================================

USE `isocity_db`;

-- ============================================================
-- Default Site Settings
-- ============================================================
INSERT IGNORE INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_name',        'ISO CITY'),
('site_tagline',     'Jordan\'s Capital of Future Technology'),
('site_email',       'info@isocity.ai'),
('site_phone',       '+962 79 800 8400'),
('site_address',     'Al-Fuheis / Balqa, Jordan'),
('site_logo',        ''),
('social_linkedin',  '#'),
('social_twitter',   '#'),
('social_facebook',  '#'),
('social_youtube',   '#'),
('meta_description', 'ISO CITY — The technology manufacturing and innovation arm of SFG Holding. Building devices, deploying AI, and transforming education across Jordan and the MENA region.');

-- ============================================================
-- Default Categories
-- ============================================================
INSERT IGNORE INTO `categories` (`name_en`, `name_ar`, `slug`, `description_en`, `sort_order`, `status`) VALUES
('Tablets',              'أجهزة لوحية',      'tablets',               'Educational and enterprise tablets made in Jordan', 1, 1),
('Laptops',              'حواسيب محمولة',    'laptops',               'AI-powered laptops for education and enterprise',   2, 1),
('Mini PCs',             'كمبيوتر صغير',     'mini-pcs',              'Compact and powerful mini desktop computers',       3, 1),
('Edu Screens',          'شاشات تعليمية',    'edu-screens',           'Interactive educational display screens',           4, 1),
('Monitors',             'شاشات',            'monitors',              'Professional monitors for office and education',    5, 1),
('Desktop / AIO',        'كمبيوتر مكتبي',    'desktop-aio',           'All-in-One desktop computers',                     6, 1),
('AI Solutions',         'حلول الذكاء الاصطناعي', 'ai-solutions',     'Custom AI platforms and solutions',                7, 1),
('Education Products',   'منتجات تعليمية',   'education-products',    'STEM kits, programming boxes, IoT education kits', 8, 1);

-- ============================================================
-- Sample Products
-- ============================================================
INSERT IGNORE INTO `products`
  (`category_id`, `name_en`, `name_ar`, `slug`, `short_description_en`, `model`, `price`, `status`, `is_featured`, `sort_order`)
SELECT c.id, 'SP110T Tablet', 'تابلت SP110T', 'sp110t-tablet',
  '10.1" Educational Tablet with Android, designed for K-12 classrooms', 'SP110T', 299.00, 1, 1, 1
FROM categories c WHERE c.slug = 'tablets' LIMIT 1;

INSERT IGNORE INTO `products`
  (`category_id`, `name_en`, `name_ar`, `slug`, `short_description_en`, `model`, `price`, `status`, `is_featured`, `sort_order`)
SELECT c.id, 'SP119T Tablet', 'تابلت SP119T', 'sp119t-tablet',
  '11.9" High-performance educational tablet with extended battery', 'SP119T', 349.00, 1, 1, 2
FROM categories c WHERE c.slug = 'tablets' LIMIT 1;

INSERT IGNORE INTO `products`
  (`category_id`, `name_en`, `name_ar`, `slug`, `short_description_en`, `model`, `price`, `status`, `is_featured`, `sort_order`)
SELECT c.id, 'Education Pro Laptop', 'لابتوب Education Pro', 'education-pro-laptop',
  '14" FHD Display · Intel Core i5 · 16GB RAM · Made in Jordan', 'EDU-PRO-14', 699.00, 1, 1, 1
FROM categories c WHERE c.slug = 'laptops' LIMIT 1;

INSERT IGNORE INTO `products`
  (`category_id`, `name_en`, `name_ar`, `slug`, `short_description_en`, `model`, `price`, `status`, `is_featured`, `sort_order`)
SELECT c.id, 'Business Elite Laptop', 'لابتوب Business Elite', 'business-elite-laptop',
  '15.6" FHD · Intel Core i7 · 32GB RAM · 1TB SSD · Enterprise Grade', 'BIZ-ELITE-15', 999.00, 1, 0, 2
FROM categories c WHERE c.slug = 'laptops' LIMIT 1;

INSERT IGNORE INTO `products`
  (`category_id`, `name_en`, `name_ar`, `slug`, `short_description_en`, `model`, `price`, `status`, `is_featured`, `sort_order`)
SELECT c.id, 'ISO Mini PC N100', 'كمبيوتر صغير N100', 'iso-mini-pc-n100',
  'Compact silent Mini PC with Intel N100, perfect for classrooms and offices', 'MINI-N100', 199.00, 1, 1, 1
FROM categories c WHERE c.slug = 'mini-pcs' LIMIT 1;

INSERT IGNORE INTO `products`
  (`category_id`, `name_en`, `name_ar`, `slug`, `short_description_en`, `model`, `price`, `status`, `is_featured`, `sort_order`)
SELECT c.id, 'SP752K Edu Screen 75"', 'شاشة تعليمية SP752K', 'sp752k-edu-screen-75',
  '75" 4K Interactive Display with built-in whiteboard and AI teaching tools', 'SP752K', 1499.00, 1, 1, 1
FROM categories c WHERE c.slug = 'edu-screens' LIMIT 1;

-- ============================================================
-- Sample Specs for Education Pro Laptop
-- ============================================================
INSERT IGNORE INTO `product_specs` (`product_id`, `spec_key`, `spec_value`, `sort_order`)
SELECT p.id, 'Processor', 'Intel Core i5-12th Gen', 1 FROM products p WHERE p.slug = 'education-pro-laptop' LIMIT 1;
INSERT IGNORE INTO `product_specs` (`product_id`, `spec_key`, `spec_value`, `sort_order`)
SELECT p.id, 'RAM', '16GB DDR4', 2 FROM products p WHERE p.slug = 'education-pro-laptop' LIMIT 1;
INSERT IGNORE INTO `product_specs` (`product_id`, `spec_key`, `spec_value`, `sort_order`)
SELECT p.id, 'Storage', '512GB SSD', 3 FROM products p WHERE p.slug = 'education-pro-laptop' LIMIT 1;
INSERT IGNORE INTO `product_specs` (`product_id`, `spec_key`, `spec_value`, `sort_order`)
SELECT p.id, 'Display', '14" FHD IPS 1920x1080', 4 FROM products p WHERE p.slug = 'education-pro-laptop' LIMIT 1;
INSERT IGNORE INTO `product_specs` (`product_id`, `spec_key`, `spec_value`, `sort_order`)
SELECT p.id, 'Battery', '10 Hours', 5 FROM products p WHERE p.slug = 'education-pro-laptop' LIMIT 1;
INSERT IGNORE INTO `product_specs` (`product_id`, `spec_key`, `spec_value`, `sort_order`)
SELECT p.id, 'OS', 'Windows 11 Pro', 6 FROM products p WHERE p.slug = 'education-pro-laptop' LIMIT 1;
INSERT IGNORE INTO `product_specs` (`product_id`, `spec_key`, `spec_value`, `sort_order`)
SELECT p.id, 'Origin', 'Made in Jordan', 7 FROM products p WHERE p.slug = 'education-pro-laptop' LIMIT 1;

-- ============================================================
-- Default Static Pages
-- ============================================================
INSERT IGNORE INTO `pages` (`title_en`, `title_ar`, `slug`, `content_en`, `content_ar`, `status`) VALUES
('About Us',        'عن الشركة',        'about',          '<p>ISO CITY is the technology manufacturing and innovation arm of SFG Holding.</p>', '<p>ISO CITY هي الذراع التصنيعي والابتكاري لشركة SFG Holding.</p>', 1),
('Solutions',       'الحلول',           'solutions',      '<p>We offer integrated technology solutions for education, enterprise and government.</p>', '<p>نقدم حلول تقنية متكاملة للتعليم والقطاع الخاص والحكومة.</p>', 1),
('Partners',        'الشركاء',          'partners',       '<p>Our strategic partners across the MENA region.</p>', '<p>شركاؤنا الاستراتيجيون في منطقة الشرق الأوسط وشمال أفريقيا.</p>', 1),
('Contact Us',      'تواصل معنا',       'contact',        '<p>Get in touch with ISO CITY team.</p>', '<p>تواصل مع فريق ISO CITY.</p>', 1),
('FAQ',             'الأسئلة الشائعة',  'faq',            '<p>Frequently asked questions about ISO CITY.</p>', '<p>الأسئلة الأكثر شيوعاً حول ISO CITY.</p>', 1),
('Production Line', 'خط الإنتاج',       'production',     '<p>ISO CITY manufacturing and assembly line in Al-Fuheis, Jordan.</p>', '<p>خط تصنيع وتجميع ISO CITY في الفحيص، الأردن.</p>', 1),
('College',         'الكلية',           'college',        '<p>ISO Education Group college programs and partnerships.</p>', '<p>برامج كلية مجموعة ISO التعليمية وشراكاتها.</p>', 1);

-- ============================================================
-- Sample Partners
-- ============================================================
INSERT IGNORE INTO `partners` (`name`, `website`, `sort_order`, `status`) VALUES
('Silver Wolf',       'https://silverwolf.jo', 1, 1),
('Skylark',           '#',                     2, 1),
('EQRA Tech',         '#',                     3, 1),
('ISO Education',     '#',                     4, 1),
('Conversion MEP',    '#',                     5, 1),
('Global Education',  '#',                     6, 1);

-- ============================================================
-- NOTE: Admin user is created via admin/setup.php
-- Default credentials: admin@isocity.ai / IsoCityAdmin@2026
-- ============================================================
