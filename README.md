# BarberPro

BarberPro është një sistem PHP për rezervimin e takimeve në një berbereshop. Përfshin faqe publike, rezervime online, orare të disponueshme dhe panel administrimi.

## Teknologjitë

- PHP 8+
- MariaDB/MySQL
- HTML5 dhe CSS3
- JavaScript
- Bootstrap 5
- PDO

## Instalimi lokal

1. Instalo XAMPP ose një mjedis ekuivalent me PHP dhe MariaDB.
2. Vendos projektin në folderin `htdocs` ose nis serverin PHP.
3. Importo skedarin `sql/database.sql` në MySQL.
4. Kopjo `.env.example` si `.env` dhe rregullo të dhënat e databazës.
5. Hap projektin në shfletues.

```powershell
php -S 127.0.0.1:8080
```

Hyrja: `http://127.0.0.1:8080/index.php`

## Paneli administrator

Hyrja: `http://127.0.0.1:8080/admin/login.php`

Përdoruesi fillestar:
- Përdoruesi: `admin`
- Fjalëkalimi: `admin123`

Ndrysho fjalëkalimin e administratorit menjëherë pas publikimit.

## Konfigurimi i databazës

Shembull i `.env`:

```env
DB_HOST=localhost
DB_NAME=barber_shop
DB_USER=root
DB_PASS=
```

Mos publikoni `.env` në GitHub.

## Struktura

- `index.php`, `services.php`, `book.php` - faqet publike
- `actions/` - procesimi i formularëve
- `api/` - oraret e disponueshme
- `admin/` - paneli i administratorit
- `includes/` - përbërës dhe funksione të përbashkëta
- `config/` - konfigurimi i databazës
- `assets/` - CSS dhe JavaScript
- `sql/` - struktura dhe të dhënat fillestare
