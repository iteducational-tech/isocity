-- ISO CITY — Monitors and Education Products
-- Source: the site's original static catalog (products.php fallback + product-detail.php),
-- moved into the database so these products get cards alongside the imported devices.
-- Specs are the catalog's marketing values, not measured from devices.
SET NAMES utf8mb4;
START TRANSACTION;

-- ───────────── Monitors (category 5) ─────────────
INSERT INTO products (category_id,name_en,name_ar,slug,short_description_en,description_en,model,status,is_featured,sort_order)
VALUES (5,'ISO Monitor 24" FHD IPS','شاشة ISO مقاس 24 بوصة FHD IPS','monitor-24-fhd',
        '24" FHD IPS · 75 Hz · HDMI, DisplayPort, VGA · Low Blue Light',
        'A reliable 24-inch FHD monitor for everyday office and education use. IPS technology with wide viewing angles, Low Blue Light mode, and VESA compatibility for clean desk setups.',
        'MON-24',1,0,1);
SET @m24 = LAST_INSERT_ID();
INSERT INTO product_specs (product_id,spec_key,spec_value,sort_order) VALUES
(@m24,'Display','24" FHD IPS (1920 × 1080)',1),
(@m24,'Refresh Rate','75 Hz',2),
(@m24,'Response Time','5 ms GtG',3),
(@m24,'Ports','HDMI 1.4, DisplayPort 1.2, VGA',4),
(@m24,'Ergonomics','Tilt adjust, VESA 100 × 100',5),
(@m24,'Features','Low Blue Light, Flicker-Free, Auto Brightness',6),
(@m24,'Power','< 25 W typical',7),
(@m24,'Weight','3.8 kg (without stand)',8),
(@m24,'Warranty','3 years',9),
(@m24,'Special','Edge-to-edge slim bezel design',10);

INSERT INTO products (category_id,name_en,name_ar,slug,short_description_en,description_en,model,status,is_featured,sort_order)
VALUES (5,'ISO Monitor 27" QHD IPS','شاشة ISO مقاس 27 بوصة QHD IPS','monitor-27-qhd',
        '27" QHD IPS · 100 Hz · HDR10 · USB-C 65 W power delivery',
        'Step up to QHD clarity on a 27-inch IPS panel. USB-C with 65 W power delivery connects and charges your laptop in a single cable. HDR10 and 100 Hz make it equally suited for productivity and media.',
        'MON-27',1,1,2);
SET @m27 = LAST_INSERT_ID();
INSERT INTO product_specs (product_id,spec_key,spec_value,sort_order) VALUES
(@m27,'Display','27" QHD IPS (2560 × 1440)',1),
(@m27,'Refresh Rate','100 Hz',2),
(@m27,'HDR','HDR10',3),
(@m27,'Ports','HDMI 2.0, DisplayPort 1.4, USB-C 65 W PD',4),
(@m27,'Ergonomics','Height, tilt, swivel, pivot, VESA 100',5),
(@m27,'Colour','99% sRGB, ΔE < 2',6),
(@m27,'Power','< 32 W typical',7),
(@m27,'Weight','5.2 kg (without stand)',8),
(@m27,'Warranty','3 years',9),
(@m27,'Special','KVM switch, daisy-chain via USB-C',10);

INSERT INTO products (category_id,name_en,name_ar,slug,short_description_en,description_en,model,status,is_featured,sort_order)
VALUES (5,'ISO Monitor 32" Curved QHD','شاشة ISO منحنية مقاس 32 بوصة QHD','monitor-32-curved-qhd',
        '32" curved VA 1500R · QHD · 165 Hz · 1 ms · AMD FreeSync Premium',
        'Immersive 32-inch curved gaming monitor. 1500R curvature with 165 Hz refresh rate and 1 ms response time delivers buttery-smooth gameplay. AMD FreeSync Premium eliminates tearing. Subtle RGB ambient lighting enhances the atmosphere.',
        'MON-32C',1,0,3);
SET @m32 = LAST_INSERT_ID();
INSERT INTO product_specs (product_id,spec_key,spec_value,sort_order) VALUES
(@m32,'Display','32" Curved VA (1500R), QHD (2560 × 1440)',1),
(@m32,'Refresh Rate','165 Hz',2),
(@m32,'Response Time','1 ms MPRT',3),
(@m32,'Sync','AMD FreeSync Premium',4),
(@m32,'Ports','HDMI 2.1 ×2, DisplayPort 1.4, USB-A ×2',5),
(@m32,'HDR','HDR400',6),
(@m32,'Extras','RGB ambient lighting, crosshair overlay, FPS counter',7),
(@m32,'Ergonomics','Height, tilt, VESA 100',8),
(@m32,'Weight','7.5 kg (without stand)',9),
(@m32,'Special','Game modes, black equaliser, low input lag',10);

