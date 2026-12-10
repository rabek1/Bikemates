# BikeMate Demonstration Script (about 10 minutes)

## Before you start
- MySQL and `php artisan serve` running; `npm run build` done; `php artisan db:seed` run.
- Three browser windows, or one normal and two private windows, so you can stay logged in as three people:
  **Admin** (admin@bikemate.test / Admin@123), **Seller** (seller@bikemate.test / Demo@1234), **Renter** (renter@bikemate.test / Demo@1234).
- Have two or three small bike photos ready on the desktop.

## 1. Introduction (1 min)
Problem: scattered ads, no date availability. Solution: one platform for buying, selling and renting. Stack: Laravel, MySQL, Tailwind.

## 2. Guest experience (1.5 min)
1. Home page: hero, brands, how it works, FAQ, footer. Show it on a narrow window to prove it is responsive.
2. Hero search: choose **Rent**, set dates, search.
3. Open **Buy Bikes**: filter by brand and price, sort.
4. Open a bike: specifications, photos, price. Point out that contact details say "Log in to see".

## 3. Accounts (1 min)
1. Register a new user (show validation with a short password).
2. Log in and out. Edit the profile.

## 4. Sell and rent out a bike (2 min), as **Seller**
1. **Sell a Bike**: choose "Rent out my bike", fill the form, add photos, publish.
2. Dashboard: the listing is **Pending**. Explain the moderation rule.
3. Show editing a listing and the Mark sold button on a sale listing.

## 5. Moderation (1.5 min), as **Admin**
1. Admin panel: overview counts.
2. Listings: approve the pending listing. Show it now appears on the Rent page.
3. Reports: open the demo report. Show **Dismiss** and **Take down listing**.
4. Users: suspend the demo renter, then reactivate.

## 6. Rental booking (3 min), as **Renter** then **Seller**
1. Open a rental bike. Pick dates: live estimate appears. Submit.
2. Renter dashboard: booking shows **Pending**.
3. Try dates that overlap the confirmed demo booking: clear error. Try the day right after it: allowed.
4. Switch to **Seller**: dashboard, "Booking requests for my bikes". **Confirm** the request.
5. Back to **Renter**: status is **Confirmed**, owner phone number is visible.
6. As Renter, cancel a booking and show the dates open up again.

## 7. Enquiry and report (30 s)
As Renter on a sale listing: send an enquiry. As Seller: it appears under "Enquiries about my bikes". As Renter: report a listing.

## 8. Quality and security (1 min)
1. Open `/admin` as the renter: **403**.
2. Run `composer test` in the terminal and show the passing tests.
3. Mention: hashed passwords, CSRF, validation, policies, row-locked confirmation.

## 9. Wrap-up (30 s)
Requirements coverage, limitations (no online payment), future work (payments, messaging, mobile apps).

## If something goes wrong
- Photos missing: run `php artisan storage:link`.
- Page unstyled: run `npm run build` and hard-refresh (Ctrl+F5).
- Need clean demo data: `php artisan migrate:fresh --seed`.
