# Set 05 · Q3 · Blood Management Information System

## Objective

Find sample donors and blood banks by blood group. Donors manage personal listings and hospitals update stock availability.

## Features

- **Find donors** — Search demo donor records by blood group and city. Sign in as a donor to register or update your own listing.
- **Find blood banks**
- **My donor information**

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
3. Open [this experiment](http://localhost/CSA45-Internet-Programming/Set-05/Q3-Blood-Management/).

## Demo accounts

| Role | Username | Password |
| --- | --- | --- |
| Donor | donor | `LabDemo123` |
| Hospital | hospital | `LabDemo123` |

## Sample data and demonstration

Sign in as donor and filter O+ under Find donors. Edit your availability from My donor information. Sign in as hospital and set the O+ stock to zero to see its availability change.

## Storage

Demo accounts and records are created on first run. Each experiment saves its own data in `storage/records.json.php`. The first line is a PHP access guard and the remaining content is JSON. Passwords are hashed. Attachments are stored with their records and served through the application. Refresh or restart the server to confirm that saved changes persist. Payments, messages and external integrations described as simulated are local demonstrations.

## Expected result

Filter by blood group, edit donor availability and update blood-bank stock. Changes appear in the relevant records after refreshing.

## Troubleshooting

- Check that you started PHP from this question folder and opened its HTTP URL.
- If the page cannot save, give the PHP process write access to `storage/`.
- For upload errors, enable Fileinfo and use a supported file of at most 2 MB.
- To reset demo data, stop the server, back up or rename `storage/records.json.php`, and restart.
