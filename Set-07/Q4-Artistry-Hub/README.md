# Set 07 · Q4 · Artistry Hub

## Objective

Explore Emily Harris’s sample portfolio, publications and exhibitions. Browse prints or send a booking enquiry.

## Features

- **About Emily Harris**
- **Artwork portfolio**
- **Blog and exhibitions**
- **Bibliography**
- **Media and interviews**
- **Products** — Browse products by category or price. Sign in to add an available item to your cart.
- **Cart and checkout**
- **Order history**
- **Contact Emily**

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
3. Open [this experiment](http://localhost/CSA45-Internet-Programming/Set-07/Q4-Artistry-Hub/).

## Demo accounts

| Role | Username | Password |
| --- | --- | --- |
| Admin | admin | `LabDemo123` |
| Visitor | visitor | `LabDemo123` |

## Sample data and demonstration

From Home open Ridge Lines, then browse About Emily Harris, Bibliography and Media. Submit a booking enquiry. Sign in as visitor to buy a sample print.

## Storage

Demo accounts and records are created on first run. Each experiment saves its own data in `storage/records.json.php`. The first line is a PHP access guard and the remaining content is JSON. Passwords are hashed. Attachments are stored with their records and served through the application. Refresh or restart the server to confirm that saved changes persist. Payments, messages and external integrations described as simulated are local demonstrations.

## Expected result

Open an artwork, post a booking enquiry and buy a sample print. Changes appear in the relevant records after refreshing.

## Troubleshooting

- Check that you started PHP from this question folder and opened its HTTP URL.
- If the page cannot save, give the PHP process write access to `storage/`.
- For upload errors, enable Fileinfo and use a supported file of at most 2 MB.
- To reset demo data, stop the server, back up or rename `storage/records.json.php`, and restart.
