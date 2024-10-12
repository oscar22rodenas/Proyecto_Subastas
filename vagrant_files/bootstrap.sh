#!/bin/sh

# Actualizar la lista de paquetes e instalar MariaDB
apt-get update && apt-get install -y mariadb-server

# Configuración de MariaDB: crear usuario con acceso remoto
CREATE USER 'grup8'@'%' IDENTIFIED BY 'abc.123';
GRANT ALL PRIVILEGES ON *.* TO 'grup8'@'%' WITH GRANT OPTION; 
FLUSH PRIVILEGES; 

# Importar el script deal_cash.sql (Asegúrate de que la ruta sea correcta)
mariadb < /db/init_db.sql

# Reiniciar el servicio de MariaDB
systemctl restart mariadb

echo "MariaDB ha sido configurado exitosamente."
