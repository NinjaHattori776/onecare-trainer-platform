# OneCare — Fitness Trainer Booking Platform

A full-stack **Laravel 8** web application that connects clients with personal fitness trainers. Clients can browse trainers, filter by price and location, register, and book sessions. Trainers manage appointments, schedules and profiles. Admins oversee the entire platform through a comprehensive management dashboard.

## Features

### Public / Client-Facing
- **Homepage** — hero section, trainer showcase, call-to-action, animated scroll effects (ScrollReveal)
- **Trainer Services** — browse available training services and session types
- **Trainer Profiles** — view individual trainer profiles, specialisations and ratings
- **Who We Are** — platform information and blog posts
- **Contact Page** — enquiry form
- **Trainer Search** — live search bar filtering trainers by name
- **Sort & Filter** — filter trainers by price range (low / high) and distance (miles)
- **Booking Panel** — session booking flow with date/time picker (Flatpickr + jQuery Timepicker)

### Authentication
- **Client Registration** — register with name, email, password, city, country, birthday, gender
- **Trainer Registration** — separate registration flow for trainers
- **Session-based Login** — role-aware login redirects trainers and clients to their respective dashboards

### Client Dashboard
- Dashboard overview
- Invoice management
- Client list
- Profile management
- Reviews

### Trainer Dashboard
- Appointments management
- Schedule management (FullCalendar integration)
- Chat / messaging
- Profile settings
- Team pages

### Admin Panel
- Full trainer and customer management
- Appointment overview
- Invoice list and individual invoices
- Blog management (blog list + blog detail)
- Calendar view
- Shop and product detail pages
- Chat / email interfaces
- FAQ, privacy, terms pages
- Checkout flow
- Add trainer form

## Architecture

```
OneCare/
├── app/
│   ├── Http/Controllers/
│   │   └── MainController.php      ← Core logic: register, login, search, sort
│   ├── Models/
│   │   └── User.php                ← Single model — role field: 'trainer' | 'customer'
│   └── View/Components/            ← Reusable Blade components
│       ├── navbar.php / navbar.blade.php
│       ├── footer.php / footer.blade.php
│       ├── trainernav / trainersidebar
│       ├── adminnav / adminsidebar / adminfooter
│       └── customersidebar / customernav
├── database/
│   └── migrations/                 ← Users table, password resets, failed jobs
├── resources/views/
│   ├── homepage/                   ← Public homepage
│   ├── pages/                      ← Trainer services, about, blog
│   ├── contactus/                  ← Contact form
│   ├── booking-panel/              ← Session booking UI
│   ├── choose/                     ← Role selection (trainer/client)
│   ├── clientregister/             ← Client registration form
│   ├── trainerf/                   ← Trainer registration form
│   ├── welcomebackf/               ← Login page
│   ├── searchfilter/               ← Search results + sort results + not found
│   ├── trainer/                    ← Full trainer dashboard (7 views)
│   ├── customer/                   ← Full customer dashboard (5 views)
│   ├── admin/                      ← Full admin panel (21 views)
│   ├── sess/                       ← Post-login redirect views (trainer/customer)
│   └── components/                 ← Shared layout components
├── routes/
│   └── web.php                     ← All routes: views + 5 POST controller routes
└── public/
    ├── homepagecss/                ← Homepage assets
    ├── admin/                      ← Admin panel assets
    ├── trainer/                    ← Trainer dashboard assets
    ├── customer/                   ← Customer dashboard assets
    └── [page-specific css folders] ← Per-section static assets
```

### Role Flow

```
Register → Choose role (trainer / customer)
              ↓                    ↓
     Trainer Registration    Client Registration
              ↓                    ↓
           Login ──────────────────┘
              ↓
     Role check (DB: users.role)
       ↓              ↓
  Trainer           Customer
  Dashboard         Dashboard
  (session)         (session)
```

### Search & Filter

```
Search bar → POST /searchs → MainController@index
              → LIKE query on users.name / last_name
              → Returns searchbar view OR recordnotfound view

Sort filter → POST /sort → MainController@sort
              → Filter by prize < 40 (low) or prize > 30 (high)
              → Returns sort view with filtered trainers
```

## Tech Stack

| Technology | Version | Usage |
|---|---|---|
| **PHP** | 7.3 / 8.0 | Server-side language |
| **Laravel** | 8 | MVC web framework |
| **MySQL** | — | Relational database |
| **Blade** | — | Server-side templating engine |
| **Bootstrap** | 4 | Responsive UI |
| **jQuery** | — | DOM manipulation and AJAX |
| **FullCalendar** | — | Trainer schedule calendar |
| **Flatpickr** | — | Date picker for booking |
| **jQuery Timepicker** | — | Time selection for booking |
| **Slick Slider** | — | Homepage carousel |
| **ScrollReveal** | — | Scroll animations |
| **Select2** | — | Enhanced dropdowns |
| **Metismenu** | — | Admin sidebar navigation |

## Getting Started

### Prerequisites
- PHP 7.3+ or 8.0+
- Composer
- MySQL
- Laravel 8

### Setup

**1. Clone the repository**
```bash
git clone https://github.com/NinjaHattori776/onecare-trainer-platform.git
cd onecare-trainer-platform
```

**2. Install dependencies**
```bash
composer install
```

**3. Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database credentials:
```env
DB_DATABASE=onecare
DB_USERNAME=root
DB_PASSWORD=your_password
```

**4. Run migrations**
```bash
php artisan migrate
```

**5. Start the development server**
```bash
php artisan serve
```

Navigate to `http://localhost:8000`.

## Pages & Routes

| URL | Page | Method |
|---|---|---|
| `/` | Homepage | GET |
| `/trainerservices` | Trainer services | GET |
| `/trainerpage` | Trainer profiles | GET |
| `/whoweare` | About / blog | GET |
| `/contact` | Contact form | GET |
| `/choose` | Choose role | GET |
| `/trainer_register` | Trainer registration | GET |
| `/clientregister` | Client registration | GET |
| `/welcomeback` | Login | GET |
| `/booking` | Booking panel | GET |
| `/searchbar` | Search results | GET |
| `/register_trainer` | Register trainer | POST |
| `/register_client` | Register client | POST |
| `/login` | Process login | POST |
| `/searchs` | Search trainers | POST |
| `/sort` | Filter trainers | POST |
| `/trainer-dashboard` | Trainer dashboard | GET |
| `/customer-dashboard` | Customer dashboard | GET |
| `/index` | Admin panel | GET |

## Known Limitations & Future Improvements

- Passwords are currently stored without hashing — upgrading to `bcrypt` via Laravel's built-in `Hash` facade is recommended
- Payment processing is UI-only — Stripe or PayPal integration would complete the checkout flow
- Session-based auth could be migrated to Laravel Sanctum or Breeze for a more robust implementation
- Search is name-based only — extending to specialisation, location and availability would improve discovery

## Author

**Hashir Tariq** — Software Engineering / Cybersecurity
