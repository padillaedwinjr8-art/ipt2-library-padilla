CREATE DATABASE IF NOT EXISTS ipt2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ipt2;
DROP TABLE IF EXISTS books;
CREATE TABLE books (
        id INT AUTO_INCREMENT PRIMARY KEY,
        isbn VARCHAR(30) NOT NULL,
        title VARCHAR(255) NOT NULL,
        author VARCHAR(255) NOT NULL,
        year INT NOT NULL,
        copies INT NOT NULL DEFAULT 0,
        available TINYINT(1) NOT NULL DEFAULT 0,
        subtitle VARCHAR(255) NULL,
        genres VARCHAR(255) NOT NULL,
        floor INT NOT NULL,
        section VARCHAR(100) NOT NULL
    );
INSERT INTO books (isbn, title, author, year, copies, available, subtitle, genres, floor, section) VALUES
('978-971-0000-01', 'Noli Me Tangere', 'Jose Rizal', 1887, 5, 1, 'A novel about Philippine society', 'Classic,Historical', 2, 'Filipiniana'),
('978-971-0000-02', 'El Filibusterismo', 'Jose Rizal', 1891, 3, 0, 'The sequel to Noli Me Tangere', 'Classic,Historical', 2, 'Filipiniana'),
('978-971-0000-03', 'Florante at Laura', 'Francisco Balagtas', 1838, 4, 1, NULL, 'Poetry,Classic', 1, 'Filipino Literature'),
('978-971-0000-04', 'Ibong Adarna', 'Anonymous', 1800, 2, 0, 'A traditional Filipino korido', 'Poetry,Folklore', 1, 'Filipino Literature'),
('978-971-0000-05', 'The Little Prince', 'Antoine de Saint-Exupery', 1943, 6, 1, 'A story about friendship and life', 'Fiction,Classic', 3, 'World Literature'),
('978-971-0000-06', 'The Adventures of Tom Sawyer', 'Mark Twain', 1876, 3, 1, NULL, 'Fiction,Adventure', 3, 'World Literature'),
('978-971-0000-07', 'Selected Poems', 'Emily Dickinson', 1890, 2, 0, 'A collection of poems', 'Poetry', 1, 'Poetry'),
('978-971-0000-08', 'The Jungle Book', 'Rudyard Kipling', 1894, 4, 1, 'Stories set in the Indian jungle', 'Fiction,Adventure', 3, 'World Literature');
