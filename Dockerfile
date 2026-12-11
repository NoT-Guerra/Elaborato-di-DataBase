FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql

# Same URL layout as XAMPP: http://localhost:8080/noleggio_veicoli/
COPY noleggio_veicoli/ /var/www/html/noleggio_veicoli/
RUN rm -rf "/var/www/html/noleggio_veicoli/query sql per importare il database" \
 && printf '<?php header("Location: /noleggio_veicoli/");\n' > /var/www/html/index.php
