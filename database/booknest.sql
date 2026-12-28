-- =====================================================================
-- booknest.sql  -  The BookNest database: tables and sample data
-- ---------------------------------------------------------------------
-- How to use it:
--   1. Start Apache and MySQL in the XAMPP Control Panel.
--   2. Open http://localhost/phpmyadmin and choose the "Import" tab.
--   3. Choose this file and press "Import" (or "Go").
--
-- Importing the file again deletes the old BookNest tables and puts the
-- sample data back, so it is also the "reset" button while you test.
-- Every date is counted from today, so the demo always looks current.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS booknest CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE booknest;

-- The names in the sample data are UTF-8 text
SET NAMES utf8mb4;

-- "Today" must be the same day here and on the site (config/db.php uses this zone too)
SET time_zone = '+06:00';

-- Child tables are dropped before the tables they point to
DROP TABLE IF EXISTS login_attempts;
DROP TABLE IF EXISTS activity_log;
DROP TABLE IF EXISTS library_rules;
DROP TABLE IF EXISTS visit_passes;
DROP TABLE IF EXISTS extra_books;
DROP TABLE IF EXISTS book_requests;
DROP TABLE IF EXISTS loans;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS sections;
DROP TABLE IF EXISTS visitors;
DROP TABLE IF EXISTS librarians;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS users;


