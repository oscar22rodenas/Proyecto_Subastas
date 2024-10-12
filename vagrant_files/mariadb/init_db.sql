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

INSERT INTO usuari (nom, cognom, correu, contrasenya, data_registre, nom_usuari)
VALUES ('venedor', '1', 'venedor1@copernic.com', 'venedor1', NOW(), 'venedor1'),
       ('venedor', '2', 'venedor2@copernic.com', 'venedor2', NOW(), 'venedor2'),
       ('subhastador', 'Martínez', 'subhastador@copernic.com', 'subhastador', NOW(), 'subhastador');

UPDATE producte
SET descripcio_curta = 'Ordinador portàtil 15 polzades',
    descripcio_llarga = 'Ordinador portàtil amb processador Intel i7, 16GB de RAM, 512GB SSD, pantalla de 15 polzades.'
WHERE id_producte = 1;

UPDATE producte
SET descripcio_curta = 'Telèfon mòbil nou',
    descripcio_llarga = 'Smartphone de 64GB, nou a estrenar, amb càmera de 12MP, pantalla AMOLED de 6.5 polzades.'
WHERE id_producte = 2;

UPDATE producte
SET descripcio_curta = 'Bicicleta de muntanya robusta',
    descripcio_llarga = 'Bicicleta de muntanya amb quadre d’alumini, suspensió davantera, frens de disc hidràulics.'
WHERE id_producte = 3;

INSERT INTO producte (nom, descripcio_curta, descripcio_llarga, foto, preu, estat, usuari_id, rol_usuari)
VALUES ('Televisor LED', 
        'Televisor 50 polzades 4K',
        'Televisor LED 4K de 50 polzades, amb HDR10, Smart TV i connectivitat WiFi i Bluetooth.',
        'foto4.jpg', 
        600.00, 
        'validat', 
        1, 
        'venedor');

INSERT INTO producte (nom, descripcio_curta, descripcio_llarga, foto, preu, estat, usuari_id, rol_usuari)
VALUES ('Portàtil Gaming', 
        'Portàtil amb gràfica NVIDIA',
        'Portàtil de gaming amb processador Intel i9, targeta gràfica NVIDIA RTX 3060, 32GB de RAM, 1TB SSD.',
        'foto5.jpg', 
        1500.00, 
        'pendent', 
        2, 
        'venedor');

INSERT INTO producte (nom, descripcio_curta, descripcio_llarga, foto, preu, estat, usuari_id, rol_usuari)
VALUES ('Rellotge intel·ligent', 
        'Rellotge amb monitor de ritme cardíac',
        'Rellotge intel·ligent amb monitor de ritme cardíac, GPS integrat i pantalla tàctil AMOLED.',
        'foto6.jpg', 
        250.00, 
        'validat', 
        3, 
        'venedor');
        