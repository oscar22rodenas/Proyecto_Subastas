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
    data_registre DATETIME NOT NULL,
    nom_usuari VARCHAR(50) NOT NULL UNIQUE,
    rol ENUM('comprador', 'venedor', 'subhastador') NOT NULL -- Agregar columna para roles
    );

-- Crear la tabla 'producte' solo si no existe
CREATE TABLE IF NOT EXISTS producte (
                                        id_producte SMALLINT(4) AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    descripcio_curta VARCHAR(255) NOT NULL,
    descripcio_llarga VARCHAR(1000) NOT NULL,
    foto VARCHAR(200) NOT NULL,
    preu DOUBLE NOT NULL,
    estat ENUM('pendent', 'validat', 'rebutjat', 'assignat', 'venut') DEFAULT 'pendent',
    observacio_subhastador VARCHAR(255),
    usuari_id SMALLINT(4),
    rol_usuari ENUM('comprador', 'venedor') NOT NULL,
    FOREIGN KEY (usuari_id) REFERENCES usuari(id_usuari)
    ON DELETE SET NULL
    ON UPDATE CASCADE
    );

-- Crear la tabla 'mensajes' para almacenar mensajes de subhastadores a vendedores
CREATE TABLE IF NOT EXISTS mensajes (
                                        id INT AUTO_INCREMENT PRIMARY KEY,
                                        producto_id SMALLINT(4),
    vendedor_id SMALLINT(4),
    subastador_id SMALLINT(4),
    mensaje TEXT,
    estado VARCHAR(50),
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES producte(id_producte),
    FOREIGN KEY (vendedor_id) REFERENCES usuari(id_usuari),
    FOREIGN KEY (subastador_id) REFERENCES usuari(id_usuari)
    );

-- Insertar usuarios en la tabla usuari
INSERT INTO usuari (nom, cognom, correu, contrasenya, data_registre, nom_usuari, rol) VALUES
                                                                                          ('venedor1', '1', 'venedor1@copernic.cat', 'venedor1', NOW(), 'venedor1', 'venedor'),
                                                                                          ('venedor2', '2', 'venedor2@copernic.cat', 'venedor2', NOW(), 'venedor2', 'venedor'),
                                                                                          ('subhastador', '3', 'subhastador@copernic.cat', 'subhastador', NOW(), 'subhastador', 'subhastador');

-- Insertar productos en la tabla producte
INSERT INTO producte (nom, descripcio_curta, descripcio_llarga, foto, preu, estat, observacio_subhastador, usuari_id, rol_usuari) VALUES
                                                                                                                                      ('Teléfono Inteligente', 'Teléfono con cámara de 48 MP', 'Un smartphone de última generación con 128GB de almacenamiento y cámara de 48MP.', '../../vagrant_files/images/telefono_inteligente.png', 299.99, 'pendent', 'Opcional', 1, 'venedor'),
                                                                                                                                      ('Portátil Gaming', 'Portátil con tarjeta gráfica dedicada', 'Portátil de alto rendimiento con procesador i7, 16GB de RAM y tarjeta gráfica GTX 1650.', '../../vagrant_files/images/portatil_gaming.png', 899.99, 'pendent', 'Opcional', 2, 'venedor'),
                                                                                                                                      ('Auriculares Bluetooth', 'Auriculares inalámbricos con cancelación de ruido', 'Auriculares inalámbricos con batería de 20 horas y cancelación activa de ruido.', '../../vagrant_files/images/auriculares_bluetooth.png', 79.99, 'pendent', 'Opcional', 1, 'venedor'),
                                                                                                                                      ('Cámara Reflex', 'Cámara de 24MP con lentes intercambiables', 'Cámara réflex digital con 24 megapíxeles y capacidad de grabación 4K.', '../../vagrant_files/images/camara_reflex.png', 499.99, 'pendent', 'Opcional', 3, 'venedor'),
                                                                                                                                      ('Smartwatch', 'Reloj inteligente con monitor de ritmo cardíaco', 'Reloj inteligente con GPS, monitor de ritmo cardíaco y seguimiento de actividades.', '../../vagrant_files/images/smartwatch.png', 149.99, 'pendent', 'Opcional', 2, 'venedor');

-- Taula de Likes
CREATE TABLE IF NOT EXISTS likes_producte (
    id_like INT AUTO_INCREMENT PRIMARY KEY,
    id_producte SMALLINT(4) NOT NULL,
    usuari_id SMALLINT(4) NOT NULL,
    FOREIGN KEY (id_producte) REFERENCES producte(id_producte) ON DELETE CASCADE,
    FOREIGN KEY (usuari_id) REFERENCES usuari(id_usuari) ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS subhastes (
    id SMALLINT(4) AUTO_INCREMENT PRIMARY KEY,
    data_hora DATETIME NOT NULL,
    descripcio VARCHAR(255) NOT NULL,
    username_subhastador VARCHAR(50) NOT NULL,
    FOREIGN KEY (username_subhastador) REFERENCES usuari(username)
    );