-- ───────────── Education Products (category 8) ─────────────
INSERT INTO products (category_id,name_en,name_ar,slug,short_description_en,description_en,model,status,is_featured,sort_order)
VALUES (8,'Fundamental Programming Experiment Box','صندوق تجارب البرمجة الأساسية','fundamental-programming-experiment-box',
        'BBC Micro:bit V2 · 20+ guided experiments · Block coding + MicroPython · Ages 8+',
        'Hands-on coding kit for ages 8+. Includes a Micro:bit board, 20+ guided experiments, and a full Arabic manual with colourful coding cards. Designed to align with Jordan''s national STEM curriculum.',
        'EDU-PROG-F',1,1,1);
SET @ef = LAST_INSERT_ID();
INSERT INTO product_specs (product_id,spec_key,spec_value,sort_order) VALUES
(@ef,'Board','BBC Micro:bit V2',1),
(@ef,'Experiments','20+ guided projects',2),
(@ef,'Language','Block coding + MicroPython',3),
(@ef,'Manual','Full colour Arabic + English',4),
(@ef,'Sensors','Light, temperature, accelerometer, compass',5),
(@ef,'Connectivity','Bluetooth, USB',6),
(@ef,'Box Contents','Micro:bit, battery pack, cables, coding cards, manual',7),
(@ef,'Age Range','8+ years',8),
(@ef,'Curriculum','Aligned with Jordan STEM standards',9),
(@ef,'Special','Online teacher portal with lesson plans',10);

INSERT INTO products (category_id,name_en,name_ar,slug,short_description_en,description_en,model,status,is_featured,sort_order)
VALUES (8,'Advanced Programming Experiment Box','صندوق تجارب البرمجة المتقدمة','advanced-programming-experiment-box',
        'Arduino Uno R4 · 40+ guided experiments · IoT module + AI vision camera · Ages 12+',
        'Take coding further with Arduino, real-world sensors, an IoT module, and an AI vision camera. 40+ experiments progress from intermediate to advanced. Designed for ages 12+ and secondary-school STEM labs.',
        'EDU-PROG-A',1,0,2);
SET @ea = LAST_INSERT_ID();
INSERT INTO product_specs (product_id,spec_key,spec_value,sort_order) VALUES
(@ea,'Board','Arduino Uno R4 + Expansion Shield',1),
(@ea,'Experiments','40+ guided projects',2),
(@ea,'Language','C/C++, Python',3),
(@ea,'Modules','IoT Wi-Fi, AI Vision Camera, LCD, Motor Driver',4),
(@ea,'Sensors','Ultrasonic, IR, humidity, soil moisture, gas, PIR',5),
(@ea,'Box Contents','Arduino, sensors, breadboard, wires, manual',6),
(@ea,'Age Range','12+ years',7),
(@ea,'Curriculum','MoE Secondary STEM alignment',8),
(@ea,'Manual','Arabic + English, full colour',9),
(@ea,'Special','Cloud dashboard for IoT experiments',10);

INSERT INTO products (category_id,name_en,name_ar,slug,short_description_en,description_en,model,status,is_featured,sort_order)
VALUES (8,'AIoT Smart Home Kit','حقيبة المنزل الذكي AIoT','aiot-smart-home-kit',
        'ESP32 + AI module · Arabic voice commands · Wi-Fi, Bluetooth, MQTT · Ages 14+',
        'Build a miniature AI-powered smart home. Students learn IoT, voice control, Arabic NLP, and app development through hands-on projects. Full curriculum included with teacher support materials.',
        'EDU-AIOT-SH',1,1,3);
SET @es = LAST_INSERT_ID();
INSERT INTO product_specs (product_id,spec_key,spec_value,sort_order) VALUES
(@es,'Board','ESP32 + AI Inference Module',1),
(@es,'Projects','Smart lighting, voice door lock, climate control, security system',2),
(@es,'AI Features','Arabic voice commands, face detection, gesture control',3),
(@es,'App','ISO Smart Home app builder (drag & drop)',4),
(@es,'Sensors','Temperature, humidity, motion, light, sound, RFID',5),
(@es,'Actuators','Servo, relay, buzzer, RGB LED strip, LCD',6),
(@es,'Connectivity','Wi-Fi, Bluetooth, MQTT',7),
(@es,'Age Range','14+ years',8),
(@es,'Curriculum','Full 30-lesson curriculum, Arabic + English',9),
(@es,'Special','Arabic NLP module, teacher dashboard, certificates',10);

COMMIT;
