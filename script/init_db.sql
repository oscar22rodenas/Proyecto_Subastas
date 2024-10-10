-- Eliminar la base de datos si existe
DROP DATABASE IF EXISTS deal_cash;

-- Crear la base de datos solo si no existe
CREATE DATABASE IF NOT EXISTS deal_cash;

-- Usar la base de datos recién creada
USE deal_cash;

-- Crear la tabla 'usuari' solo si no existe
CREATE TABLE IF NOT EXISTS usuari (
    id_usuari SMALLINT(4) AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    cognom VARCHAR(50) NOT NULL,
    correu VARCHAR(100) NOT NULL UNIQUE,
    contrasenya VARCHAR(50) NOT NULL,
    data_registre DATETIME NOT NULL
);

-- Crear la tabla 'producte' solo si no existe
CREATE TABLE IF NOT EXISTS producte (
    id_producte SMALLINT(4) AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    descripcio VARCHAR(500),
    foto VARCHAR(200),
    preu DOUBLE NOT NULL,
    estat ENUM('pendent', 'validat', 'rebutjat', 'assignat', 'venut'),
    usuari_id SMALLINT(4),
    rol_usuari ENUM('comprador', 'venedor') NOT NULL,
    FOREIGN KEY (usuari_id) REFERENCES usuari(id_usuari)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);

-- Insertar registros en la tabla 'usuari'
INSERT INTO usuari (nom, cognom, correu, contrasenya, data_registre)
VALUES ('Joan', 'Garcia', 'joan.garcia@copernic.com', 'abc.123', NOW()),
       ('Maria', 'López', 'maria.lopez@copernic.com', 'abc.123', NOW()),
       ('Anna', 'Martínez', 'anna.martinez@copernic.com', 'abc.123', NOW());

-- Insertar registros en la tabla 'producte'
INSERT INTO producte (nom, descripcio, foto, preu, estat, usuari_id, rol_usuari)
VALUES ('Ordinador portàtil', 'Ordinador de 15 polzades, Intel i7', 'producte1.jpg', 850.00, 'pendent', 1, 'venedor'),
       ('Telèfon mòbil', 'Smartphone de 64GB, nou a estrenar', 'producte2.jpg', 350.00, 'pendent', 2, 'venedor'),
       ('Bicicleta de muntanya', 'Bicicleta robusta per a terrenys difícils', 'producte3.jpg', 450.00, 'pendent', 3, 'venedor');

DELETE FROM usuari
WHERE usuari_id = 1;
DELETE FROM usuari
WHERE usuari_id = 2;
DELETE FROM usuari
WHERE usuari_id = 3;

ALTER TABLE usuari
ADD nom_usuari VARCHAR(50) NOT NULL UNIQUE;

ALTER TABLE producte
CHANGE descripcio descripcio_llarga VARCHAR(1000) NOT NULL,
ADD descripcio_curta VARCHAR(255) NOT NULL,
ADD observacio_subhastador VARCHAR(255);