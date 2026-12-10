# BikeMate: Bike Buy, Sell & Rental System
## Final Project Report

**Course:** Website Development / Software Engineering
**Group:** Down To Sky
**Members:** Fahim Muntasir (231-115-318), Mahbubul Hasan (231-115-282)
**Supervisor:** Golam Mostofa Naeem
**Date:** December 2026

---

## Abstract
BikeMate is a web platform where visitors can find motorcycles for sale or for rent, members can publish their own bikes, and renters can request bookings by date. Owners confirm or reject requests, and administrators moderate listings, users and reports. The system is built with Laravel (PHP), MySQL and Tailwind CSS. It rejects overlapping rental bookings, calculates prices on the server and restricts every sensitive action by role. 46 automated tests cover the main requirements.

## 1. Introduction
### 1.1 Problem
Motorcycle buyers browse scattered advertisements, sellers struggle to reach buyers, and renters do not know which bikes are free on which dates. Separate channels cause duplicated work and inconsistent information.

### 1.2 Objectives
1. One searchable platform for sale and rental listings.
2. Simple publishing of advertisements with photos.
3. Date-based rental requests with clear pricing.
4. Administration and moderation of content.

### 1.3 Scope
Included: registration and login, search and filters, sale and rental listings, bike details, booking requests and management, user dashboard, admin moderation. Excluded in version 1: online payment, vehicle ownership transfer, live GPS tracking, native mobile apps.

## 2. Requirements summary
The full requirements are in the SRS (v1.0). Users are Guest, Registered User, Rental Provider and Administrator. Seventeen functional requirements (FR-1 to FR-17) and five business rules (BR-1 to BR-5) were specified. Section 6 lists how each is met.

## 3. System design
### 3.1 Architecture
A server-rendered MVC web application.

| Layer | Technology |
|-------|-----------|
| Frontend | HTML5, CSS3 (Tailwind CSS), JavaScript, Blade templates |
| Backend | PHP 8.2+, Laravel 12 |
| Database | MySQL |
| Design | Figma, then Tailwind implementation |
| Tools | VS Code, Git/GitHub, XAMPP, PHPUnit |

Controllers handle requests, Eloquent models hold the data rules, policies decide who may act, and Blade views render the pages. Each home-page section is a separate Blade file so the page can be edited easily.

### 3.2 Database
| Table | Purpose |
|-------|---------|
| users | Accounts: name, email, phone, hashed password, role (user / provider / admin), status (active / suspended) |
| bikes | Motorcycle details owned by a user |
| listings | Sale or rental advertisement for a bike: type, price (asking price or daily rate), description, status (pending / active / rejected / sold) |
| bike_images | Photos of a bike |
| rental_bookings | Renter, bike, start and end date, total price, status (pending / confirmed / rejected / cancelled) |
| reports | Reports of suspicious listings: reporter, listing, reason, status (open / resolved / dismissed) |
| enquiries | Messages from buyers to sellers |

Relationships: a user owns many bikes; a bike has many listings, photos and bookings; a listing has many reports and enquiries. Foreign keys cascade on delete so no orphan records remain.

### 3.3 User interface
The interface uses a navy and off-white palette with an amber accent, derived from the design tables and the reference pages. It is responsive: a menu button on phones, grids that collapse to one column and tables that scroll horizontally. Forms show clear error messages beside each field.

## 4. Implementation
### 4.1 Authentication and accounts (Task 3)
Registration validates name, email (unique), optional Bangladeshi mobile number and an 8-character password. Passwords are hashed. Login is throttled to six attempts per minute and sessions are regenerated. Suspended accounts cannot log in and are signed out on their next request.

### 4.2 Listings (Task 4)
Logged-in users publish a bike for sale or for rent with up to five photos (JPG, PNG or WebP, 2 MB each). New listings are "pending" until an administrator approves them; this can be switched off in `config/bikemate.php`. Owners can edit, delete or mark a sale listing as sold. Buyers can send an enquiry, and any user can report a listing.

### 4.3 Rental booking (Task 5)
A renter chooses pickup and return dates; the page shows a live estimate and the server recalculates the total (days multiplied by the daily rate). The server rejects:
- a return date that is not after the pickup date,
- a pickup date in the past,
- dates that overlap a confirmed booking of the same bike.

