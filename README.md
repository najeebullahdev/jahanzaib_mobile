# Jahanzaib Mobile - Website & Management System

A complete, production-quality academic final project website for **Jahanzaib Mobile**, a local mobile phones, accessories, and repair services business based in Quetta, Balochistan, Pakistan.

---

## Features

### Public Website
- **Home** — Hero section, featured products, services overview, why choose us, gallery preview
- **About** — Business story, mission/vision/values, statistics, team section
- **Products & Services** — Dynamic product listing with search/filter, service catalog
- **Gallery** — Image gallery with category filtering and lightbox view
- **Contact** — Contact form (saves to database), business info, map placeholder

### Admin Panel
- **Secure Login** — Password hashing with `password_hash()`/`password_verify()`
- **Dashboard** — Overview statistics, recent activity, quick actions
- **Product CRUD** — Add, view, edit, delete products with image upload
- **Service CRUD** — Add, view, edit, delete services
- **Gallery CRUD** — Add, view, edit, delete gallery items with image upload
- **Messages** — View/delete contact form submissions, mark as read

### Security
- PHP sessions for authentication
- `password_hash()` / `password_verify()` for passwords
- Prepared statements (MySQLi) to prevent SQL injection
- Input sanitization and validation
- Secure file upload validation (MIME type, extension, size)
- Authentication checks on all admin pages

---

## Technologies

| Layer | Technologies |
|-------|-------------|
| Frontend | HTML5, CSS3, Bootstrap 5, JavaScript, jQuery |
| Backend | PHP 7.4+, MySQLi |
| Database | MySQL (via XAMPP) |
| Server | Apache (XAMPP) |

---

## Requirements

- **XAMPP** (Apache + MySQL + PHP)
- Web browser (Chrome, Firefox, Edge)
- Git (optional, for GitHub upload)

---

## Installation & Setup

### Step 1: Install XAMPP
Download and install [XAMPP](https://www.apachefriends.org/).

### Step 2: Start Services
Open XAMPP Control Panel and start:
- **Apache**
- **MySQL**

### Step 3: Place Project Files
Copy the `jahanzaib_mobile` folder into:
```
C:\xampp\htdocs\
```

The project path should be:
```
C:\xampp\htdocs\jahanzaib_mobile\
```

### Step 4: Create Database
1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click **Import** tab
3. Click **Choose File** and select:
   ```
   database/jahanzaib_mobile.sql
   ```
4. Click **Go** to import

### Step 5: Configure (if needed)
Edit `config/database.php` if your MySQL credentials differ:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'jahanzaib_mobile');
```

### Step 6: Open the Website
- **Website:** `http://localhost/jahanzaib_mobile/`
- **Admin Panel:** `http://localhost/jahanzaib_mobile/admin/login.php`

---

## Admin Login Credentials

> **LOCAL DEVELOPMENT DEMO ONLY**

| Field | Value |
|-------|-------|
| Username | `admin` |
| Password | `Admin@123` |
| Email | `admin@jahanzaibmobile.com` |

---

## Project Structure

```
jahanzaib_mobile/
├── index.php                  # Home page
├── about.php                  # About page
├── products.php               # Products & Services page
├── gallery.php                # Gallery page
├── contact.php                # Contact page
├── product-details.php        # Single product view
│
├── admin/
│   ├── login.php              # Admin login
│   ├── logout.php             # Admin logout
│   ├── dashboard.php          # Admin dashboard
│   ├── products.php           # Product CRUD
│   ├── services.php           # Service CRUD
│   ├── gallery.php            # Gallery CRUD
│   ├── messages.php           # Contact messages
│   └── includes/
│       ├── header.php         # Admin header + sidebar
│       └── footer.php         # Admin footer
│
├── config/
│   └── database.php           # Database connection
│
├── includes/
│   ├── header.php             # Public HTML head
│   ├── navbar.php             # Navigation bar
│   ├── footer.php             # Footer + scripts
│   └── functions.php          # Helper functions
│
├── assets/
│   ├── css/style.css          # Main stylesheet
│   ├── js/main.js             # Main JavaScript
│   ├── images/                # Static images
│   └── uploads/
│       ├── products/          # Product images
│       ├── gallery/           # Gallery images
│       └── services/          # Service images
│
├── database/
│   └── jahanzaib_mobile.sql   # Database SQL file
│
├── README.md                  # This file
├── PROJECT_REPORT.md          # Academic report
├── DEMO_VIDEO_SCRIPT.md       # Video demo script
├── SCREENSHOT_CHECKLIST.md    # Screenshot guide
└── REQUIREMENTS_AUDIT.md      # Requirements verification
```

---

## Database Tables

| Table | Description |
|-------|-------------|
| `admins` | Admin user accounts |
| `categories` | Product categories |
| `products` | Products (linked to categories) |
| `services` | Mobile repair services |
| `gallery` | Gallery images |
| `contact_messages` | Contact form submissions |

### Relationships
- `products.category_id` → `categories.id` (Foreign Key, ON DELETE CASCADE)

---

## Testing Checklist

### Public Website
- [ ] Home page loads correctly
- [ ] About page loads correctly
- [ ] Products page loads with data
- [ ] Gallery page loads with images
- [ ] Contact form works
- [ ] Navigation links work
- [ ] Responsive on mobile/tablet/desktop

### Admin Panel
- [ ] Login works with correct credentials
- [ ] Wrong password shows error
- [ ] Dashboard shows statistics
- [ ] Product CRUD works (Add/Edit/Delete)
- [ ] Service CRUD works (Add/Edit/Delete)
- [ ] Gallery CRUD works (Add/Edit/Delete)
- [ ] Messages display correctly
- [ ] Logout works
- [ ] Unauthorized access blocked

---

## AI Tools Used

- **Code Assistance** — Code generation, debugging, structure planning
- **UI/UX Suggestions** — Layout, color scheme, design patterns
- **Content Generation** — Business descriptions, sample data
- **Testing** — Checklist generation, QA audit

---

## Credits

- **Bootstrap 5** — UI framework
- **Bootstrap Icons** — Icon library
- **Google Fonts** — Inter & Poppins fonts
- **jQuery** — JavaScript library
- **XAMPP** — Local development environment

---

## License

This is an academic final project. For educational purposes only.
