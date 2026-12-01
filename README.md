# Car Rental Management System

An academic application for browsing vehicles, requesting reservations and handling rental contracts. Public, client and employee pages are backed by a MySQL schema for vehicles, users, reservations, contracts and related records.

**Status:** Implemented coursework snapshot. A clean local run and public demo are pending.

## Stack and architecture

PHP 8, PDO MySQL, MySQL 8, HTML/CSS, JavaScript and Bootstrap. Browser requests enter through `public/`. PHP entry points call helpers and authentication code in `app/core/` and vehicle, reservation and contract services in `app/services/`. Templates live in `views/`. The schema and optional sample data live in `database/`.

## Local setup after the configuration fix

Use PHP 8 with the PDO MySQL extension and MySQL 8. From the repository root, import the schema into a disposable local MySQL instance. The schema creates and selects `car_rental`. The second import is optional sample data.


```bash
mysql -u <local-db-user> -p < database/schema.sql
mysql -u <local-db-user> -p < database/seed_data.sql
```

Set the local DB host, port, database and credentials in `app/config/config.php`. The checked-in configuration needs a correction before these steps can be treated as a clean quick start. `ROOT_PATH` should resolve to the repository root, two levels above the config directory. Set `BASE_URL` to `http://127.0.0.1:8000`, then launch locally:


```bash
php -S 127.0.0.1:8000 -t public
```

Open [127.0.0.1:8000](http://127.0.0.1:8000). Keep the application local until the diagnostic endpoint, demo accounts and configuration are reviewed. Setup was checked statically. PHP/MySQL execution and a screenshot are pending.

## Contribution and provenance

Yahya Abid lists this as an academic project. The available repository history is a source import attributed to a local Git account, so the history does not establish individual feature authorship.
