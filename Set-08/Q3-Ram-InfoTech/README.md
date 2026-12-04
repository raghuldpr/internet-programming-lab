# Set 08 · Q3 · Ram InfoTech

## Objective

Shop for laptops, schedule a repair, track service status or create a demo laptop rental agreement.

## Features

- **Products** — Browse products by category or price. Sign in to add an available item to your cart.
- **Cart and checkout**
- **Order history**
- **Service requests and history**
- **Laptop rental agreements**
- **Troubleshooting guide** — Check the power cable and charger before opening a request. Save your work before restarting. For Wi-Fi problems, confirm airplane mode is off and reconnect to the network.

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
3. Open [this experiment](http://localhost/CSA45-Internet-Programming/Set-08/Q3-Ram-InfoTech/).

## Demo accounts

| Role | Username | Password |
| --- | --- | --- |
| Admin | admin | `LabDemo123` |
| Customer | customer | `LabDemo123` |

## Sample data and demonstration

As customer, add CampusBook 14 to the cart and pay using a demo method. Book a service visit and request a two-day rental. Check the ₹700 rental agreement.

## Storage

Demo accounts and records are created on first run. Each experiment saves its own data in `storage/records.json.php`. The first line is a PHP access guard and the remaining content is JSON. Passwords are hashed. Attachments are stored with their records and served through the application. Refresh or restart the server to confirm that saved changes persist. Payments, messages and external integrations described as simulated are local demonstrations.

## Expected result

Buy a laptop, submit a repair request and calculate a rental agreement total. Changes appear in the relevant records after refreshing.

## Troubleshooting

- Check that you started PHP from this question folder and opened its HTTP URL.
- If the page cannot save, give the PHP process write access to `storage/`.
- For upload errors, enable Fileinfo and use a supported file of at most 2 MB.
- To reset demo data, stop the server, back up or rename `storage/records.json.php`, and restart.
