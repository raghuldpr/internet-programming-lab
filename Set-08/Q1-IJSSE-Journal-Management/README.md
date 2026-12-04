# Set 08 · Q1 · IJSSE Journal Management

## Objective

Browse sample issues and author resources. Authors submit manuscripts, editors assign reviewers and reviewers record recommendations.

## Features

- **Current issue**
- **Archive**
- **About to print**
- **Most viewed and most cited**
- **For authors** — Submit an original article with an abstract, methods, references and a disclosure of conflicts. Demo publication charge: ₹1,000 after acceptance.
- **Editorial board and ethics** — Editorial committee: Dr. Devika Rao (editor-in-chief), Dr. K. Sen (methods editor). Editors allocate reviewers, check conflicts and make publication decisions. Reviewers keep manuscripts confidential. Authors disclose funding, conflicts and reused material.
- **For reviewers** — Reviewers should check the research question, methods, evidence and references. Sign in to read the manuscripts assigned to your account.
- **Submissions and peer review**
- **Manage issues**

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
3. Open [this experiment](http://localhost/CSA45-Internet-Programming/Set-08/Q1-IJSSE-Journal-Management/).

## Demo accounts

| Role | Username | Password |
| --- | --- | --- |
| Editor | editor | `LabDemo123` |
| Author | author | `LabDemo123` |
| Reviewer | reviewer | `LabDemo123` |

## Sample data and demonstration

As author, add a sample manuscript. As editor, assign reviewer. As reviewer, record a recommendation. Accept and publish the manuscript to About to print as editor.

## Storage

Demo accounts and records are created on first run. Each experiment saves its own data in `storage/records.json.php`. The first line is a PHP access guard and the remaining content is JSON. Passwords are hashed. Attachments are stored with their records and served through the application. Refresh or restart the server to confirm that saved changes persist. Payments, messages and external integrations described as simulated are local demonstrations.

## Expected result

Submit a paper, assign a reviewer, record a recommendation and add an accepted paper to an issue. Changes appear in the relevant records after refreshing.

## Troubleshooting

- Check that you started PHP from this question folder and opened its HTTP URL.
- If the page cannot save, give the PHP process write access to `storage/`.
- For upload errors, enable Fileinfo and use a supported file of at most 2 MB.
- To reset demo data, stop the server, back up or rename `storage/records.json.php`, and restart.
