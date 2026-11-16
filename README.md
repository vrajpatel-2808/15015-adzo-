# Adzo - On-Demand Local Advertisement Distribution

A complete PHP + MySQL web application where businesses can post advertisement
distribution jobs (pamphlets, flyers, door hangers, etc.) and workers can pick
them up to deliver door-to-door.

Built with vanilla PHP (no framework), PDO + MySQL, and the original static
HTML/CSS/JS design you provided.

---

## Folder Structure

```
adzo/
|-- index.php              # Landing page
|-- login.php              # Login (email/phone + password)
|-- register.php           # Register as Business or Worker
|-- dashboard.php          # Business dashboard (post jobs, see workers)
|-- logout.php             # Logout
|-- .htaccess              # Apache config (pretty URLs off by default)
|
|-- config/
|   |-- config.php         # DB credentials + app settings
|   |-- database.php       # PDO connection (auto errors if DB missing)
|
|-- includes/
|   |-- functions.php      # Helper functions (rupee, dates, stats, etc.)
|   |-- auth.php           # Session + login/register/logout
|
|-- api/
|   |-- post_job.php       # AJAX endpoint to create a job
|   |-- get_workers.php    # AJAX endpoint to list workers (JSON)
|   |-- mark_read.php      # AJAX endpoint to mark notifications read
|
|-- assets/
|   |-- js/
|   |   |-- script.js      # Shared JS (togglePassword, forgot modal, particles)
|   |-- css/
|   |   |-- style.css      # Shared CSS helpers (focus, print, reduced-motion)
|   |-- images/            # (empty - uses external images via picsum.photos)
|
|-- database/
|   |-- adzo.sql           # Database schema + seed data
|
|-- uploads/               # Uploaded pamphlet files (auto-created)
|
`-- README.md              # This file
```

---

## Setup Instructions (XAMPP)

### 1. Copy the project to htdocs

Extract the `adzo.zip` file into your XAMPP `htdocs` directory:

```
C:\xampp\htdocs\adzo\
```

So the structure becomes:

```
C:\xampp\htdocs\adzo\index.php
C:\xampp\htdocs\adzo\login.php
... etc
```

### 2. Start Apache + MySQL

Open **XAMPP Control Panel** and click **Start** next to:
- Apache
- MySQL

Both should turn green.

### 3. Import the database

Open your browser and go to:

```
http://localhost/phpmyadmin
```

1. Click **Import** in the top menu.
2. Click **Choose File** and select:
   ```
   C:\xampp\htdocs\adzo\database\adzo.sql
   ```
3. Click **Go** (bottom-right).

This will create:
- A database named `adzo`
- Tables: `users`, `business_profiles`, `worker_profiles`, `jobs`, `job_workers`, `notifications`
- Seed data: 1 demo business + 12 demo workers + 5 demo jobs + notifications

### 4. Verify DB credentials (usually not needed)

Open `adzo/config/config.php` and check the DB credentials. The default XAMPP
settings are already filled in:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'adzo');
define('DB_USER', 'root');
define('PASS', '');          // XAMPP default: empty password
```

If you set a MySQL root password, update `DB_PASS` here.

### 5. Open the website

Go to:

```
http://localhost/adzo/
```

You should see the Adzo landing page.

---

## Demo Login Credentials

After importing the SQL, you can log in with these pre-seeded accounts:

| Role     | Email               | Password      |
|----------|---------------------|---------------|
| Business | business@adzo.com   | password123   |
| Worker   | ramesh@adzo.com     | worker123     |
| Worker   | suresh@adzo.com     | worker123     |
| Worker   | anita@adzo.com      | worker123     |
| Worker   | (any of the 12)     | worker123     |

The dashboard is currently optimised for the **business** role. Workers can
log in but see the same dashboard (a worker-specific dashboard can be built
next).

---

## Features

### Landing Page (`index.php`)
- Animated gradient background with floating orbs
- Particles canvas effect
- Scroll-reveal animations
- Cost calculator (live pricing)
- FAQ accordion
- Fully responsive

### Authentication
- **Login** with email **OR** 10-digit phone + password (tab toggle)
- **Register** as Business or Worker (role toggle with role-specific fields)
- Password strength meter on register page
- Server-side validation with friendly error messages
- Bcrypt password hashing (`password_hash` / `password_verify`)
- Session-based auth with "remember me" support
- Auto-redirect to dashboard after login

