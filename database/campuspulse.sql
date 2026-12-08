-- CampusPulse database seed
-- Import this file using phpMyAdmin or: mysql -u root < campuspulse.sql
CREATE DATABASE IF NOT EXISTS campuspulse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campuspulse;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    student_id VARCHAR(40) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student','admin') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_role (role)
) ENGINE=InnoDB;

CREATE TABLE events (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    category VARCHAR(40) NOT NULL,
    description TEXT NOT NULL,
    venue VARCHAR(180) NOT NULL,
    organizer VARCHAR(120) NOT NULL,
    event_date DATETIME NOT NULL,
    end_date DATETIME NULL,
    capacity INT UNSIGNED NOT NULL DEFAULT 80,
    status ENUM('published','draft') NOT NULL DEFAULT 'published',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_events_date_status (event_date, status),
    INDEX idx_events_category (category),
    CONSTRAINT chk_event_capacity CHECK (capacity > 0)
) ENGINE=InnoDB;

CREATE TABLE registrations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    event_id BIGINT UNSIGNED NOT NULL,
    status ENUM('active','cancelled') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_registration_user_event (user_id, event_id),
    INDEX idx_registrations_event_status (event_id, status),
    INDEX idx_registrations_user_status (user_id, status),
    CONSTRAINT fk_registrations_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_registrations_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Demo credentials (change these after importing in any real deployment)
-- Student: student@campuspulse.test / Student@123
-- Admin:   admin@campuspulse.test / Admin@123
INSERT INTO users (id, name, email, student_id, password, role) VALUES
(1, 'CampusPulse Admin', 'admin@campuspulse.test', 'ADMIN-001', '$2y$12$NjiwGVaJ8KxdLCcd7eNaguM5XfIgzIUtKshOds26jSdRMLQ2ubjZa', 'admin'),
(2, 'Alex Morgan', 'student@campuspulse.test', 'DEMO-2026-01', '$2y$12$G0VMEXcd4qPh9S5ZRcH8ceh0MX59F75mRD9K3XcxXrV7Vc/0n3Csu', 'student'),
(3, 'Taylor Kim', 'taylor@campuspulse.test', 'DEMO-2026-02', '$2y$12$G0VMEXcd4qPh9S5ZRcH8ceh0MX59F75mRD9K3XcxXrV7Vc/0n3Csu', 'student');

INSERT INTO events (id, title, category, description, venue, organizer, event_date, end_date, capacity, status) VALUES
(1, 'Build the Future: AI & Innovation Summit', 'Technology', 'A high-energy day exploring how artificial intelligence, responsible innovation, and emerging technologies are changing the world. Hear student ideas, join practical discussions, and connect with people who love building what comes next.', 'Main Auditorium', 'ULAB Computer Programming Club', '2026-12-12 10:00:00', '2026-12-12 16:00:00', 160, 'published'),
(2, 'The Career Canvas: Portfolio & Personal Brand', 'Career', 'Turn your projects and experiences into a story employers can understand. This interactive session covers portfolio structure, professional presence, and practical ways to communicate your strengths.', 'Multipurpose Hall', 'Career Services & Alumni Network', '2026-12-15 14:00:00', '2026-12-15 16:30:00', 90, 'published'),
(3, 'Canvas of Culture: Creative Showcase', 'Culture', 'An afternoon celebrating art, music, photography, poetry, and the many creative voices in the student community. Come to exhibit, perform, or simply discover something new.', 'Open Courtyard', 'Cultural Forum', '2026-12-19 15:30:00', '2026-12-19 19:00:00', 120, 'published'),
(4, 'Campus Cup: Friendly Futsal League', 'Sports', 'Bring your team spirit to a friendly inter-department futsal event focused on participation, teamwork, and fair play. Spectators are welcome and no prior competition experience is needed.', 'University Sports Ground', 'ULAB Sports Club', '2026-12-22 09:00:00', '2026-12-22 13:00:00', 100, 'published'),
(5, 'Design Sprint: From Problem to Prototype', 'Workshop', 'Work in small teams to understand a real user problem, sketch a solution, and test a simple prototype. This beginner-friendly workshop values curiosity and collaboration over prior design experience.', 'Innovation Lab, Room 402', 'Innovation & Entrepreneurship Centre', '2027-01-05 11:00:00', '2027-01-05 15:00:00', 45, 'published'),
(6, 'Green Campus Day', 'Community', 'Join a practical campus sustainability initiative. Student volunteers will share ideas for reducing waste, caring for shared spaces, and making everyday campus habits more sustainable.', 'Central Campus Lawn', 'Green Campus Society', '2027-01-09 09:30:00', '2027-01-09 12:00:00', 75, 'published'),
(7, 'Open Mic: Stories After Class', 'Culture', 'A relaxed evening for spoken word, short stories, acoustic music, and thoughtful conversations. Sign up to share something or come listen and support fellow students.', 'Student Lounge', 'Literary & Arts Circle', '2027-01-13 17:00:00', '2027-01-13 19:30:00', 65, 'published'),
(8, 'Web Builders Meetup', 'Technology', 'A student-led meetup about modern web development, accessible interfaces, database-backed applications, and lessons learned while building real projects. Bring a question or a project idea.', 'Computer Lab 3', 'Web & Developers Community', '2027-01-18 13:00:00', '2027-01-18 15:00:00', 80, 'published'),
(9, 'Draft: Spring Innovation Challenge', 'Technology', 'An unpublished placeholder event. Admins can edit it and publish it when the details are confirmed.', 'To be announced', 'Innovation & Entrepreneurship Centre', '2027-02-10 10:00:00', NULL, 100, 'draft');

INSERT INTO registrations (user_id, event_id, status) VALUES
(2, 1, 'active'),
(2, 3, 'active'),
(3, 1, 'active'),
(3, 2, 'active');
