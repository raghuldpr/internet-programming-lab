# CSA45 · Internet Programming Practical Lab

This repository contains **10 sets and 40 independent experiments** based on the CSA45 university practical question paper. Each question folder contains the complete application and a README with exact run instructions, sample credentials and a demonstration.

## Lab sets and questions

Select a set heading to open its README, or select a question to open that experiment’s instructions.

### [Set 01](Set-01/README.md)

- [Q1 · Local Library Management System](Set-01/Q1-Library-Management/README.md)
- [Q2 · Hotel Room Booking System](Set-01/Q2-Hotel-Room-Booking/README.md)
- [Q3 · Bus Ticket Booking System](Set-01/Q3-Bus-Ticket-Booking/README.md)
- [Q4 · Train Reservation System](Set-01/Q4-Train-Reservation/README.md)

### [Set 02](Set-02/README.md)

- [Q1 · Online Flight Reservation System](Set-02/Q1-Flight-Reservation/README.md)
- [Q2 · Online Cake Ordering System](Set-02/Q2-Cake-Ordering/README.md)
- [Q3 · Beauty Parlour Appointment Booking](Set-02/Q3-Beauty-Parlour-Appointment/README.md)
- [Q4 · Medicare Hospital Appointment Booking](Set-02/Q4-Hospital-Appointment/README.md)

### [Set 03](Set-03/README.md)

- [Q1 · Tech Savvy Electronics Shop](Set-03/Q1-Tech-Savvy-Electronics-Shop/README.md)
- [Q2 · Style Hub Fashion Shop](Set-03/Q2-Style-Hub-Fashion-Shop/README.md)
- [Q3 · Home Finder](Set-03/Q3-Home-Finder/README.md)
- [Q4 · Insure Easy](Set-03/Q4-Insure-Easy/README.md)

### [Set 04](Set-04/README.md)

- [Q1 · Blossom Gifts](Set-04/Q1-Blossom-Gifts/README.md)
- [Q2 · Renew Market](Set-04/Q2-Renew-Market/README.md)
- [Q3 · Easy Toll](Set-04/Q3-Easy-Toll/README.md)
- [Q4 · Complain Ease](Set-04/Q4-Complain-Ease/README.md)

### [Set 05](Set-05/README.md)

- [Q1 · Online Job Vacancy Portal](Set-05/Q1-Job-Vacancy-Portal/README.md)
- [Q2 · Solid Waste Management System](Set-05/Q2-Solid-Waste-Management/README.md)
- [Q3 · Blood Management Information System](Set-05/Q3-Blood-Management/README.md)
- [Q4 · Wanderlust Travels](Set-05/Q4-Wanderlust-Travels/README.md)

### [Set 06](Set-06/README.md)

- [Q1 · Vote Online](Set-06/Q1-Vote-Online/README.md)
- [Q2 · Agri Mart](Set-06/Q2-Agri-Mart/README.md)
- [Q3 · Veterinary Consultation](Set-06/Q3-Veterinary-Consultation/README.md)
- [Q4 · Rent Ride](Set-06/Q4-Rent-Ride/README.md)

### [Set 07](Set-07/README.md)

- [Q1 · On Road Vehicle Breakdown Assistance](Set-07/Q1-Vehicle-Breakdown-Assistance/README.md)
- [Q2 · Traffic Squad](Set-07/Q2-Traffic-Squad/README.md)
- [Q3 · Bus Pass Management System](Set-07/Q3-Bus-Pass-Management/README.md)
- [Q4 · Artistry Hub](Set-07/Q4-Artistry-Hub/README.md)

### [Set 08](Set-08/README.md)

- [Q1 · IJSSE Journal Management](Set-08/Q1-IJSSE-Journal-Management/README.md)
- [Q2 · Ko-Matha Dairy Farm](Set-08/Q2-Ko-Matha-Dairy-Farm/README.md)
- [Q3 · Ram InfoTech](Set-08/Q3-Ram-InfoTech/README.md)
- [Q4 · Kodaikanal Eats](Set-08/Q4-Kodaikanal-Eats/README.md)

### [Set 09](Set-09/README.md)

- [Q1 · Electricity Bill Payment](Set-09/Q1-Electricity-Bill-Payment/README.md)
- [Q2 · Online Placement Examination](Set-09/Q2-Placement-Examination/README.md)
- [Q3 · Painting Rating and Review](Set-09/Q3-Painting-Rating-Review/README.md)
- [Q4 · Phone Bill Payment](Set-09/Q4-Phone-Bill-Payment/README.md)

### [Set 10](Set-10/README.md)

- [Q1 · Travel Blog](Set-10/Q1-Travel-Blog/README.md)
- [Q2 · Traffic FIR and Penalty Management](Set-10/Q2-Traffic-FIR-Management/README.md)
- [Q3 · On Road Vehicle Breakdown Assistance](Set-10/Q3-Vehicle-Breakdown-Assistance/README.md)
- [Q4 · Blood Management Information System](Set-10/Q4-Blood-Management/README.md)

## Software

- A current browser for all experiments.
- PHP 8.1+ with Session, JSON and Fileinfo for the 39 PHP experiments. On Debian or Ubuntu, install the distribution's `php-cli` package with `sudo apt install php-cli`. For XAMPP, use a release that includes PHP 8.1 or later.
- Optional Python 3 to serve the standalone Travel Blog on localhost.

The applications use HTML5, CSS, JavaScript and PHP without frameworks, MySQL, API keys or external accounts.

## Run a PHP experiment

Open a terminal in the question folder, such as `Set-01/Q1-Library-Management`, and run:

```sh
php -S localhost:8000 router.php
```

Visit [localhost:8000](http://localhost:8000/). Use a different port for a second running experiment. The local router serves the application and public assets.

With XAMPP, start Apache and place `CSA45-Internet-Programming` inside `htdocs`. The library then opens at [its XAMPP URL](http://localhost/CSA45-Internet-Programming/Set-01/Q1-Library-Management/). Each experiment's README lists its own URL and demo accounts.

## Run the standalone experiment

Open [Travel Blog's index.html](Set-10/Q1-Travel-Blog/index.html) in a browser. If the browser restricts localStorage for local files, run `python3 -m http.server 8000 --bind 127.0.0.1` from its question folder and open [localhost:8000](http://localhost:8000/).

## Storage and demonstrations

PHP experiments seed sample data on first launch and write records into their own `storage/records.json.php` file. The file contains JSON after a small PHP guard, and the local router and Apache rules protect the storage path. Each experiment uses its own session namespace and hashed passwords. Uploaded attachments stay with their records. The Travel Blog saves comments and questions in browser localStorage.

Payments, email, SMS, OTP checks, QR references and external integrations are local simulations. Maps use local examples. The demonstration accounts and records are intended for practical exercises.

## Repository structure

```text
CSA45-Internet-Programming/
├── README.md
├── IMPLEMENTATION-STATUS.md
└── Set-01 … Set-10/
    ├── README.md
    └── Q1-… Q4-…/
        ├── README.md
        ├── index.php or index.html
        └── application files and assets
```

[Implementation and test status](IMPLEMENTATION-STATUS.md)
