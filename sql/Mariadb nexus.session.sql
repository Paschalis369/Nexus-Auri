show tables;

describe utilisateur;

SELECT*from utilisateur;

SHOW TABLE STATUS LIKE 'utilisateur';

ALTER TABLE utilisateur
ADD CONSTRAINT unique_email UNIQUE (email);

ALTER TABLE utilisateur AUTO_INCREMENT = 1;

CREATE TABLE messages (
    id_m INT AUTO_INCREMENT PRIMARY KEY,
    id_u INT NOT NULL,
    msg TEXT NOT NULL,
    date DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_u) REFERENCES utilisateur(id_u)
);

describe messages;

select*from messages;

ALTER TABLE messages AUTO_INCREMENT = 1;