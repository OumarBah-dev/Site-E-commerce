DROP TABLE IF EXISTS `Vetement`;
Create TABLE Vetement 
(
    idV INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    typeV VARCHAR(50) NOT NULL,
    taille VARCHAR(10)  NOT NULL,
    couleur VARCHAR(30)   NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    dateAjout DATE NOT NULL ,
    imageV VARCHAR(255) NULL
);