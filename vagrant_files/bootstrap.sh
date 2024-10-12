#!/bin/sh

# Actualizar la lista de paquetes e instalar MariaDB
apt-get update && apt-get install -y mariadb-server

# Configuración de MariaDB: crear usuario con acceso remoto
mariadb << EOF
GRANT ALL PRIVILEGES ON *.* TO 'grup8'@'%';
FLUSH PRIVILEGES;
EOF

# Importar el script deal_cash.sql (Asegúrate de que la ruta sea correcta)
mariadb < /db/init_db.sql

# Reiniciar el servicio de MariaDB
systemctl restart mariadb

echo "MariaDB ha sido configurado exitosamente."
