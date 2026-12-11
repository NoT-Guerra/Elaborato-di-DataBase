-- Used only by Docker Compose: gives the app user access to the rental database.
GRANT ALL PRIVILEGES ON noleggio_veicoli.* TO 'noleggio'@'%';
FLUSH PRIVILEGES;
