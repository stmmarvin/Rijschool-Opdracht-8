CREATE DATABASE IF NOT EXISTS rijschool_opdracht_8
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE rijschool_opdracht_8;

DROP TABLE IF EXISTS VoertuigInstructeur;
DROP TABLE IF EXISTS Voertuig;
DROP TABLE IF EXISTS TypeVoertuig;
DROP TABLE IF EXISTS Instructeur;

CREATE TABLE TypeVoertuig (
    Id INT NOT NULL AUTO_INCREMENT,
    TypeVoertuig VARCHAR(50) NOT NULL,
    Rijbewijscategorie VARCHAR(5) NOT NULL,
    IsActief BIT NOT NULL DEFAULT 1,
    Opmerking VARCHAR(250) NULL,
    DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (Id)
);

CREATE TABLE Instructeur (
    Id INT NOT NULL AUTO_INCREMENT,
    Voornaam VARCHAR(50) NOT NULL,
    Tussenvoegsel VARCHAR(20) NULL,
    Achternaam VARCHAR(50) NOT NULL,
    Mobiel VARCHAR(20) NOT NULL,
    DatumInDienst DATE NOT NULL,
    AantalSterren VARCHAR(5) NOT NULL,
    IsActief BIT NOT NULL DEFAULT 1,
    Opmerking VARCHAR(250) NULL,
    DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (Id)
);

CREATE TABLE Voertuig (
    Id INT NOT NULL AUTO_INCREMENT,
    Kenteken VARCHAR(12) NOT NULL,
    Type VARCHAR(50) NOT NULL,
    Bouwjaar DATE NOT NULL,
    Brandstof VARCHAR(20) NOT NULL,
    TypeVoertuigId INT NOT NULL,
    IsActief BIT NOT NULL DEFAULT 1,
    Opmerking VARCHAR(250) NULL,
    DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (Id),
    CONSTRAINT FK_Voertuig_TypeVoertuig
        FOREIGN KEY (TypeVoertuigId) REFERENCES TypeVoertuig(Id)
);

CREATE TABLE VoertuigInstructeur (
    Id INT NOT NULL AUTO_INCREMENT,
    VoertuigId INT NOT NULL,
    InstructeurId INT NOT NULL,
    DatumToekenning DATE NOT NULL,
    IsActief BIT NOT NULL DEFAULT 1,
    Opmerking VARCHAR(250) NULL,
    DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (Id),
    CONSTRAINT FK_VoertuigInstructeur_Voertuig
        FOREIGN KEY (VoertuigId) REFERENCES Voertuig(Id),
    CONSTRAINT FK_VoertuigInstructeur_Instructeur
        FOREIGN KEY (InstructeurId) REFERENCES Instructeur(Id)
);

INSERT INTO TypeVoertuig (Id, TypeVoertuig, Rijbewijscategorie, IsActief, Opmerking)
VALUES
(1, 'Personenauto', 'B', 1, NULL),
(2, 'Vrachtwagen', 'C', 1, NULL),
(3, 'Bus', 'D', 1, NULL),
(4, 'Bromfiets', 'AM', 1, NULL);

INSERT INTO Instructeur (Id, Voornaam, Tussenvoegsel, Achternaam, Mobiel, DatumInDienst, AantalSterren, IsActief, Opmerking)
VALUES
(1, 'Li', NULL, 'Zhan', '06-28493827', '2015-04-17', '***', 1, NULL),
(2, 'Leroy', NULL, 'Boerhaven', '06-39398734', '2018-06-25', '*', 1, NULL),
(3, 'Yoeri', 'Van', 'Veen', '06-24383291', '2010-05-12', '***', 1, NULL),
(4, 'Bert', 'Van', 'Sali', '06-48293823', '2023-01-10', '****', 1, NULL),
(5, 'Mohammed', 'El', 'Yassidi', '06-34291234', '2010-06-14', '*****', 1, NULL);

INSERT INTO Voertuig (Id, Kenteken, Type, Bouwjaar, Brandstof, TypeVoertuigId, IsActief, Opmerking)
VALUES
(1, 'AU-67-IO', 'Golf', '2017-06-12', 'Diesel', 1, 1, NULL),
(2, 'TR-24-OP', 'DAF', '2019-05-23', 'Diesel', 2, 1, NULL),
(3, 'TH-78-KL', 'Mercedes', '2023-01-01', 'Benzine', 1, 1, NULL),
(4, '90-KL-TR', 'Fiat 500', '2021-09-12', 'Benzine', 1, 1, NULL),
(5, '34-TK-LP', 'Scania', '2015-03-13', 'Diesel', 2, 1, NULL),
(6, 'YY-OP-78', 'BMW M5', '2022-05-13', 'Diesel', 1, 1, NULL),
(7, 'UU-HH-JK', 'M.A.N', '2017-12-03', 'Diesel', 2, 1, NULL),
(8, 'ST-FZ-28', 'Citroën', '2018-01-20', 'Elektrisch', 1, 1, NULL),
(9, '123-FR-T', 'Piaggio ZIP', '2021-02-01', 'Benzine', 4, 1, NULL),
(10, 'DRS-52-P', 'Vespa', '2022-03-21', 'Benzine', 4, 1, NULL),
(11, 'STP-12-U', 'Kymco', '2022-07-02', 'Benzine', 4, 1, NULL),
(12, '45-SD-23', 'Renault', '2023-01-01', 'Diesel', 3, 1, NULL);

INSERT INTO VoertuigInstructeur (Id, VoertuigId, InstructeurId, DatumToekenning, IsActief, Opmerking)
VALUES
(1, 1, 5, '2017-06-18', 1, NULL),
(2, 3, 1, '2021-09-26', 1, NULL),
(3, 9, 1, '2021-09-27', 1, NULL),
(4, 4, 4, '2022-08-01', 1, NULL),
(5, 5, 1, '2019-08-30', 1, NULL),
(6, 10, 5, '2020-02-02', 1, NULL);
