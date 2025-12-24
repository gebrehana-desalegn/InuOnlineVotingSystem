CREATE DATABASE student_union_voting;
USE student_union_voting;

-- STUDENT TABLE
CREATE TABLE students (
    student_id INT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- ADMIN TABLE
CREATE TABLE admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- POSITION TABLE
CREATE TABLE positions (
    position_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) UNIQUE NOT NULL
);

-- CANDIDATE TABLE
CREATE TABLE candidates (
    candidate_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    position_id INT NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(student_id)
        ON DELETE CASCADE,
    FOREIGN KEY (position_id) REFERENCES positions(position_id)
        ON DELETE CASCADE
);

-- VOTE TABLE
CREATE TABLE votes (
    vote_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    position_id INT NOT NULL,
    candidate_id INT NOT NULL,
    UNIQUE (student_id, position_id),
    FOREIGN KEY (student_id) REFERENCES students(student_id),
    FOREIGN KEY (position_id) REFERENCES positions(position_id),
    FOREIGN KEY (candidate_id) REFERENCES candidates(candidate_id)
);
