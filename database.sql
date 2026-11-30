CREATE DATABASE IF NOT EXISTS mushola_al_barkah
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mushola_al_barkah;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS settings (
  setting_key VARCHAR(100) PRIMARY KEY,
  setting_value TEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS posts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  content TEXT NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS gallery (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  image VARCHAR(255) NOT NULL,
  caption VARCHAR(200) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO settings (setting_key, setting_value) VALUES
('hero_title','MUSHOLA AL BARKAH'),
('hero_text','Tempat ibadah, menuntut ilmu, mempererat ukhuwah Islamiyah dan membangun generasi yang berakhlak mulia.'),
('about_title','Rumah Ibadah dan Pusat Kebersamaan'),
('about_text','Mushola Al Barkah merupakan tempat ibadah umat Islam yang menjadi pusat kegiatan keagamaan, pembinaan akhlak, serta mempererat tali silaturahmi masyarakat.'),
('address','Silakan isi alamat lengkap Mushola Al Barkah'),
('whatsapp',''),
('email',''),
('prayer_subuh','04:35'),('prayer_dzuhur','12:05'),('prayer_ashar','15:25'),
('prayer_maghrib','18:05'),('prayer_isya','19:15'),
('hero_image',''),('about_image','');
