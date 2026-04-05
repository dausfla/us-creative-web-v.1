-- Profile Table Clean Reset - Run in phpMyAdmin or MySQL
TRUNCATE TABLE `profile`;
INSERT INTO `profile` (`id`, `company_name`, `logo`, `description`, `vision`, `mission`, `address`, `email`, `phone`, `created_at`, `updated_at`) VALUES
(1, 'US Creative', NULL, 'Digital agency profesional untuk website dan solusi digital modern.', 'Menjadi partner digital terpercaya', 'Solusi berkualitas dan berkelanjutan', 'Kota Bogor, Jawa Barat', 'contact@uscreative.com', '085924518195', NOW(), NOW());
