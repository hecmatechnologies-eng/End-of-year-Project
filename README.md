# Tulime Livestock System

> **End of Year Capstone Project**  
> *A modern livestock record-keeping and peer-to-peer agricultural marketplace built for smallholder farmers.*

[![PHP Version](https://img.shields.io/badge/php-8.3%2B-blue.svg)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/TailwindCSS-3.x-38bdf8.svg)](https://tailwindcss.com/)
[![Tests](https://img.shields.io/badge/tests-78%20passed-brightgreen.svg)](tests/)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

---

## 📌 Overview

**Tulime** is an agricultural technology platform designed to empower smallholder livestock farmers. Initially focused on the **Teso sub-region in Eastern Uganda** (spanning districts such as Amuria, Bukedea, Kaberamaido, Katakwi, Kumi, Ngora, Serere, and Soroti), Tulime replaces error-prone paper registers with a centralized digital management system and connects farmers directly to buyers.

By providing verifiable animal lineage, health history, and transparent local pricing, Tulime eliminates predatory middlemen, protects buyers from animal fraud, and gives farmers full control over their herds and sales.

---

## 🚀 Key Features

### 1. 🐄 Comprehensive Livestock Management
- **Full Animal Profile**: Record livestock by ear tag/identifier, species (*Cattle, Goat, Sheep, Pig, Poultry, etc.*), breed, sex, date of birth, and acquisition cost.
- **Herd Lifecycle Statuses**: Track animals seamlessly through lifecycles: `Active`, `Sold`, `Deceased`, or `Transferred`.
- **Active Herd Scopes**: Instant filtering between active living animals and historical records.

### 2. 📋 Health, Veterinary & Activity Tracking
- **Medical & Field Logs**: Maintain date-stamped activity records for each individual animal.
- **Activity Types**:
  - 💉 **Vaccinations** (preventive disease tracking)
  - 💊 **Treatments & Medications** (dosage, illness notes, veterinary interventions)
  - ⚖️ **Weight Monitoring** (growth performance)
  - 🌾 **Feed & Nutrition** (dietary transitions)
  - 🧬 **Breeding & Insemination** (calving / litter tracking)
  - 💰 **Sales & Dispositions** (sale prices, buyer records, dates)
- **Financial Ledger**: Keep track of health and management costs tied to each animal.

### 3. 🛒 Peer-to-Peer Livestock Marketplace
- **Direct Listing Conversion**: Turn any registered animal into a live marketplace listing in one click.
- **Rich Media & Galleries**: Upload up to 6 high-resolution photos per listing, with drag-and-drop ordering and instant removal.
- **Transparent Local Currency**: Real-time pricing in Ugandan Shillings (`UGX`) alongside district location badges.
- **Listing Lifecycle**: Dynamic state transitions across `Active`, `Under Offer`, `Sold`, and `Archived`.

### 4. 💬 Direct Buyer Inquiries & Messaging
- **In-App Messaging**: Prospective buyers can send inquiries directly from individual marketplace listing pages.
- **Threaded Conversations**: Farmers can review inquiries, respond to questions, negotiate farm visits, and track read/unread status.

### 5. 📊 Real-Time Farmer Dashboard
- **Herd Analytics**: At-a-glance metrics for total herd size, active heads, sold heads, and active marketplace items.
- **Recent Activities Feed**: Latest vaccination, treatment, and breeding logs across the entire farm.
- **Recent Inquiries**: Quick alerts for new incoming buyer messages.

### 6. 👤 Farm Profiles & Localization
- **Farm Identity**: Customizable farm names, primary district selection across Teso, telephone contact for easy farmer outreach, and bio.
- **Secure Authentication**: Built-in user authentication (powered by Laravel Breeze) with session management and profile security.

---

## 🛠️ Technology Stack

| Component | Technology | Purpose |
|---|---|---|
| **Backend** | [PHP 8.3+](https://www.php.net/) & [Laravel 12](https://laravel.com/) | Robust MVC architecture, Eloquent ORM, request validation & policies |
| **Database** | [SQLite](https://www.sqlite.org/) (Dev/Testing) / MySQL / PostgreSQL | Relational storage for animals, activities, listings, photos, and messages |
| **Frontend** | [Blade](https://laravel.com/docs/blade), [Tailwind CSS](https://tailwindcss.com/), [Alpine.js](https://alpinejs.dev/) | Responsive, modern, mobile-friendly interface |
| **Asset Bundling** | [Vite](https://vitejs.dev/) | Lightning-fast asset compilation and live hot-reloading |
| **Testing** | [PHPUnit](https://phpunit.de/) | 78 feature & unit tests guaranteeing domain reliability |
| **Formatting** | [Laravel Pint](https://laravel.com/docs/pint) | Automated PSR-12 and Laravel-compliant code styling |

---

## 📂 Project Architecture

```
eof-project/
├── app/
│   ├── Enums/                 # Domain enums (Species, AnimalSex, AnimalStatus, ActivityType, ListingStatus)
│   ├── Http/
│   │   ├── Controllers/       # Animal, Activity, Listing, Photo, Message & Dashboard controllers
│   │   └── Requests/          # Dedicated Form Request validators
│   ├── Models/                # Eloquent models (Animal, AnimalActivity, Listing, ListingPhoto, Message, User)
│   └── Policies/              # Authorization policies ensuring farmers only manage their own herd & listings
├── config/
│   └── tulime.php             # Regional marketplace settings (UGX currency, supported Teso districts)
├── database/
│   ├── factories/             # Model factories for realistic mock data & testing
│   ├── migrations/            # Version-controlled schema definitions
│   └── seeders/               # Database seeder with realistic Teso farmer & marketplace demo data
├── resources/
│   ├── views/                 # Blade views (Animals, Marketplace, Dashboard, Auth, Profile)
│   ├── css/app.css            # Tailwind styling
│   └── js/app.js              # Alpine.js application script
├── routes/
│   ├── web.php                # Core application routes
│   └── auth.php               # Authentication routing
└── tests/
    └── Feature/               # Comprehensive test coverage (Auth, Animals, Activities, Marketplace, Messaging)
```

---

## ⚡ Quickstart Guide

### Prerequisites

Ensure you have the following installed on your machine:
- **PHP** >= 8.3 (with `pdo_sqlite`, `curl`, `mbstring`, `openssl`, `xml`, `zip` extensions)
- **Composer** (PHP dependency manager)
- **Node.js** >= 18.x & **npm**
- **Git**

---

### Step-by-Step Installation

#### 1. Clone the Repository
```bash
git clone https://github.com/hecmatechnologies-eng/End-of-year-Project.git
cd End-of-year-Project
```

#### 2. Install PHP Dependencies
```bash
composer install
```

#### 3. Install and Build Frontend Assets
```bash
npm install
npm run build
```

#### 4. Configure Environment
Copy the example environment file and generate a secure application key:
```bash
cp .env.example .env
php artisan key:generate
```

#### 5. Set Up Database and Seed Demo Data
Run migrations and populate the database with realistic sample farms, animals, activities, listings, and photos:
```bash
# Touch SQLite database file if it does not exist
touch database/database.sqlite

# Run migrations and seed data
php artisan migrate:fresh --seed
```

#### 6. Link Public Storage
Enable public access to uploaded listing photos:
```bash
php artisan storage:link
```

#### 7. Start the Development Server
```bash
php artisan serve
```

Visit the application in your browser at:  
👉 **`http://127.0.0.1:8000`**

*(Optional)* To run the Vite hot-reloading dev server concurrently during development:
```bash
npm run dev
```

---

## 🧪 Running Automated Tests

Tulime includes a comprehensive PHPUnit test suite covering authentication, domain authorization policies, livestock activities, marketplace flows, and inquiry messaging.

To run the entire test suite:
```bash
php artisan test
```

Expected result:
```
PASS  Tests\Feature\AnimalActivityTest
PASS  Tests\Feature\AnimalManagementTest
PASS  Tests\Feature\Auth\AuthenticationTest
PASS  Tests\Feature\Auth\EmailVerificationTest
PASS  Tests\Feature\Auth\PasswordResetTest
PASS  Tests\Feature\Auth\PasswordUpdateTest
PASS  Tests\Feature\Auth\RegistrationTest
PASS  Tests\Feature\DashboardTest
PASS  Tests\Feature\ListingMessageTest
PASS  Tests\Feature\MarketplaceTest
PASS  Tests\Feature\PagesTest
PASS  Tests\Feature\ProfileTest
PASS  Tests\Feature\TulimeDomainModelTest
PASS  Tests\Unit\ExampleTest

Tests:    78 passed (279 assertions)
Duration: ~2.5s
```

Code formatting can be inspected and fixed using Laravel Pint:
```bash
vendor/bin/pint
```

---

## 🌾 Supported Regional Districts

Tulime is pre-configured with default support for farming communities across the Teso sub-region:
- Amuria
- Bukedea
- Kaberamaido
- Katakwi
- Kumi
- Ngora
- Serere
- Soroti

Additional districts and regional settings can be customized in `config/tulime.php`.

---

## 📄 License

This capstone project is open-source software licensed under the [MIT License](LICENSE).
