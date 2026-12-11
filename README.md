# Vehicle Rental Marketplace (Database Project)

A database design project for the *Databases* course at the University of Bologna, with a PHP web interface on top of it. The system supports a website that acts as an **intermediary for peer-to-peer car and motorcycle rentals** between vehicle owners and customers.

The focus of the project is the **relational database**: a 19-table MySQL schema and a set of analytical SQL queries, exposed through a small PHP site.

## Features

- **Users**: registration and login (passwords stored with `password_hash`), customer and owner profiles, multiple shipping addresses.
- **Listings**: owners publish vehicles (make, model, registration year, fuel type, category) with included and extra accessories (GPS, child seats, damage insurance, ...) and period-based pricing with discounts.
- **Rentals**: customers rent a vehicle, with pick-up and drop-off locations or delivery to an address. Payment is only recorded, not processed.
- **Reviews**: 1 to 5 star ratings with an optional comment on the vehicle and the owner.
- **Claims and maintenance**: records of accidents (date, description, damage amount) and of vehicle maintenance.
- **Advanced search** by make, model, price range, fuel type and suitability for newly licensed drivers.
- **Rental history** for each user.

### Analytical queries (`pages/stats.php`)

- Top 5 owners with at least 10 reviews and an average above 4 stars
- Owners with at least 10 reviews and an average below the overall average
- Vehicles suitable for newly licensed drivers (power and power-to-weight limits)
- Most rented vehicle (make and model)
- Number of rentals per month
- Top 10 best-reviewed vehicles
- Top 10 cities with the most available vehicles
- Most requested vehicles per category
- Least rented vehicles, and vehicles listed but never rented
- Vehicles with the highest availability
- Vehicles with the highest revenue
- Average rental duration per vehicle

## Database schema

`UTENTE`, `CLIENTE`, `PROPRIETARIO`, `INDIRIZZO`, `LOCALITA`, `INSERZIONE`, `CATEGORIA_VEICOLO`, `VEICOLO`, `ACCESSORIO`, `ACCESSORI_INCLUSI`, `ACCESSORI_EXTRA`, `PERIODO`, `TARIFFARIO`, `LUOGO`, `NOLEGGIO`, `PAGAMENTO`, `RECENSIONE`, `SINISTRO`, `MANUTENZIONE`.

## Tech stack

- **Database**: MySQL / MariaDB
- **Backend**: PHP with PDO (prepared statements)
- **Frontend**: HTML and CSS
- **Local server**: Apache via XAMPP

## Project structure

```
noleggio_veicoli/
  index.php              Home page with the active listings
  includes/db.php        PDO connection settings
  includes/functions.php Shared helpers
  pages/                 Login, registration, profile, listings, rentals, reviews,
                         claims, maintenance, search, history, statistics
  query sql per importare il database/
    noleggio_veicoli.sql                  Schema (creates the noleggio_veicoli database)
    noleggio_veicoli_insert_adattato.sql  Sample data
```

## Getting started

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy the `noleggio_veicoli` folder into XAMPP's `htdocs` directory.
3. In phpMyAdmin (or the `mysql` CLI), run `noleggio_veicoli.sql` and then `noleggio_veicoli_insert_adattato.sql`.
4. Set your MySQL credentials in `includes/db.php` (XAMPP's default is user `root` with an empty password).
5. Open <http://localhost/noleggio_veicoli/>.

## Author

Nicholas Guerra ([@NoT-Guerra](https://github.com/NoT-Guerra))
