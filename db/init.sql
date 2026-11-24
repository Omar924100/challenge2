-- Echo — forum interne Carthage Systems
CREATE DATABASE IF NOT EXISTS carthage_echo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE carthage_echo;

CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(64) UNIQUE NOT NULL,
  password_hash VARCHAR(64) NOT NULL,
  email VARCHAR(128) NOT NULL,
  role VARCHAR(32) NOT NULL
);

CREATE TABLE posts (
  id INT PRIMARY KEY AUTO_INCREMENT,
  author VARCHAR(64) NOT NULL,
  title VARCHAR(200) NOT NULL,
  body TEXT,
  created_at VARCHAR(32)
);

CREATE TABLE reports (
  id INT PRIMARY KEY AUTO_INCREMENT,
  url VARCHAR(500) NOT NULL,
  reporter VARCHAR(64),
  processed TINYINT DEFAULT 0,
  created_at VARCHAR(32)
);

INSERT INTO users (username, password_hash, email, role) VALUES
('admin',    MD5('carthage2024'), 'moderation@carthage.tn',  'admin'),
('guest',    MD5('guest123'),     'guest@carthage.tn',       'member'),
('sofien.b', MD5('echo2025!x'),   'sofien.b@carthage.tn',    'member');

INSERT INTO posts (author, title, body, created_at) VALUES
('admin',    'Rappel — charte du forum', 'Bonjour a tous, merci de rester factuels et courtois. Les signalements sont traites sous 15 minutes.', '2026-09-01 09:12'),
('sofien.b', 'Nouvelle version de l''intranet RH', 'Le portail IntraRH v2 passe en test. Les retours vont dans le salon #rh.', '2026-09-03 14:40'),
('guest',    'Question badgeuses', 'Les badgeuses du 2e etage ne reconnaissent plus les nouveaux badges, quelqu''un a le meme probleme ?', '2026-09-04 08:55'),
('sofien.b', 'Rappel VPN', 'Le VPN passe en double facteur le mois prochain, préparez vos tokens.', '2026-09-10 11:02'),
('admin',    'Maintenance week-end', 'La base utilisateurs sera sauvegardée samedi 2h via /admin/backup.php (réservé modération).', '2026-09-12 17:20');
