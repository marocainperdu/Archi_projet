USE mglsi_news;

CREATE TABLE Utilisateur(
    id int primary key auto_increment,
    nom varchar(100) NOT NULL,
    prenom varchar(100) NOT NULL,
    login varchar(50) UNIQUE NOT NULL,
    motDePasse varchar(255) NOT NULL,
    role ENUM('EDITEUR','ADMINISTRATEUR') NOT NULL DEFAULT 'EDITEUR',
    dateCreation datetime DEFAULT NOW()
);

CREATE TABLE Token(
    id int primary key auto_increment,
    valeur varchar(64) UNIQUE NOT NULL,
    description varchar(255),
    dateCreation datetime DEFAULT NOW(),
    actif tinyint(1) DEFAULT 1,
    creePar int,
    FOREIGN KEY (creePar) REFERENCES Utilisateur(id)
);

CREATE USER IF NOT EXISTS 'mglsi_user'@'%' IDENTIFIED BY 'passer';
GRANT ALL PRIVILEGES ON mglsi_news.* TO 'mglsi_user'@'%';
FLUSH PRIVILEGES;
