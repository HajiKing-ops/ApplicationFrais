# GSB Appli-Frais

Application web de gestion des frais engagés par les visiteurs médicaux du laboratoire **Galaxy Swiss Bourdin (GSB)**.

---

## Description

GSB Appli-Frais allows medical visitors to record and track their monthly expense reports, and allows accounting staff to validate and process reimbursements.

---

## Features

- Secure login with role-based access (Visiteur / Comptable)
- Visitors can submit and consult their monthly expense reports
- Accounting staff can validate, refuse, or defer expense lines
- Full expense lifecycle tracking: Créée → Clôturée → Validée → Mise en paiement → Remboursée

---

## Tech Stack

| Layer | Technology |
|---|---|
| Language | PHP 8.4 |
| Database | MariaDB |
| Architecture | MVC (Model - View - Controller) |
| Frontend | HTML / CSS / JavaScript |

---

## Project Structure

```
gsb-applifrais/
├── index.php               # Entry point
├── .htaccess               # URL routing
├── README.md
│
├── app/
│   ├── config/
│   │   ├── config.php      # Constants (roles, states)
│   │   ├── database.php    # PDO connection
│   │   └── session.php     # Auth & role helpers
│   │
│   ├── controllers/        # Request handling & routing
│   ├── models/             # Database queries
│   ├── views/              # HTML templates
│   └── helpers/            # Validation utilities
│
├── public/
│   ├── css/
│   └── js/
│
├── sql/
│   ├── 01_schema.sql       # Database schema
│   └── 02_data_test.sql    # Test data
│
└── docs/                   # Analysis & documentation
```

---

## Installation

**1. Clone the project**
```bash
git clone https://github.com/yourusername/gsb-applifrais.git
```

**2. Create the database**
```bash
mysql -u root -p < sql/01_schema.sql
mysql -u root -p < sql/02_data_test.sql
```

**3. Configure the database connection**

Open `app/config/database.php` and update:
```php
$servername = "localhost";
$dbname     = "gsb_frais";
$username   = "root";
$password   = "your_password";
```

**4. Start a local server**
```bash
php -S localhost:8000
```

**5. Open in browser**
```
http://localhost:8000
```

---

## Test Credentials

| Role | Login | Password |
|---|---|---|
| Visiteur | cbeau | mmdp |
| Comptable | mdupont | mmdp |

---

## Project Status

🚧 **In progress** — Core authentication complete. Expense modules in development.

---

## Author

**Roman Salamzada**  
BTS SIO — Projet GSB Appli-Frais  
2025 / 2026
