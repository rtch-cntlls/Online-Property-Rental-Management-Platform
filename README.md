<p align="center">
  <img src="public/images/landing.png" alt="E-Rent Banner" width="100%">
</p>

# E-Rent

A web platform for finding and listing rental properties. Users can search for rental spaces, book places to stay, and upgrade their accounts to become hosts so they can list and manage their own properties.

A property rental and accommodation booking platform built with **Laravel** and **Bootstrap 5**, featuring separate **Guest** and **Host** experiences, date-range availability/booking workflows, and host billing & settlement management.

## Key Features

### Guest Experience
* **Property Discovery & Search:** Browse available properties and filter listings by search criteria.
* **Property Detail View:** Inspect photo galleries, host details, check-in/check-out times, minimum stay rules (`fixed_days`), amenities, guest reviews, and an interactive Flatpickr availability calendar showing booked date ranges.
* **Booking Requests:** Select stay dates with minimum-night awareness, view itemized rate/fee calculations, and submit reservation requests.

### Host Portal
* **Property & Listing Management:** Create and update listings, manage details/modals, and track property status.
* **Billing & Transactions:** Monitor receivables and net host earnings, filter transactions by keyword, settlement status, and date range, export CSV reports, mark cash payments as settled, and record cancellations.

## Tech Stack

* **Backend:** PHP, Laravel (Eloquent ORM, Blade templates)
* **Frontend:** Bootstrap 5, Bootstrap Icons, Flatpickr, SweetAlert2, modular JavaScript & external CSS stylesheets
* **Database:** Relational database configured via `.env` (MySQL)

## Local Setup

1. **Clone the repository and install PHP dependencies:**
   ```bash
   git clone <repository-url>
   cd <project-directory>
   composer install
