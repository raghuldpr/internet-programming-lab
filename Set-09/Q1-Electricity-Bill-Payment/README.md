# Set 09 · Q1 · Electricity Bill Payment

## Objective

Inspect two-month electricity bills, calculate the specified domestic or commercial tariff and pay with a simulated method.

## Features

- **Bills and outstanding totals** — Tariff per question paper: domestic first 100 units at ₹1 each and next 100 at ₹2.50 each. Commercial first 100 at ₹2 each. Higher usage has no supplied rate. The daily fine is ₹10 per calendar day after the last payment date.
- **Payment history and receipts**
- **Reminder and recurring settings** — These settings are stored locally for demonstration.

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
3. Open [this experiment](http://localhost/CSA45-Internet-Programming/Set-09/Q1-Electricity-Bill-Payment/).

## Demo accounts

| Role | Username | Password |
| --- | --- | --- |
| Admin | admin | `LabDemo123` |
| Customer | customer | `LabDemo123` |

## Sample data and demonstration

Sign in as customer. The seeded 150-unit domestic bill has ₹225 in usage charges and ₹20 in late fees on first launch. Pay it, download the receipt and confirm the balance is zero. As admin, try assigning 101 units to a commercial bill and verify rejection.

## Storage

Demo accounts and records are created on first run. Each experiment saves its own data in `storage/records.json.php`. The first line is a PHP access guard and the remaining content is JSON. Passwords are hashed. Attachments are stored with their records and served through the application. Refresh or restart the server to confirm that saved changes persist. Payments, messages and external integrations described as simulated are local demonstrations.

## Expected result

Pay and receipt a domestic bill, test the daily fine and check commercial tariff limits. Changes appear in the relevant records after refreshing.

## Troubleshooting

- Check that you started PHP from this question folder and opened its HTTP URL.
- If the page cannot save, give the PHP process write access to `storage/`.
- For upload errors, enable Fileinfo and use a supported file of at most 2 MB.
- To reset demo data, stop the server, back up or rename `storage/records.json.php`, and restart.
