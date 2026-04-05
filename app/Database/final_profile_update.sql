-- Final US Creative Profile Update (phpMyAdmin)
USE `db_uscreative`;

UPDATE `profile` SET 
  `company_name` = 'US Creative',
  `description` = 'Kami adalah digital agency yang berfokus pada pengembangan website dan solusi digital lainnya untuk membantu bisnis Anda berkembang di Kota Bogor.',
  `vision` = 'Menjadi partner digital terpercaya dalam membantu bisnis berkembang di era digital.',
  `mission` = 'Memberikan solusi digital yang relevan dan berdampak; Mengedepankan kualitas, performa, dan pengalaman pengguna; Membangun hubungan jangka panjang dengan klien.',
  `address` = 'Kota Bogor, Jawa Barat, Indonesia',
  `email` = 'firdausmila664@gmail.com',
  `phone` = '085924518195',
  `logo` = 'logo-uscreative.png'
WHERE `id` = 1;