The return day is free for the next renter, so back-to-back bookings are allowed. The owner confirms or rejects each request. Confirmation runs inside a database transaction that locks the bike, so two simultaneous confirmations cannot double-book it. Cancelled, rejected and pending bookings never block dates. The rent search can also hide bikes that are booked for the chosen dates.

The dashboard shows the user's listings, requests for their bikes, their own bookings with status and history, and enquiries.

### 4.4 Administration (Task 6)
Administrators approve, reject or delete listings, search users and suspend or reactivate them, and review reports. Upholding a report rejects the listing and closes all open reports on it. An administrator cannot suspend their own account.

## 5. Security
| Threat | Protection |
|--------|-----------|
| Weak passwords | Hashing; minimum length |
| Unauthorised actions | Policies (owner or admin only); admin middleware; guests redirected to login |
| SQL injection | Eloquent / query builder with bound parameters |
| Cross-site scripting | Blade escapes all output |
| Cross-site request forgery | CSRF token on every form |
| Malicious uploads | Image type and size validation; stored outside the code folder |
| Brute-force login | Rate limiting |
| Spam | Rate limiting on enquiries and reports; one open report per user and listing |
| Race conditions | Transaction with row lock when confirming bookings |

## 6. Requirements coverage
| ID | Requirement | Status |
|----|-------------|--------|
| FR-1 | Register | Done |
| FR-2 | Log in / out | Done |
| FR-3 | Browse listings | Done |
| FR-4 | Search and filter | Done (brand, model, location, price, sort, rental dates) |
| FR-5 | Bike details | Done |
| FR-6 | Publish sale listing with images | Done |
| FR-7 | Rental listing with daily rate | Done |
| FR-8 | Edit / delete own listings only | Done |
| FR-9 | Request a rental | Done |
| FR-10 | Reject overlapping confirmed bookings | Done |
| FR-11 | Owner confirms / rejects | Done |
| FR-12 | Booking status and history | Done |
| FR-13 | Seller contact / enquiry | Done |
| FR-14 | Report suspicious listings | Done |
| FR-15 | Admin moderation | Done |
| FR-16 | Admin manages user status | Done |
| FR-17 | Profile updates | Done |
| BR-1 to BR-5 | Business rules | Done and tested |

## 7. Testing
Details are in `docs/TEST_REPORT.md`. Forty-six automated feature tests cover authentication, listings, bookings and administration, including the overlap rules, authorisation and upload validation. A manual checklist covers responsive layout and the full user journeys. Seven defects were found and fixed during testing (listed in the test report).

**Automated test result:** ____ of 46 passed (fill in after running `composer test`).

## 8. Project management
Agile, iterative development over 12 weeks.

| Weeks | Activity | Deliverable |
|-------|----------|-------------|
| 1-2 | Requirements | Proposal and SRS |
| 3-4 | UI/UX design | Wireframes and prototype |
| 5-6 | Database and login | Schema and authentication |
| 7-8 | Buy / sell module | Working listings |
| 9-10 | Rental booking and dashboard | Integrated application |
| 11 | Testing and bug fixes | Test report |
| 12 | Final report and demonstration | Submission |

## 9. Limitations
- No online payment; payment and deposit are arranged directly with the owner.
- No ownership transfer, live tracking or native apps.
- No e-mail or in-app notifications; users see updates on their dashboard.
- Photos are stored on the server's disk; a larger deployment would use cloud storage.
- Pricing is a flat daily rate with no discounts.

## 10. Future work
Online payment and digital receipts; verified dealer profiles and inspection badges; in-app messaging and notifications; map and distance-based search; native Android and iOS apps; ratings and reviews.

## 11. Conclusion
BikeMate meets the objectives of the proposal. Buyers, sellers, renters, owners and administrators each have a clear workflow, and the rules that matter most (no double bookings, owner-only changes, moderated content) are enforced on the server and checked by automated tests.

## Appendix A: How to run
See `README.md`.

## Appendix B: Screenshots
Insert screenshots of: home page, rent catalogue, bike details with booking form, sell form, dashboard, admin overview, admin listings, admin reports.