-- =====================================================================
-- 1. PEOPLE
--    users holds what every account has. students, librarians and
--    visitors hold the extra details of one type (one row per user).
-- =====================================================================
CREATE TABLE users (
    user_id       INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(60)  NOT NULL,
    username      VARCHAR(30)  NOT NULL UNIQUE,
    email         VARCHAR(100) NOT NULL UNIQUE,
    phone         CHAR(11)     NOT NULL,
    gender        ENUM('Male', 'Female', 'Other') NULL,       -- NULL when an admin made the account
    date_of_birth DATE NULL,
    password_hash VARCHAR(255) NOT NULL,                      -- never the password itself
    role          ENUM('Admin', 'Librarian', 'Student', 'Visitor') NOT NULL,
    status        ENUM('Active', 'Pending', 'Blocked') NOT NULL DEFAULT 'Active',
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB AUTO_INCREMENT=101;

CREATE TABLE students (
    user_id            INT PRIMARY KEY,
    student_id         CHAR(10)     NOT NULL UNIQUE,          -- AIUB ID, e.g. 23-51234-1
    department         VARCHAR(20)  NOT NULL,
    semester           VARCHAR(5)   NOT NULL,
    favourite_subjects VARCHAR(100) NOT NULL DEFAULT '',
    goal_target        TINYINT      NOT NULL DEFAULT 10,      -- reading goal: how many books
    goal_period        ENUM('This semester', 'This year') NOT NULL DEFAULT 'This semester',
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE librarians (
    user_id          INT PRIMARY KEY,
    employee_id      CHAR(8)     NOT NULL UNIQUE,             -- e.g. EMP-1001
    qualification    VARCHAR(10) NOT NULL,
    experience_years TINYINT     NOT NULL,
    shift            ENUM('Morning', 'Evening') NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE visitors (
    user_id      INT PRIMARY KEY,
    nid          VARCHAR(17)  NOT NULL UNIQUE,                -- National ID: 10, 13 or 17 digits
    occupation   VARCHAR(30)  NOT NULL,
    organization VARCHAR(100) NOT NULL DEFAULT '',            -- optional on the form
    address      VARCHAR(200) NOT NULL,
    interests    VARCHAR(100) NOT NULL DEFAULT '',
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- =====================================================================
-- 2. BOOKS
--    A section is a part of the building. Six sections hold books and
--    are used as book categories; two are other places on the map.
-- =====================================================================
CREATE TABLE sections (
    section_id   INT AUTO_INCREMENT PRIMARY KEY,
    section_name VARCHAR(40)  NOT NULL UNIQUE,
    floor_no     TINYINT      NOT NULL,                       -- 0 = ground floor
    place        VARCHAR(100) NOT NULL,
    tip          VARCHAR(150) NOT NULL,
    holds_books  TINYINT(1)   NOT NULL DEFAULT 1              -- 1 = can be the category of a book
) ENGINE=InnoDB;

-- There is no "available" column: available = copies - loans that are still open.
-- Counting it from the loans table means the two numbers can never disagree.
CREATE TABLE books (
    book_id        INT AUTO_INCREMENT PRIMARY KEY,
    title          VARCHAR(150) NOT NULL,
    author         VARCHAR(100) NOT NULL,
    section_id     INT          NOT NULL,
    isbn           CHAR(13)     NOT NULL UNIQUE,
    published_year SMALLINT     NOT NULL,
    copies         TINYINT      NOT NULL,
    shelf          VARCHAR(5)   NOT NULL,                     -- e.g. A-1
    FOREIGN KEY (section_id) REFERENCES sections(section_id)
) ENGINE=InnoDB AUTO_INCREMENT=101;


-- =====================================================================
-- 3. WHAT PEOPLE DO IN THE LIBRARY
-- =====================================================================

-- return_date is NULL while the student still has the book.
-- The two foreign keys have no ON DELETE CASCADE, so MySQL refuses to
-- delete a book or a student that has loan records.
CREATE TABLE loans (
    loan_id     INT AUTO_INCREMENT PRIMARY KEY,
    book_id     INT        NOT NULL,
    user_id     INT        NOT NULL,                          -- the student
    issue_date  DATE       NOT NULL,
    due_date    DATE       NOT NULL,
    return_date DATE       NULL,
    renewals    TINYINT    NOT NULL DEFAULT 0,
    damaged     TINYINT(1) NOT NULL DEFAULT 0,
    fine        INT        NOT NULL DEFAULT 0,                -- in Taka, set when the book comes back
    reminded_at DATETIME   NULL,                              -- last time a librarian sent a reminder
    FOREIGN KEY (book_id) REFERENCES books(book_id),
    FOREIGN KEY (user_id) REFERENCES students(user_id)
) ENGINE=InnoDB AUTO_INCREMENT=101;

CREATE TABLE book_requests (
    request_id   INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT          NOT NULL,                       -- the student
    title        VARCHAR(150) NOT NULL,
    author       VARCHAR(100) NOT NULL,
    request_type ENUM('Purchase', 'Reserve') NOT NULL,
    priority     ENUM('Low', 'Normal', 'Urgent') NOT NULL DEFAULT 'Normal',
    reason       VARCHAR(200) NOT NULL,
    status       ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
    reply        VARCHAR(200) NOT NULL DEFAULT '',            -- the librarian's answer
    requested_on DATE         NOT NULL,
    FOREIGN KEY (user_id) REFERENCES students(user_id) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=101;

-- Books a student read outside the library (counted in the reading goal)
CREATE TABLE extra_books (
    extra_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id  INT          NOT NULL,                           -- the student
    title    VARCHAR(150) NOT NULL,
    added_on DATE         NOT NULL,
    FOREIGN KEY (user_id) REFERENCES students(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE visit_passes (
    pass_id    INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT          NOT NULL,                         -- the visitor who booked it
    full_name  VARCHAR(60)  NOT NULL,
    email      VARCHAR(100) NOT NULL,
    phone      CHAR(11)     NOT NULL,
    visit_date DATE         NOT NULL,
    slot       ENUM('Morning', 'Afternoon', 'Evening') NOT NULL,
    purpose    ENUM('Reading', 'Research', 'Tour') NOT NULL,
    guests     TINYINT      NOT NULL DEFAULT 0,               -- people who come along
    FOREIGN KEY (user_id) REFERENCES visitors(user_id) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=101;


-- =====================================================================
-- 4. SETTINGS AND SECURITY
-- =====================================================================

-- One row only: the rules that the whole library uses
CREATE TABLE library_rules (
    rule_id      TINYINT PRIMARY KEY,
    fine_per_day TINYINT NOT NULL,                            -- Taka for each late day
    loan_days    TINYINT NOT NULL,
    max_books    TINYINT NOT NULL,
    renew_days   TINYINT NOT NULL,
    max_renewals TINYINT NOT NULL
) ENGINE=InnoDB;

-- username is copied into the log, so it stays readable after an account is deleted
CREATE TABLE activity_log (
    log_id        INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT          NULL,
    username      VARCHAR(100) NOT NULL,
    activity_type ENUM('User', 'Book', 'Loan', 'Request', 'Pass', 'Security', 'Settings') NOT NULL,
    message       VARCHAR(255) NOT NULL,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Wrong passwords of the last minutes; too many of them pause the login
CREATE TABLE login_attempts (
    attempt_id   INT AUTO_INCREMENT PRIMARY KEY,
    username     VARCHAR(100) NOT NULL,                       -- what was typed, not a real user_id
    attempted_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- =====================================================================
-- 5. SAMPLE DATA
--    The password of each account is written in the comment beside it.
--    The table stores only the hash made by PHP's password_hash().
-- =====================================================================
INSERT INTO users (user_id, full_name, username, email, phone, gender, date_of_birth, password_hash, role, status, created_at) VALUES
-- admin / admin1234
(101, 'Rifat Hasan',   'admin',     'admin@booknest.edu',  '01711000001', 'Male',   '1988-03-14', '$2y$10$Y5mu7kLw2F0naeQrUer6aenvTJDGPbeINlI.IC16NoD5rSLDPiJ0i', 'Admin',     'Active',  NOW() - INTERVAL 120 DAY),
-- librarian / library123
(102, 'Sadia Akter',   'librarian', 'sadia@booknest.edu',  '01711000002', 'Female', '1992-07-02', '$2y$10$7NFxdIqDAXg532hvoiEau.mCLDwPIxA0ME1fElpUwQKrqyypcr2mu', 'Librarian', 'Active',  NOW() - INTERVAL 118 DAY),
-- mitu / mitu12345
(103, 'Mitu Sarker',   'mitu',      'mitu@booknest.edu',   '01711000007', 'Female', '1997-11-20', '$2y$10$iKxEsy0fVChE.90XLEOZw.fMeIwrE4tpiXsA/GUeI7qXdv/eGcQDG', 'Librarian', 'Active',  NOW() - INTERVAL 90 DAY),
-- jamal / jamal1234 (waiting for approval, so login is refused)
(104, 'Jamal Uddin',   'jamal',     'jamal@mail.com',      '01711000010', 'Male',   '1999-01-09', '$2y$10$cPVrqK3Ix2s5gbG/51etgunml3YZHCm.dyXirfZLdZoRGhcvo6QBu', 'Librarian', 'Pending', NOW() - INTERVAL 1 DAY),
-- student / student123
(105, 'Rahim Uddin',   'student',   'rahim@student.edu',   '01711000003', 'Male',   '2004-05-17', '$2y$10$9c9QY8rg3Im88Dva1NDyAufPOlO.wlt44FH.NUFZn/7Tw5eJUIOZG', 'Student',   'Active',  NOW() - INTERVAL 100 DAY),
-- karim / karim1234
(106, 'Karim Hasan',   'karim',     'karim@student.edu',   '01711000004', 'Male',   '2003-09-30', '$2y$10$wZx9iBPNG0u5RHbMBqGfOeSCMrPWLZb.oRTQzRUA7Sbrmk4Ncot1u', 'Student',   'Active',  NOW() - INTERVAL 99 DAY),
-- nadia / nadia1234
(107, 'Nadia Rahman',  'nadia',     'nadia@student.edu',   '01711000005', 'Female', '2005-12-11', '$2y$10$t0INkwGuJs1M3fksgxhCbOriwnJAVyuiCjdmoHZNdeY70KyTmVhmS', 'Student',   'Active',  NOW() - INTERVAL 80 DAY),
-- tanvir / tanvir123 (blocked, so login is refused)
(108, 'Tanvir Ahmed',  'tanvir',    'tanvir@student.edu',  '01711000006', 'Male',   '2002-02-25', '$2y$10$sVoi3dD548zWRCcPf/5wqOtEjmPbYdNKTbqajn5s2yho/7Pygpiq6', 'Student',   'Blocked', NOW() - INTERVAL 110 DAY),
-- visitor / visitor123
(109, 'Farhana Kabir', 'visitor',   'farhana@mail.com',    '01712345678', 'Female', '1990-08-05', '$2y$10$b7sDLkZDD2yEAi0rporEg.B2FuUaxokBR4kPrJ5RESPBZytl6ksi2', 'Visitor',   'Active',  NOW() - INTERVAL 40 DAY),
-- imran / imran1234
(110, 'Imran Hossain', 'imran',     'imran@mail.com',      '01898765432', 'Male',   '1985-04-19', '$2y$10$vC58G/eJM9ItAoRpHpUdb.IDg.JH.9rXO4SQN9I40KGhhmUb47w02', 'Visitor',   'Active',  NOW() - INTERVAL 35 DAY);

INSERT INTO students (user_id, student_id, department, semester, favourite_subjects, goal_target, goal_period) VALUES
(105, '23-51234-1', 'CSE', '5th', 'Computer Science, Mathematics', 10, 'This semester'),
(106, '22-48765-2', 'EEE', '7th', 'Mathematics',                    8, 'This year'),
(107, '24-55120-3', 'BBA', '2nd', 'Literature, History',           12, 'This year'),
(108, '21-44001-1', 'CSE', '8th', '',                              10, 'This semester');

INSERT INTO librarians (user_id, employee_id, qualification, experience_years, shift) VALUES
(102, 'EMP-1001', 'MLIS', 6, 'Morning'),
(103, 'EMP-1002', 'BLIS', 2, 'Evening'),
(104, 'EMP-1003', 'BLIS', 1, 'Morning');

INSERT INTO visitors (user_id, nid, occupation, organization, address, interests) VALUES
(109, '1990123456789', 'Teacher',    'Green Valley School', 'House 12, Road 5, Banani, Dhaka',    'Reading, Events'),
(110, '1234567890',    'Researcher', 'Self-employed',       'Flat 4B, Sector 7, Uttara, Dhaka',   'Research');

INSERT INTO sections (section_id, section_name, floor_no, place, tip, holds_books) VALUES
(1, 'Computer Science', 1, 'Zone A, shelves A-1 to A-9',             'Programming books are near the windows.',             1),
(2, 'Mathematics',      1, 'Zone B, shelves B-1 to B-6',             'Solution manuals are kept at the front desk.',        1),
(3, 'Business',         2, 'Zone C, shelves C-1 to C-5',             'Annual reports are in the last row.',                 1),
(4, 'Science',          2, 'Zone D, shelves D-1 to D-8',             'Encyclopaedias are for reading in the library only.', 1),
(5, 'History',          3, 'Zone E, shelves E-1 to E-6',             'Old maps are in the glass cabinet.',                  1),
(6, 'Literature',       3, 'Zone F, shelves F-1 to F-10',            'Bangla literature is on shelves F-1 to F-4.',         1),
(7, 'Newspapers',       0, 'Next to the main entrance',              'Today''s papers arrive by 9 AM.',                     0),
(8, 'Reading Room',     0, 'Behind the front desk, on the right',    'Silence please. Book a visit pass first.',            0);

INSERT INTO books (book_id, title, author, section_id, isbn, published_year, copies, shelf) VALUES
(101, 'Introduction to Algorithms',      'Thomas H. Cormen',     1, '9780262046305', 2022, 5, 'A-1'),
(102, 'Clean Code',                      'Robert C. Martin',     1, '9780132350884', 2008, 4, 'A-2'),
(103, 'Database System Concepts',        'Abraham Silberschatz', 1, '9780078022159', 2019, 3, 'A-3'),
(104, 'Calculus: Early Transcendentals', 'James Stewart',        2, '9781285741550', 2015, 6, 'B-1'),
(105, 'Discrete Mathematics',            'Kenneth H. Rosen',     2, '9781259676512', 2018, 4, 'B-2'),
(106, 'Principles of Economics',         'N. Gregory Mankiw',    3, '9781305585126', 2017, 3, 'C-1'),
(107, 'A Brief History of Time',         'Stephen Hawking',      4, '9780553380163', 1998, 1, 'D-1'),
(108, 'The Pragmatic Programmer',        'David Thomas',         1, '9780135957059', 2019, 4, 'A-4'),
(109, 'Sapiens',                         'Yuval Noah Harari',    5, '9780062316097', 2015, 3, 'E-1'),
(110, 'Gitanjali',                       'Rabindranath Tagore',  6, '9789350090091', 2011, 5, 'F-1');

INSERT INTO loans (loan_id, book_id, user_id, issue_date, due_date, return_date, renewals, damaged, fine) VALUES
-- Rahim: one due soon, one overdue, one already renewed (3 of 3 books)
(101, 101, 105, CURDATE() - INTERVAL 12 DAY, CURDATE() + INTERVAL  2 DAY, NULL, 0, 0, 0),
(102, 102, 105, CURDATE() - INTERVAL 26 DAY, CURDATE() - INTERVAL 12 DAY, NULL, 0, 0, 0),
(103, 105, 105, CURDATE() - INTERVAL 15 DAY, CURDATE() + INTERVAL  6 DAY, NULL, 1, 0, 0),
-- Karim: one overdue, and the only copy of A Brief History of Time
(104, 108, 106, CURDATE() - INTERVAL 19 DAY, CURDATE() - INTERVAL  5 DAY, NULL, 0, 0, 0),
(105, 107, 106, CURDATE() - INTERVAL  4 DAY, CURDATE() + INTERVAL 10 DAY, NULL, 0, 0, 0),
-- Nadia
(106, 101, 107, CURDATE() - INTERVAL  6 DAY, CURDATE() + INTERVAL  8 DAY, NULL, 0, 0, 0),
-- Books that came back
(107, 107, 105, CURDATE() - INTERVAL 60 DAY, CURDATE() - INTERVAL 46 DAY, CURDATE() - INTERVAL 47 DAY, 0, 0, 0),
(108, 109, 105, CURDATE() - INTERVAL 82 DAY, CURDATE() - INTERVAL 68 DAY, CURDATE() - INTERVAL 70 DAY, 0, 0, 0),
(109, 104, 108, CURDATE() - INTERVAL 59 DAY, CURDATE() - INTERVAL 45 DAY, CURDATE() - INTERVAL 42 DAY, 0, 0, 15);

INSERT INTO book_requests (request_id, user_id, title, author, request_type, priority, reason, status, reply, requested_on) VALUES
(101, 105, 'Computer Networking',       'James Kurose',         'Purchase', 'Low',    'Extra reading for the networking lab.',             'Rejected', 'We already have an older edition on shelf A-7.', CURDATE() - INTERVAL 32 DAY),
(102, 105, 'Operating System Concepts', 'Abraham Silberschatz', 'Reserve',  'Urgent', 'Midterm preparation for the OS course.',            'Approved', 'Kept for you at the front desk.',                CURDATE() - INTERVAL 17 DAY),
(103, 105, 'Deep Learning',             'Ian Goodfellow',       'Purchase', 'Normal', 'Needed for my machine learning course project.',    'Pending',  '',                                               CURDATE() - INTERVAL 4 DAY),
(104, 107, 'Principles of Marketing',   'Philip Kotler',        'Purchase', 'Urgent', 'The main textbook of my marketing course.',         'Pending',  '',                                               CURDATE() - INTERVAL 2 DAY);

INSERT INTO extra_books (user_id, title, added_on) VALUES
(105, 'The Alchemist', CURDATE() - INTERVAL 5 DAY);

-- Passes are not sold for Fridays (DAYOFWEEK = 6), so a Friday moves to Saturday
INSERT INTO visit_passes (pass_id, user_id, full_name, email, phone, visit_date, slot, purpose, guests) VALUES
(101, 109, 'Farhana Kabir', 'farhana@mail.com', '01712345678', CURDATE() - INTERVAL IF(DAYOFWEEK(CURDATE() - INTERVAL 9 DAY) = 6, 8, 9) DAY, 'Afternoon', 'Tour',     2),
(102, 109, 'Farhana Kabir', 'farhana@mail.com', '01712345678', CURDATE() + INTERVAL IF(DAYOFWEEK(CURDATE() + INTERVAL 3 DAY) = 6, 4, 3) DAY, 'Morning',   'Reading',  1),
(103, 110, 'Imran Hossain', 'imran@mail.com',   '01898765432', CURDATE() + INTERVAL IF(DAYOFWEEK(CURDATE() + INTERVAL 3 DAY) = 6, 4, 3) DAY, 'Morning',   'Research', 4),
(104, 110, 'Imran Hossain', 'imran@mail.com',   '01898765432', CURDATE() + INTERVAL IF(DAYOFWEEK(CURDATE() + INTERVAL 5 DAY) = 6, 6, 5) DAY, 'Afternoon', 'Research', 2);

INSERT INTO library_rules (rule_id, fine_per_day, loan_days, max_books, renew_days, max_renewals) VALUES
(1, 5, 14, 3, 7, 1);

INSERT INTO activity_log (user_id, username, activity_type, message, created_at) VALUES
(101, 'admin',     'User',     'Created librarian account for Mitu Sarker',                            NOW() - INTERVAL 90 DAY),
(102, 'librarian', 'Book',     'Added book: Gitanjali (B-110)',                                        NOW() - INTERVAL 21 DAY),
(101, 'admin',     'Security', 'Blocked account of Tanvir Ahmed (unpaid fine)',                        NOW() - INTERVAL 20 DAY),
(102, 'librarian', 'Loan',     'Issued Introduction to Algorithms to Nadia Rahman',                    NOW() - INTERVAL 6 DAY),
(101, 'admin',     'Settings', 'Changed fine per day to 5 Tk',                                         NOW() - INTERVAL 3 DAY),
(104, 'jamal',     'User',     'New librarian registration waiting for approval: Jamal Uddin',         NOW() - INTERVAL 1 DAY);
