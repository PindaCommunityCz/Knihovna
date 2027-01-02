CREATE DATABASE library_system;

USE library_system;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('USER', 'ADMIN') DEFAULT 'USER',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    birth_date DATE,
    nationality VARCHAR(100)
);

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    description TEXT,
    publication_year YEAR,

    author_id INT NOT NULL,

    FOREIGN KEY (author_id)
        REFERENCES authors(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

CREATE TABLE loans (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,
	book_id INT NOT NULL,

    loan_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE,

    status ENUM(
        'BORROWED',
        'RETURNED',
        'OVERDUE'
    ) DEFAULT 'BORROWED',

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

	FOREIGN KEY (book_id)
    REFERENCES books(id)
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,
    book_id INT NOT NULL,

    reservation_date DATETIME DEFAULT CURRENT_TIMESTAMP,

    status ENUM(
        'ACTIVE',
        'FULFILLED',
        'CANCELLED',
        'EXPIRED'
    ) DEFAULT 'ACTIVE',

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    FOREIGN KEY (book_id)
        REFERENCES books(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,
    book_id INT NOT NULL,

    rating TINYINT NOT NULL,

    comment TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    FOREIGN KEY (book_id)
        REFERENCES books(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CHECK (rating BETWEEN 1 AND 5)
);

INSERT INTO users
(username, first_name, last_name, email, password_hash, role)
VALUES
('Admin', 'System', 'admin@library.cz', 'admin123', 'ADMIN'),
('Jan', 'Novák', 'jan.novak@email.cz', 'heslo123', 'USER'),
('Petr', 'Svoboda', 'petr.svoboda@email.cz', 'heslo123', 'USER');

INSERT INTO authors
(first_name, last_name, birth_date, nationality)
VALUES
('George', 'Orwell', '1903-06-25', 'Britská'),
('J. R. R.', 'Tolkien', '1892-01-03', 'Britská'),
('J. K.', 'Rowling', '1965-07-31', 'Britská');

INSERT INTO users
(first_name, last_name, email, password_hash, role)
VALUES
('Admin', 'System', 'admin@library.cz', '...', 'ADMIN');

INSERT INTO books
(title, isbn, description, publication_year, author_id)
VALUES
(
    '1984',
    '9780451524935',
    'Dystopický román o totalitním režimu.',
    1949,
    1
),
(
    'Hobit',
    '9780261103344',
    'Legendární pohádka, která zachycuje dobrodružství Bilba Pytlíka.',
    1937,
    2
),
(
    'Pán prstenů',
    '9780261102385',
    'Epická fantasy trilogie.',
    1954,
    2
),
(
    'Harry Potter a Kámen mudrců',
    '9780747532699',
    'První díl slavné série od J. K. Rowlingové.',
    1997,
    3
);

USE library_system;

SELECT
    id,
    first_name,
    last_name,
    email,
    role,
    created_at
FROM users;
USE library_system;

create index idx_books_title
on books(title);

create index idx_authors_last_name
on authors(last_name);

create index idx_books_publication_year
on books(publication_year);

ALTER TABLE users
DROP COLUMN username;

USE library_system;

ALTER TABLE loans 
ADD COLUMN active_book_id INT
GENERATED ALWAYS AS (
	CASE
    WHEN return_date IS NULL
		AND status IN ('BORROWED', 'OVERDUE')
	THEN book_id
    ELSE NULL 
	END 
) STORED;

CREATE UNIQUE INDEX idx_loans_active_book
ON loans(active_book_id);


