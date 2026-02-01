DROP TABLE IF EXISTS `Chaussure`;
Create TABLE Chaussure
(
    idC INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    typeC VARCHAR(50) NOT NULL,
    pointure INT NOT NULL,
    couleur VARCHAR(30)   NOT NULL,
    marque VARCHAR(50) NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    dateAjout DATE NOT NULL ,
    imageC VARCHAR(255) NULL
);