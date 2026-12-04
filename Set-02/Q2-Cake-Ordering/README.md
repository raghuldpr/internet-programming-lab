# Set 02 · Q2 · Online Cake Ordering System

## Objective

Browse cakes by flavor, occasion and price, customize an order and track delivery.

## Features

- **Products** — Browse products by category or price. Sign in to add an available item to your cart.
- **Cart and checkout**
- **Order history**
- **Shipping locations**

## Technology and files

PHP sessions, HTML5, CSS, JavaScript and local JSON. `index.php` handles requests. `includes/app.php` defines this experiment's records and workflows. `includes/` contains the data, form and view functions. `assets/` contains local styles, scripts and any sample media. `storage/` holds writable runtime data. `router.php` restricts the development server to public pages and assets.

## Run locally

Requires PHP 8.1+ with session, JSON and Fileinfo support, a browser and write access to `storage/`.

### PHP development server

Open a terminal in this question folder and run:

```sh
php -S localhost:8000 router.php
```

Open [localhost:8000](http://localhost:8000/). Use another port if 8000 is in use.

### XAMPP

1. Start Apache from the XAMPP control panel.
2. Copy the `CSA45-Internet-Programming` directory into XAMPP's `htdocs`.
3. Open [this experiment](http://localhost/CSA45-Internet-Programming/Set-02/Q2-Cake-Ordering/).

## Demo accounts

| Role | Username | Password |
| --- | --- | --- |
| Admin | admin | `LabDemo123` |
| Student | student | `LabDemo123` |

## Sample data and demonstration

Sign in as student and filter Chocolate under Products. Add a 1 kg cake with a message, edit its cart quantity and place an order. Sign in as admin to update shipping. The customer profile remembers the last address.

## Storage

Demo accounts and records are created on first run. Each experiment saves its own data in `storage/records.json.php`. The first line is a PHP access guard and the remaining content is JSON. Passwords are hashed. Attachments are stored with their records and served through the application. Refresh or restart the server to confirm that saved changes persist. Payments, messages and external integrations described as simulated are local demonstrations.

## Expected result

Choose cake size and message, edit cart quantity, check out with a shipping zone and track the order. Changes appear in the relevant records after refreshing.

## Troubleshooting

- Check that you started PHP from this question folder and opened its HTTP URL.
- If the page cannot save, give the PHP process write access to `storage/`.
- For upload errors, enable Fileinfo and use a supported file of at most 2 MB.
- To reset demo data, stop the server, back up or rename `storage/records.json.php`, and restart.
