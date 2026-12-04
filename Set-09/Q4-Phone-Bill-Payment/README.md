# Set 09 · Q4 · Phone Bill Payment

## Objective

Review a monthly phone bill, pay the full balance or a custom amount, and save demo reminder settings.

## Features

- **Bills and outstanding totals** — The administrator records a monthly billing period and the plan charge. The daily fine is ₹10 per calendar day after the last payment date.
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
3. Open [this experiment](http://localhost/CSA45-Internet-Programming/Set-09/Q4-Phone-Bill-Payment/).

## Demo accounts

| Role | Username | Password |
| --- | --- | --- |
| Admin | admin | `LabDemo123` |
| Customer | customer | `LabDemo123` |

## Sample data and demonstration

As customer pay ₹100 on the seeded phone bill and confirm the remaining balance decreases by ₹100. Pay the rest, download both receipts and enable reminder and recurring settings.

## Storage

Demo accounts and records are created on first run. Each experiment saves its own data in `storage/records.json.php`. The first line is a PHP access guard and the remaining content is JSON. Passwords are hashed. Attachments are stored with their records and served through the application. Refresh or restart the server to confirm that saved changes persist. Payments, messages and external integrations described as simulated are local demonstrations.

## Expected result

Make partial and final payments and save recurring and reminder settings. Changes appear in the relevant records after refreshing.

## Troubleshooting

- Check that you started PHP from this question folder and opened its HTTP URL.
- If the page cannot save, give the PHP process write access to `storage/`.
- For upload errors, enable Fileinfo and use a supported file of at most 2 MB.
- To reset demo data, stop the server, back up or rename `storage/records.json.php`, and restart.
