# BikeMate Test Report

**Project:** BikeMate (Bike Buy, Sell & Rental System)  **Version:** 1.0  **Date:** December 2026
**Team:** Down To Sky  **Supervisor:** Golam Mostofa Naeem

## 1. Scope
Functional requirements FR-1 to FR-17 and business rules BR-1 to BR-5 from the SRS, plus the security and reliability requirements.

## 2. Environment
| Item | Value |
|------|-------|
| PHP / Laravel | 8.2+ / 12 |
| Database | MySQL (XAMPP), separate database `bikemate_test` |
| Test framework | PHPUnit 11 (Laravel feature tests) |
| Browsers for manual checks | Chrome, Edge, Firefox (desktop), Chrome (mobile) |

Run: `composer test` (46 automated tests in `tests/Feature`).

## 3. Automated test matrix
| Area | Test | Requirement |
|------|------|-------------|
| Auth | Register with hashed password | FR-1, Security |
| Auth | Duplicate email / short password rejected | FR-1 |
| Auth | Log in and log out | FR-2 |
| Auth | Wrong password rejected | FR-2 |
| Auth | Suspended user cannot log in | FR-16 |
| Auth | Suspended user signed out on next request | FR-16 |
| Auth | Dashboard requires login | FR-2, Security |
| Listings | Guest redirected from the sell page | FR-6 |
| Listings | Publish with photos, waits for approval | FR-6, FR-15 |
| Listings | Renting out makes user a provider | FR-7 |
| Listings | Field validation (year, price, brand) | FR-6 |
| Listings | More than 5 photos rejected | FR-6 |
| Listings | Non-image upload rejected | Security |
| Listings | Only owner can edit / delete | FR-8, BR-1 |
| Listings | Owner updates a listing | FR-8 |
| Listings | Rejected listing returns to review after edit | FR-15 |
| Listings | Delete removes bike and photo files | FR-8 |
| Listings | Delete blocked with upcoming confirmed booking | FR-8 |
| Listings | Mark sale listing as sold | FR-8 |
| Listings | Pending listing hidden from public | FR-15 |
| Listings | Buy page filters by brand and price | FR-4 |
| Listings | Enquiry and report; duplicate report blocked; own enquiry blocked | FR-13, FR-14 |
| Booking | Guest cannot book | FR-9 |
| Booking | Pending booking, price calculated on server | FR-9, BR-4 |
| Booking | Return date must follow pickup date | BR-2 |
| Booking | Past pickup date rejected | FR-9 |
| Booking | Owner cannot book own bike | FR-9 |
| Booking | Sale listing cannot be booked | FR-9 |
| Booking | Overlapping confirmed booking rejected (inside, start, end, surrounding) | FR-10, BR-3 |
| Booking | Back-to-back bookings allowed | FR-10 |
| Booking | Pending / cancelled bookings do not block | BR-5 |
| Booking | Owner confirms; renter sees status | FR-11, FR-12 |
| Booking | Second overlapping request cannot be confirmed | FR-10, Reliability |
| Booking | Owner rejects a request | FR-11 |
| Booking | Strangers cannot confirm / reject / cancel | Security |
| Booking | Cancel reopens the dates | BR-5 |
| Booking | Rent search hides bikes booked for chosen dates | FR-4 |
| Admin | Guests and normal users blocked from admin | FR-15, Security |
| Admin | Admin pages load | FR-15 |
| Admin | Approve makes listing public | FR-15 |
| Admin | Reject and delete listings | FR-15 |
| Admin | Normal user cannot approve | Security |
| Admin | Suspend / reactivate user | FR-16 |
| Admin | Admin cannot suspend self | FR-16 |
| Admin | Resolving a report takes listing down | FR-15 |
| Admin | Dismissing a report keeps listing | FR-15 |

**Automated result:** run `composer test` and record it here.
Tests run: ____  Passed: ____  Failed: ____  Date: ____

## 4. Manual test checklist
| ID | Scenario | Expected | Pass / Fail |
|----|----------|----------|-------------|
| M-1 | Open home page at 1920 px, 768 px and 375 px | No broken layout, menu button works on mobile | |
| M-2 | Hero search: choose Rent, set dates, search | Rent page shows only bikes free on those dates | |
| M-3 | Hero search: choose Buy | Dates greyed out, results on Buy page | |
| M-4 | Publish a rental with 3 photos as seller | Listing is "Pending" on dashboard | |
| M-5 | Approve it as admin | Listing appears on /rent with photos | |
| M-6 | Book as renter, check live estimate | Total equals days x daily rate | |
| M-7 | Confirm as owner | Renter dashboard shows "Confirmed" | |
| M-8 | Book overlapping dates as another user | Clear error message | |
| M-9 | Send an enquiry on a sale listing | Seller sees it in "Enquiries about my bikes" | |
| M-10 | Report a listing, resolve as admin | Listing disappears from public pages | |
| M-11 | Suspend a logged-in user | Signed out on next click, cannot log in | |
| M-12 | Open /admin as a normal user | 403 page | |
| M-13 | Upload a PDF renamed to .jpg | Rejected | |
| M-14 | Tamper: open another user's edit URL | 403 page | |

## 5. Defects found and fixed during testing
| # | Defect | Fix |
|---|--------|-----|
| D-1 | Suspended users stayed logged in until they logged out | Middleware `EnsureUserIsActive` |
| D-2 | `bg-night` / `text-night` classes had no colour defined, so the mobile menu and back-to-top button had no background | Added `night` to `tailwind.config.js` |
| D-3 | WhatsApp button link was empty (`contact.whatsapp` missing) | Added to `config/bikemate.php` |
| D-4 | Running `db:seed` twice failed with duplicate email | Seeder made repeatable |
| D-5 | Hero date search ignored the dates | Availability filter in `BikeController` |
| D-6 | "Today" could be yesterday for Bangladesh users (server in UTC) | `APP_TIMEZONE=Asia/Dhaka` |
| D-7 | Two simultaneous confirmations could double-book a bike | Row lock and re-check inside a transaction |

## 6. Known limitations
No online payment, ownership transfer, e-mail notifications or in-app messaging (out of scope for version 1).
