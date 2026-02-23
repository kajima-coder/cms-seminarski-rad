# CMS - Content Management System

Seminarski rad - Back-End Developer

## Opis projekta

Jednostavan CMS (Content Management System) razvijen u Laravel 12 frameworku. Projekt omogućava upravljanje korisnicima, ulogama, stranicama i navigacijom putem admin panela.

## Tehnologije

- **Laravel 12.11.2** (PHP Framework)
- **PHP 8.2.12**
- **MySQL** (Baza podataka)
- **Bootstrap 5** (Frontend CSS framework)
- **Vite** (Asset bundler)

## Funkcionalnosti

### 1. Autentifikacija
- Login/Logout sistem
- Session-based autentifikacija
- Password hashing (Bcrypt)

### 2. Upravljanje ulogama (Roles)
- CRUD operacije
- Polja: Name, Slug

### 3. Upravljanje korisnicima (Users)
- CRUD operacije
- Polja: Name, Email, Password, Role
- Relacija: User belongsTo Role

### 4. Upravljanje stranicama (Pages)
- CRUD operacije
- Polja: Title, Content, Image
- Upload fotografija

### 5. Upravljanje navigacijom (Navigation)
- CRUD operacije
- Polja: Label, Page, Order
- Relacija: NavigationItem belongsTo Page

## Struktura baze podataka

- `roles` - Uloge korisnika
- `users` - Korisnici CMS-a
- `pages` - Stranice s sadržajem
- `navigation_items` - Elementi navigacijskog izbornika

## Instalacija

### Preduvjeti
- PHP >= 8.2
- Composer
- MySQL
- Node.js & NPM

### Koraci instalacije

1. **Kloniraj repozitorij:**
```bash
git clone https://github.com/kajima-coder/cms-seminarski-rad.git
cd cms-seminarski-rad
```

2. **Instaliraj dependencies:**
```bash
composer install
npm install
```

3. **Kreiraj .env datoteku:**
```bash
cp .env.example .env
```

4. **Generiraj application key:**
```bash
php artisan key:generate
```

5. **Konfiguriraj bazu podataka u .env:**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cms_db
DB_USERNAME=root
DB_PASSWORD=
```

6. **Pokreni migracije i seedere:**
```bash
php artisan migrate --seed
```

7. **Kreiraj storage link:**
```bash
php artisan storage:link
```

8. **Build frontend assets:**
```bash
npm run build
```

9. **Pokreni development server:**
```bash
php artisan serve
```

10. **Otvori browser:**
```
http://127.0.0.1:8000
```

## Login kredencijali

**Admin korisnik:**
- Email: `admin@admin.com`
- Password: `password`

## Autor

Antonio Bjeljac
Seminarski rad - Back-End Developer
Algebra učilište, 2026