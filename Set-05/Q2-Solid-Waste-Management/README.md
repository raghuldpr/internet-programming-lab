# Set 05 · Q2 · Solid Waste Management System

## Objective

Record bin loads, generate collection routes and follow public complaints.

## Features

- **Garbage bins**
- **Assigned collection routes**
- **Public complaints**
- **Garbage collection report**
- **Bin capacity report**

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
3. Open [this experiment](http://localhost/CSA45-Internet-Programming/Set-05/Q2-Solid-Waste-Management/).

## Demo accounts

| Role | Username | Password |
| --- | --- | --- |
| Admin | admin | `LabDemo123` |
| Public | public | `LabDemo123` |
| Driver | driver | `LabDemo123` |

## Sample data and demonstration

As driver, select Morning pickup and enter a load of 94 kg. As admin, verify the total and generate another North route. As public, submit a complaint.

## Storage

Demo accounts and records are created on first run. Each experiment saves its own data in `storage/records.json.php`. The first line is a PHP access guard and the remaining content is JSON. Passwords are hashed. Attachments are stored with their records and served through the application. Refresh or restart the server to confirm that saved changes persist. Payments, messages and external integrations described as simulated are local demonstrations.

## Expected result

Start a driver route, log its load, generate a route and inspect the collection report. Changes appear in the relevant records after refreshing.

## Troubleshooting

- Check that you started PHP from this question folder and opened its HTTP URL.
- If the page cannot save, give the PHP process write access to `storage/`.
- For upload errors, enable Fileinfo and use a supported file of at most 2 MB.
- To reset demo data, stop the server, back up or rename `storage/records.json.php`, and restart.
