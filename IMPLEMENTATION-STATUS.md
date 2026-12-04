# CSA45 implementation and verification

- 10 set folders with exactly four experiments each.
- 40 independent entry points, including 39 PHP experiments and one standalone HTML experiment.
- 51 README files, including one for the repository, 10 for the sets and 40 for the questions.
- PHP syntax checked. Every PHP experiment was launched from a fresh isolated copy with the PHP 8.3 development server. The checks covered available demo roles, navigation, data initialization and the listed workflow.
- Desktop and mobile Chrome rendering checked. The Travel Blog was opened as a local file and tested for navigation, slideshow controls and localStorage persistence.
- XAMPP execution steps are documented. Runtime verification used the PHP development server.

| Set | Q | Experiment | Implementation | Test status | Workflow verified |
| --- | --- | --- | --- | --- | --- |
| 01 | 1 | [Local Library Management System](Set-01/Q1-Library-Management/README.md) | Implemented | Passed | Add, update, issue and return a book; calculate a late fine and download a semester resource. |
| 01 | 2 | [Hotel Room Booking System](Set-01/Q2-Hotel-Room-Booking/README.md) | Implemented | Passed | Check availability, book and modify a stay, download confirmation and test the three-day cancellation cutoff. |
| 01 | 3 | [Bus Ticket Booking System](Set-01/Q3-Bus-Ticket-Booking/README.md) | Implemented | Passed | Book a numbered seat, reject a duplicate seat and cancel the ticket. |
| 01 | 4 | [Train Reservation System](Set-01/Q4-Train-Reservation/README.md) | Implemented | Passed | Generate a PNR, fill Confirmed and RAC positions, queue a Waiting List ticket and promote a cancelled seat. |
| 02 | 1 | [Online Flight Reservation System](Set-02/Q1-Flight-Reservation/README.md) | Implemented | Passed | Book a flight seat, retrieve its PNR receipt and calculate a cancellation refund. |
| 02 | 2 | [Online Cake Ordering System](Set-02/Q2-Cake-Ordering/README.md) | Implemented | Passed | Choose cake size and message, edit cart quantity, check out with a shipping zone and track the order. |
| 02 | 3 | [Beauty Parlour Appointment Booking](Set-02/Q3-Beauty-Parlour-Appointment/README.md) | Implemented | Passed | Lock an hour, reject a conflicting appointment, pay a half deposit and expire an unpaid booking. |
| 02 | 4 | [Medicare Hospital Appointment Booking](Set-02/Q4-Hospital-Appointment/README.md) | Implemented | Passed | Book a sample doctor, reject a duplicate time, check in and verify appointment statistics. |
| 03 | 1 | [Tech Savvy Electronics Shop](Set-03/Q1-Tech-Savvy-Electronics-Shop/README.md) | Implemented | Passed | Update cart quantity, reject excess stock, pay, view order history and submit a product review. |
| 03 | 2 | [Style Hub Fashion Shop](Set-03/Q2-Style-Hub-Fashion-Shop/README.md) | Implemented | Passed | Select a size, check out from the cart and submit an exchange request. |
| 03 | 3 | [Home Finder](Set-03/Q3-Home-Finder/README.md) | Implemented | Passed | Save a favourite, book a viewing and use the property valuation and mortgage calculators. |
| 03 | 4 | [Insure Easy](Set-03/Q4-Insure-Easy/README.md) | Implemented | Passed | Send a local SMS alert, renew a sample policy and submit a claim. |
| 04 | 1 | [Blossom Gifts](Set-04/Q1-Blossom-Gifts/README.md) | Implemented | Passed | Schedule a gift delivery, check the order receipt and submit an email enquiry. |
| 04 | 2 | [Renew Market](Set-04/Q2-Renew-Market/README.md) | Implemented | Passed | Save a listing, submit an offer, mark it shipped and confirm receipt. |
| 04 | 3 | [Easy Toll](Set-04/Q3-Easy-Toll/README.md) | Implemented | Passed | Add a vehicle, approve and renew a toll pass, buy an e-ticket and download its receipt. |
| 04 | 4 | [Complain Ease](Set-04/Q4-Complain-Ease/README.md) | Implemented | Passed | Submit a complaint, check officer assignment and update its resolution. |
| 05 | 1 | [Online Job Vacancy Portal](Set-05/Q1-Job-Vacancy-Portal/README.md) | Implemented | Passed | Save a vacancy, attach a résumé and select a candidate as director. |
| 05 | 2 | [Solid Waste Management System](Set-05/Q2-Solid-Waste-Management/README.md) | Implemented | Passed | Start a driver route, log its load, generate a route and inspect the collection report. |
| 05 | 3 | [Blood Management Information System](Set-05/Q3-Blood-Management/README.md) | Implemented | Passed | Filter by blood group, edit donor availability and update blood-bank stock. |
| 05 | 4 | [Wanderlust Travels](Set-05/Q4-Wanderlust-Travels/README.md) | Implemented | Passed | Find sample accommodation, reserve two nights and confirm the nightly total. |
| 06 | 1 | [Vote Online](Set-06/Q1-Vote-Online/README.md) | Implemented | Passed | Verify login and voting OTPs, enforce one vote, import a voter list and view the tally. |
| 06 | 2 | [Agri Mart](Set-06/Q2-Agri-Mart/README.md) | Implemented | Passed | Fund a demo wallet, buy stock, update shipping as farmer and check sales totals. |
| 06 | 3 | [Veterinary Consultation](Set-06/Q3-Veterinary-Consultation/README.md) | Implemented | Passed | Enforce clinic subscription, record a paid private-clinic entry and respond to an assigned request. |
| 06 | 4 | [Rent Ride](Set-06/Q4-Rent-Ride/README.md) | Implemented | Passed | Reserve a vehicle, reject overlapping reservations, approve a rental and save pickup check-in. |
| 07 | 1 | [On Road Vehicle Breakdown Assistance](Set-07/Q1-Vehicle-Breakdown-Assistance/README.md) | Implemented | Passed | Register and approve a mechanic, publish a licensed listing and verify it is hidden when the account is disabled. |
| 07 | 2 | [Traffic Squad](Set-07/Q2-Traffic-Squad/README.md) | Implemented | Passed | File a case, validate photo uploads, calculate the selected penalty and download its FIR receipt. |
| 07 | 3 | [Bus Pass Management System](Set-07/Q3-Bus-Pass-Management/README.md) | Implemented | Passed | Approve and renew a free government-school pass, verify the demo QR and verify a paid ticket. |
| 07 | 4 | [Artistry Hub](Set-07/Q4-Artistry-Hub/README.md) | Implemented | Passed | Open an artwork, post a booking enquiry and buy a sample print. |
| 08 | 1 | [IJSSE Journal Management](Set-08/Q1-IJSSE-Journal-Management/README.md) | Implemented | Passed | Submit a paper, assign a reviewer, record a recommendation and add an accepted paper to an issue. |
| 08 | 2 | [Ko-Matha Dairy Farm](Set-08/Q2-Ko-Matha-Dairy-Farm/README.md) | Implemented | Passed | Enter milk stock, compare daily, monthly and yearly totals and place a customer order. |
| 08 | 3 | [Ram InfoTech](Set-08/Q3-Ram-InfoTech/README.md) | Implemented | Passed | Buy a laptop, submit a repair request and calculate a rental agreement total. |
| 08 | 4 | [Kodaikanal Eats](Set-08/Q4-Kodaikanal-Eats/README.md) | Implemented | Passed | Reserve a restaurant table and a suite, check seasonal pricing and view room attendant availability. |
| 09 | 1 | [Electricity Bill Payment](Set-09/Q1-Electricity-Bill-Payment/README.md) | Implemented | Passed | Pay and receipt a domestic bill, test the daily fine and check commercial tariff limits. |
| 09 | 2 | [Online Placement Examination](Set-09/Q2-Placement-Examination/README.md) | Implemented | Passed | Start a timed exam, score answers, publish results and download a scorecard. |
| 09 | 3 | [Painting Rating and Review](Set-09/Q3-Painting-Rating-Review/README.md) | Implemented | Passed | Upload an owner painting, schedule display and calculate its average review rating. |
| 09 | 4 | [Phone Bill Payment](Set-09/Q4-Phone-Bill-Payment/README.md) | Implemented | Passed | Make partial and final payments and save recurring and reminder settings. |
| 10 | 1 | [Travel Blog](Set-10/Q1-Travel-Blog/README.md) | Implemented | Passed | Filter by map marker, open an article, advance the slideshow and verify a question persists after reload. |
| 10 | 2 | [Traffic FIR and Penalty Management](Set-10/Q2-Traffic-FIR-Management/README.md) | Implemented | Passed | Upload a valid proof photo, reject an invalid upload and retrieve the owner’s penalty receipt. |
| 10 | 3 | [On Road Vehicle Breakdown Assistance](Set-10/Q3-Vehicle-Breakdown-Assistance/README.md) | Implemented | Passed | Approve a mechanic, search by area and check that disabling the account removes the listing. |
| 10 | 4 | [Blood Management Information System](Set-10/Q4-Blood-Management/README.md) | Implemented | Passed | Update availability as both donor and hospital and filter blood-bank records by group. |
