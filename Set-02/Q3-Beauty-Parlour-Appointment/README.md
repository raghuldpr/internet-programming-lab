# Set 02 · Q3 · Beauty Parlour Appointment Booking

## Objective

Find beauty services and stylists, reserve appointments and manage the salon calendar.

## Features

- **Salons and stylists**
- **Appointment calendar** — Book a service or edit your appointment. Pay-later reservations expire after 15 minutes; full and half-deposit payments are simulated.
- **Locked hours**
- **Customer feedback**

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
3. Open [this experiment](http://localhost/CSA45-Internet-Programming/Set-02/Q3-Beauty-Parlour-Appointment/).

## Demo accounts

| Role | Username | Password |
| --- | --- | --- |
| Staff | staff | `LabDemo123` |
| Customer | customer | `LabDemo123` |

## Sample data and demonstration

Sign in as staff and lock an hour for Meera. A customer booking for that hour must be rejected. Book a different hour with a half deposit. Staff can open the appointment and record a demo SMS.

## Storage

Demo accounts and records are created on first run. Each experiment saves its own data in `storage/records.json.php`. The first line is a PHP access guard and the remaining content is JSON. Passwords are hashed. Attachments are stored with their records and served through the application. Refresh or restart the server to confirm that saved changes persist. Payments, messages and external integrations described as simulated are local demonstrations.

## Expected result

Lock an hour, reject a conflicting appointment, pay a half deposit and expire an unpaid booking. Changes appear in the relevant records after refreshing.

## Troubleshooting

- Check that you started PHP from this question folder and opened its HTTP URL.
- If the page cannot save, give the PHP process write access to `storage/`.
- For upload errors, enable Fileinfo and use a supported file of at most 2 MB.
- To reset demo data, stop the server, back up or rename `storage/records.json.php`, and restart.
