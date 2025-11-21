#!/bin/bash
# Deploy script for UMEDIC_SALUD_IPS
echo "Importando base de datos..."
# mysql -u user -p dbname < database/umedic_db.sql
echo "Ajustando permisos..."
# chown -R www-data:www-data umedic/ && chmod -R 750 umedic/Logs
echo "Listo. Ajusta el comando mysql con tus credenciales."
