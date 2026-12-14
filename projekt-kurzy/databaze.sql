CREATE DATABASE IF NOT EXISTS projekt_kurzy CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci;
USE projekt_kurzy;

CREATE TABLE kurzy (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nazev VARCHAR(80) NOT NULL
);

CREATE TABLE prihlasky (
    id INT PRIMARY KEY AUTO_INCREMENT,
    jmeno VARCHAR(60) NOT NULL,
    kurz_id INT NOT NULL,
    FOREIGN KEY (kurz_id) REFERENCES kurzy(id)
);

INSERT INTO kurzy VALUES (1, 'HTML');
INSERT INTO kurzy VALUES (2, 'PHP');
INSERT INTO kurzy VALUES (3, 'SQL');
INSERT INTO prihlasky VALUES (1, 'Jana', 1);
INSERT INTO prihlasky VALUES (2, 'Petr', 2);