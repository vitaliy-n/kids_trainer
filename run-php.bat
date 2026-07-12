@echo off
php -d extension=openssl -d extension=mbstring -d extension=fileinfo -d extension=zip -d extension=pdo_sqlite -d extension=pdo_pgsql -d extension=curl -d extension=gd -d date.timezone=UTC %*
