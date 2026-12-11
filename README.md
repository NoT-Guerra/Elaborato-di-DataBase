# Vehicle Rental Marketplace (Database Project)

[![CI](https://github.com/NoT-Guerra/Elaborato-di-DataBase/actions/workflows/ci.yml/badge.svg)](https://github.com/NoT-Guerra/Elaborato-di-DataBase/actions/workflows/ci.yml)

A database design project for the *Databases* course at the University of Bologna, with a PHP web interface on top of it. The system supports a website that acts as an **intermediary for peer-to-peer car and motorcycle rentals** between vehicle owners and customers.

The focus of the project is the **relational database**: a 19-table MySQL schema and a set of analytical SQL queries, exposed through a small PHP site.

## Features

- **Users**: registration and login (passwords stored with `password_hash`), customer and owner profiles, multiple shipping addresses.
- **Listings**: owners publish vehicles (make, model, registration year, fuel type, category) with included and extra accessories (GPS, child seats, damage insurance, ...) and period-based pricing with discounts.
- **Rentals**: customers rent a vehicle, with pick-up and drop-off locations or delivery to an address. Payment is only recorded, not processed.
- **Reviews**: 1 to 5 star ratings with an optional comment on the vehicle and the owner.
- **Claims and maintenance**: accidents are recorded against a specific rental (date within the rental period, description, damage amount), and owners keep the maintenance log of their own vehicles.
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

![E/R diagram](docs/er-diagram.png)

The diagram is generated from the SQL schema; its Mermaid source is in [`docs/er-diagram.mmd`](docs/er-diagram.mmd).


`utente`, `cliente`, `proprietario`, `indirizzo`, `localita`, `inserzione`, `categoria_veicolo`, `veicolo`, `accessorio`, `accessori_inclusi`, `accessori_extra`, `periodo`, `tariffario`, `luogo`, `noleggio`, `pagamento`, `recensione`, `sinistro`, `manutenzione`.

Table names are lowercase everywhere, so the project also runs on MySQL for Linux, where table names are case-sensitive.

## Screenshots

| Vehicle search (new-driver check) | Claims |
|---|---|
| ![Vehicle list](docs/screenshots/vehicles.png) | ![Claims](docs/screenshots/claims.png) |

![Statistics page](docs/screenshots/statistics.png)

## Tech stack

- **Database**: MySQL / MariaDB
- **Backend**: PHP with PDO (prepared statements)
- **Frontend**: HTML and CSS
- **Local server**: Apache via XAMPP or Docker
- **DevOps**: Docker Compose (Apache + PHP 8.3, MariaDB), GitHub Actions

## Project structure

```
noleggio_veicoli/
  index.php              Home page with the active listings
  includes/db.php        PDO connection settings
  includes/functions.php Session, login check and CSRF helpers
  assets/styles.css      Shared base styles
  pages/                 Login, registration, profile, listings, rentals, reviews,
                         claims, maintenance, search, history, statistics
  query sql per importare il database/
    noleggio_veicoli.sql                  Schema (creates the noleggio_veicoli database)
    noleggio_veicoli_insert_adattato.sql  Sample data
```

## Getting started

### Quick start with Docker

```bash
docker compose up --build
```

Then open <http://localhost:8080/noleggio_veicoli/>. On the first start MariaDB creates the schema and loads the sample data.

### With XAMPP

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy the `noleggio_veicoli` folder into XAMPP's `htdocs` directory.
3. In phpMyAdmin (or the `mysql` CLI), run `noleggio_veicoli.sql` and then `noleggio_veicoli_insert_adattato.sql`.
4. Set your MySQL credentials in `includes/db.php` or with the `DB_HOST`, `DB_USER`, `DB_PASSWORD` and `DB_NAME` environment variables (the default is XAMPP's `root` user with an empty password).
5. Open <http://localhost/noleggio_veicoli/>.

The sample data includes five demo accounts, `mario.rossi@email.it`, `luigi.verdi@email.it`, `anna.bianchi@email.it`, `giorgio.neri@email.it` and `lucia.blu@email.it`, with passwords `pwd1` to `pwd5` in the same order.

### Continuous integration

GitHub Actions checks the syntax of every PHP file, then starts the stack with Docker Compose on MariaDB (case-sensitive table names, like MySQL on Linux), logs in with a demo user and opens every page.

## Security notes

- Passwords are hashed with `password_hash` and every query with user input uses PDO prepared statements.
- All forms carry a CSRF token, and the session ID is regenerated at login.
- Claims can only be filed for rentals the user took part in (as customer or vehicle owner), and only the owner can manage a vehicle's maintenance.

## Author

Nicholas Guerra ([@NoT-Guerra](https://github.com/NoT-Guerra))
