 
 CREATE DATABASE IF NOT EXISTS blog_n1  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
 

 USE blog_n1 ;

 DATABASE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY ,
    nom VARCHAR(50) NOT NULL ,
    prenom VARCHAR(50) NOT NULL , 
    email VARCHAR(100) NOT NULL UNIQUE ,
    mot_de_passe  VARCHAR(255) NOT NULL 

 );

DATABASE TABLE IF NOT EXISTS auteurs (
    id INT AUTO_INCREMENT PRIMARY KEY ,
    nom VARCHAR(50) NOT NULL ,
    prenom VARCHAR(50) NOT NULL ,
    image_profil VARCHAR(255) DEFAULT NOT NULL 
);
DATABASE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY ,
    libelle VARCHAR(50) NOT NULL ,
    coleure VARCHAR(20) NOT NULL DEFAULT 'bleu'
);

CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY ,
    titre VARCHAR(255) NOT NULL , 
    contenue TEXT  NOT NULL , 
    image  VARCHAR(255) NOT NULL , 
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ,
    categorie_id INT NOT NULL ,
    auteur_id INT NOT NULL ,

    CONSTRAINT fk_article_categorie
    FOREIGN KEY (categorie_id)
    REFERENCES categories(id)
    ON DELETE CASCADE 

CONSTRAINT fk_article_auteur 
FOREIGN KEY (categories_id)
REFERENCES categories(id)
ON DELETE CASCADE
); 

INSERT INTO utilisateurs (nom ,prenom , email, mot_de_passe) VALUE 
('Admin ','Super','admin@blog.local','$2y$10$e3MG7k/3i2t6YK2qj0Q4rOQcwwcBQVzOkWnE9CA/4O..p4P8656/W');

INSERT INTO  categories (libelle , coleure) VALUE
('Developpement','bleu'),
('UI /UX','rose'),
('Management','vert');

INSERT INTO  auteurs (nom , prenom , image_profil) VALUE
('Ali','Madani','author.jpg');

INSERT INTO articles (titre ,contenu ,image ,date_creation ,categorie_id , auteur_id) VALUES
('le métier de développeur et ses principales missions ','le développeur crée des applications...','article-example.png','2026-02-14 10:00:00',1,1),
('Design UI/UX :les bases pour commencer','l expériences utilisateur est primoradiale...','article-example.png','2026-02-15 14:30:0',2,1);

SELECT * FROM utilisateurs;
SELECT * FROM categories;
SELECT * FROM auteurs;
SELECT * FROM articles;