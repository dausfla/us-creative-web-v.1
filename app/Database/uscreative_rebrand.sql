-- US Creative Rebrand Update
USE `db_uscreative`;

-- Update Profile
UPDATE `profile` SET 
  `company_name` = 'US Creative',
  `logo` = 'logo-uscreative.png',
  `description` = 'Kami membantu brand berkembang melalui solusi digital yang cepat, scalable, dan dirancang dengan strategi tepat.',
  `vision` = 'Menjadi partner digital terpercaya untuk bisnis Indonesia.',
  `mission` = 'Membangun website dan aplikasi yang bekerja keras untuk klien kami.',
  `address` = 'Jakarta, Indonesia',
  `email` = 'hello@uscreative.id',
  `phone` = '+62 812 3456 7890';

-- Update Services (US Creative services)
UPDATE `services` SET 
  `service_name` = 'Website Development',
  `description` = 'Website custom, responsive, dan SEO-friendly untuk bisnis Anda.',
  `icon` = 'fas fa-laptop-code'
WHERE `id` = 1;

UPDATE `services` SET 
  `service_name` = 'Digital Marketing',
  `description` = 'SEO, Google Ads, Social Media Marketing untuk meningkatkan leads.',
  `icon` = 'fas fa-bullhorn'
WHERE `id` = 2;

UPDATE `services` SET 
  `service_name` = 'Branding & Design',
  `description` = 'Logo design, brand identity, dan visual design yang memorable.',
  `icon` = 'fas fa-palette'
WHERE `id` = 3;

-- Insert more services if needed
INSERT INTO `services` (`service_name`, `description`, `icon`) VALUES
('Mobile App', 'Android & iOS app development dengan teknologi terbaru.', 'fas fa-mobile-alt'),
('E-commerce', 'Toko online lengkap dengan payment gateway dan inventory.', 'fas fa-shopping-cart'),
('Maintenance', 'Layanan maintenance bulanan dan support teknis 24/7.', 'fas fa-tools');

-- Gallery titles (keep images)
UPDATE `gallery` SET `title` = 'Website E-commerce Project' WHERE `id` = 1;
UPDATE `gallery` SET `title` = 'Corporate Branding' WHERE `id` = 2;
UPDATE `gallery` SET `title` = 'Mobile App UI/UX' WHERE `id` = 3;