### Business Dashboard (`dashboard.php`)
- Live stats: active jobs, completed, total spent, workers used
- Active jobs list with progress bars, worker names, due dates
- Available workers grid (12 seeded workers with ratings, prices, areas)
- Category chips to filter workers (pamphlet, flyer, brochure, etc.)
- Search workers by name or area
- "Add to Job" cart-like selection with sticky bottom bar
- Post Distribution Job modal with:
  - File upload (PDF/JPG/PNG, max 10MB)
  - Urgency selector (normal/express/sameday)
  - Live cost summary (base + urgency surcharge + platform fee)
  - Multi-worker assignment
- Notifications panel with unread badge
- All data comes from / is saved to MySQL

---

## Database Schema

```
users
  id, role (business/worker/admin), full_name, email, phone,
  password (bcrypt), avatar, status, remember_token, created_at

business_profiles
  user_id (FK), business_name, business_type, city, address

worker_profiles
  user_id (FK), city, age, preferred_areas, id_proof_type,
  is_verified, is_online, rating, jobs_done, price_per_piece,
  speed, areas_json (JSON array), categories_json (JSON array)

jobs
  id, business_id (FK), title, quantity, delivery_date, time_slot,
  urgency, target_areas, instructions, file_path,
  base_cost, urgency_surcharge, platform_fee, total_cost,
  status (pending/active/completed/cancelled), progress, created_at

job_workers
  job_id (FK), worker_id (FK), assigned_at, status

notifications
  id, user_id (FK), type, message, is_read, created_at
```

---

## How Pricing Works

The cost calculator and post-job modal use the same formula:

```
base_cost          = quantity * avg_worker_price_per_piece
urgency_surcharge  = base_cost * (urgency_multiplier - 1)
                     normal=1.0, express=1.3, sameday=1.6
platform_fee       = (base + surcharge) * 0.05  (5%)
total              = base + urgency_surcharge + platform_fee
```

You can tweak these in `config/config.php`:

```php
define('PLATFORM_FEE_PERCENT', 0.05);
define('URGENCY_MULTIPLIERS', serialize([
    'normal'  => 1.0,
    'express' => 1.3,
    'sameday' => 1.6,
]));
```

---

## Troubleshooting

### "Database Connection Failed" page appears
- Make sure MySQL is running in XAMPP Control Panel.
- Make sure you imported `database/adzo.sql` via phpMyAdmin.
- Check `config/config.php` DB credentials match your MySQL setup.

### 404 on `http://localhost/adzo/`
- Make sure the folder is exactly at `C:\xampp\htdocs\adzo\` (not a subfolder).
- Make sure Apache is running.
- Try `http://localhost/adzo/index.php` directly.

### Uploaded files not saving
- Make sure the `uploads/` folder is writable (chmod 755 or 777).
- On Windows/XAMPP this is usually automatic.

### Icons not showing (Lucide)
- The site uses the Lucide icon library loaded from `unpkg.com`.
- Make sure you have an internet connection (the icons CDN is online).
- All other functionality works offline once the DB is set up.

### Page looks unstyled
- The CSS is inline in each `.php` file, so it should always work.
- If it doesn't, check your browser console for errors.

---

## Tech Stack

- **Backend:** PHP 7.4+ (vanilla, no framework)
- **Database:** MySQL 5.7+ / MariaDB 10.2+ via PDO
- **Frontend:** HTML5, CSS3 (inline per page), vanilla JavaScript
- **Icons:** Lucide (CDN)
- **Fonts:** Inter + Manrope (Google Fonts)
- **Server:** Apache (via XAMPP) with `mod_rewrite` optional

---

## Next Steps (ideas for extending)

- Worker dashboard (accept/decline jobs, mark progress, upload proof photos)
- Admin panel (verify workers, moderate jobs, view revenue)
- Email notifications (PHPMailer or SMTP)
- OTP login via SMS (Twilio / MSG91)
- GPS tracking of workers on a map (Leaflet + location ping)
- Wallet / online payments (Razorpay integration)
- Multi-language support (Hindi, Marathi, etc.)
- Mobile app (React Native or Flutter consuming the same PHP APIs)

---

## License

This project is provided as-is for educational and commercial use.

Built for the Adzo concept - On-Demand Local Advertisement Distribution.
