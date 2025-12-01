-- Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS informedlens_db;
USE informedlens_db;

-- Table for Disciplines (e.g., Data Science, Engineering)
CREATE TABLE IF NOT EXISTS disciplines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for Journals
CREATE TABLE IF NOT EXISTS journals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    discipline_id INT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image_path VARCHAR(255),
    detail_link VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (discipline_id) REFERENCES disciplines(id) ON DELETE SET NULL
);

-- Table for Site Settings (for dynamic homepage content)
CREATE TABLE IF NOT EXISTS site_settings (
    setting_key VARCHAR(50) PRIMARY KEY,
    setting_value TEXT
);

-- Insert Sample Disciplines
INSERT INTO disciplines (name, slug) VALUES 
('Data Science', 'data-science'),
('Engineering', 'engineering'),
('Social Sciences', 'social-sciences'),
('Business & Management', 'business-management'),
('Health Sciences', 'health-sciences')
ON DUPLICATE KEY UPDATE name=name;

-- Insert Sample Journals
INSERT INTO journals (discipline_id, title, description, image_path, detail_link) VALUES 
(1, 'Journal of Big Data Research', 'Focusing on the latest advancements in big data analytics and machine learning.', 'assets/images/sample-journal.png', '#'),
(1, 'AI & Ethics Review', 'Exploring the ethical implications of artificial intelligence in modern society.', 'assets/images/sample-journal.png', '#'),
(2, 'Civil Engineering Today', 'Innovative solutions and research in civil infrastructure and urban planning.', 'assets/images/sample-journal.png', '#'),
(3, 'Global Social Dynamics', 'Analyzing social trends and cultural shifts in a connected world.', 'assets/images/sample-journal.png', '#'),
(4, 'Modern Business Strategy', 'Strategic insights for the evolving global marketplace.', 'assets/images/sample-journal.png', '#')
ON DUPLICATE KEY UPDATE title=title;

-- Insert Default Settings
INSERT INTO site_settings (setting_key, setting_value) VALUES 
('site_title', 'InformedLens'),
('welcome_message', 'Welcome to InformedLens'),
('welcome_subtext', 'Your portal for exploring cutting-edge academic research across multiple disciplines.'),
('contact_email', 'support@informedlens.com')
ON DUPLICATE KEY UPDATE setting_value=setting_value;
