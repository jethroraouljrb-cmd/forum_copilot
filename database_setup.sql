-- database_setup.sql
-- create database
CREATE DATABASE IF NOT EXISTS forum_copilot
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE forum_copilot;

/*
  Schema migration notes:
  - the old `faculties` table has been renamed to `facultes` and now
    contains a description field.
  - a new `departements` table holds department names linked to a
    faculte.
  - `users` keeps foreign keys to both tables instead of a free-text
    faculty column.
  - `topics` now refers to `facultes` as well.
*/

-- drop existing tables if re-running script (safe for development)
DROP TABLE IF EXISTS chat_replies;
DROP TABLE IF EXISTS chat_messages;
DROP TABLE IF EXISTS admin_messages;
DROP TABLE IF EXISTS announcements;
DROP TABLE IF EXISTS replies;
DROP TABLE IF EXISTS topics;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS departements;
DROP TABLE IF EXISTS facultes;

-- faculte table
CREATE TABLE facultes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom_faculte VARCHAR(150) NOT NULL,
  description TEXT
) ENGINE=InnoDB;

-- departements table
CREATE TABLE departements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom_departement VARCHAR(150) NOT NULL,
  faculte_id INT NOT NULL,
  FOREIGN KEY (faculte_id) REFERENCES facultes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- users table (recreated with new columns)
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  faculte_id INT NULL,
  departement_id INT NULL,
  photo VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (faculte_id) REFERENCES facultes(id),
  FOREIGN KEY (departement_id) REFERENCES departements(id)
) ENGINE=InnoDB;

-- topics table (adjusted foreign key name)
CREATE TABLE topics (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  content TEXT NOT NULL,
  user_id INT NOT NULL,
  faculte_id INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (faculte_id) REFERENCES facultes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- replies table (unchanged)
CREATE TABLE replies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  content TEXT NOT NULL,
  user_id INT NOT NULL,
  topic_id INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (topic_id) REFERENCES topics(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- insert faculties and departments data
INSERT INTO facultes (nom_faculte, description) VALUES
('FACULTÉ DE TECHNOLOGIE ET SCIENCE DE L’INGÉNIEUR',''),
('FACULTÉ DES SCIENCES ÉCONOMIQUES ET DE GESTION',''),
('FACULTÉ DES SCIENCES JURIDIQUES',''),
('FACULTÉ DE LEADERSHIP',''),
('FACULTÉ DE PSYCHOLOGIE',''),
('FACULTÉ DE THÉOLOGIE',''),
('FACULTÉ DE COMMUNICATION','');

-- departments for each faculty
INSERT INTO departements (nom_departement, faculte_id)
SELECT 'Génie Informatique', id FROM facultes WHERE nom_faculte='FACULTÉ DE TECHNOLOGIE ET SCIENCE DE L’INGÉNIEUR';
INSERT INTO departements (nom_departement, faculte_id)
SELECT 'Génie Électromécanique', id FROM facultes WHERE nom_faculte='FACULTÉ DE TECHNOLOGIE ET SCIENCE DE L’INGÉNIEUR';

INSERT INTO departements (nom_departement, faculte_id)
SELECT 'Sciences de Gestion', id FROM facultes WHERE nom_faculte='FACULTÉ DES SCIENCES ÉCONOMIQUES ET DE GESTION';
INSERT INTO departements (nom_departement, faculte_id)
SELECT 'Agribusiness', id FROM facultes WHERE nom_faculte='FACULTÉ DES SCIENCES ÉCONOMIQUES ET DE GESTION';
INSERT INTO departements (nom_departement, faculte_id)
SELECT 'Informatique de Gestion', id FROM facultes WHERE nom_faculte='FACULTÉ DES SCIENCES ÉCONOMIQUES ET DE GESTION';

INSERT INTO departements (nom_departement, faculte_id)
SELECT 'Droit', id FROM facultes WHERE nom_faculte='FACULTÉ DES SCIENCES JURIDIQUES';

-- announcements table (global notices by admin)
CREATE TABLE IF NOT EXISTS announcements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  content TEXT NOT NULL,
  user_id INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- chat messages table for faculty discussion
CREATE TABLE IF NOT EXISTS chat_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  content TEXT NOT NULL,
  user_id INT NOT NULL,
  faculte_id INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (faculte_id) REFERENCES facultes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- replies to chat messages
CREATE TABLE IF NOT EXISTS chat_replies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  content TEXT NOT NULL,
  user_id INT NOT NULL,
  chat_id INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (chat_id) REFERENCES chat_messages(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- admin messages (students contacting admin)
CREATE TABLE IF NOT EXISTS admin_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  content TEXT NOT NULL,
  user_id INT NOT NULL,
  is_read BOOLEAN DEFAULT FALSE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

