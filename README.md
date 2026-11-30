# Fare Allocation System for Nairobi Matatu Saccos

A web-based system that splits every matatu fare between the vehicle owner and the Sacco, records
each split in a ledger that cannot be edited, and tracks the settlement of the Sacco's fees.
Passengers pay the owner's Pochi la Biashara number as they do today. In this prototype the
M-Pesa payment messages are **simulated**.

This is an Information Systems project prototype, built with Laravel (PHP) and MySQL.

## What the system does

- **Three roles:** Sacco administrator, vehicle owner and crew, each with their own screens.
- **Fee rules:** a fee per passenger, a percentage of each payment, or a daily target, for the
  whole Sacco or for one vehicle. Rules can be ended, and the page shows which rule is in force.
- **Payment processing:** reads a payment confirmation message (code, amount and time only),
  rejects duplicates, splits the payment, and saves it in a permanent ledger.
- **Held messages:** unreadable messages, unregistered Pochi numbers and payments with no fee rule
  wait for the administrator instead of being guessed.
- **Statements and settlements:** fee statements per period, owner-reported settlements that the
  administrator confirms, and overdue flags.
- **Vehicle payment card:** a printable card with a QR code holding the vehicle's Pochi number.
- **Home page** for visitors and responsive pages for phone and laptop screens.

## Requirements

- PHP 8.2 or newer
- Composer
- MySQL (XAMPP is fine)
- Git
- An internet connection when using the system in a browser (Bootstrap, icons, fonts and the QR
  script are loaded from CDNs)

Node.js is **not** needed.

## Setup (from GitHub)

1. **Get the code**
   ```
   git clone https://github.com/Wxngariii/matatu-fare-allocation-.git
   cd matatu-fare-allocation
   ```

2. **Install the PHP packages**
   ```
   composer install
   ```

3. **Create the settings file and the app key**
   ```
   cp .env.example .env
   php artisan key:generate
   ```

4. **Start MySQL and create an empty database.** With XAMPP, open the XAMPP manager, start
   **MySQL**, then open `http://localhost/phpmyadmin` and create a database named
   `matatu_fare_allocation`.

5. **Tell the app about the database.** Open `.env` and set:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=matatu_fare_allocation
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   (XAMPP's MySQL has the user `root` with an empty password by default. Use your own values if
   yours are different.)

6. **Create the tables and the starting login**
   ```
   php artisan migrate --seed
   ```

7. **Run the system**
   ```
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in a browser. Press `Ctrl + C` in the Terminal to stop it.

## Setup with the ready-made database (optional)

The file `database/matatu_fare_allocation.sql` is an export of the database with sample data
(owners, vehicles, fee rules, payments, statements and settlements). To use it instead of
steps 6:

1. Complete steps 1 to 5 above.
2. In phpMyAdmin, select the `matatu_fare_allocation` database, click **Import**, choose
   `database/matatu_fare_allocation.sql` and click **Import**.
3. Run `php artisan serve` (step 7).

## Logging in

| Role | Email | Password |
| --- | --- | --- |
| Sacco administrator | admin@sacco.test | password |
| Vehicle owner | owner1@test.com | Owner1@test |
| Crew | crew1@test.com | crew1@test.com |

The administrator account is created by `php artisan migrate --seed`. The owner and crew accounts
are in the sample database file, or can be created by the administrator from the **People** menu.
**Change these passwords before using the system with real data.**

## A quick tour

1. Log in as the administrator.
2. **People** menu: register an owner, then a vehicle (with its Pochi la Biashara number), then crew.
3. **Money, then Fee rules**: add a rule, for example KES 10 per passenger.
4. **Money, then Payments**: create sample payments for a vehicle, or paste a message such as
   `QGH7X8Y2KL Confirmed. You have received Ksh50.00 from SAMPLE PASSENGER on 27/11/26 at 8:15 AM.`
   with the vehicle's Pochi number.
5. **Money, then Ledger**: see each payment split between the owner and the Sacco.
6. **Money, then Statements**: generate statements. Log in as an owner to record a settlement,
   then log back in as the administrator to confirm it under **Settlements**.
7. **People, then Vehicles, then Payment card**: open the printable card with the QR code.

## Running the automated tests

```
php artisan test
```

The tests use a temporary in-memory database (SQLite), so they never touch your MySQL data.
Check that `phpunit.xml` contains `DB_CONNECTION` = `sqlite` and `DB_DATABASE` = `:memory:`, and that
PHP has SQLite support (`php -m | grep -i sqlite`).

## Project structure

| Folder | What it holds |
| --- | --- |
| `app/Models` | The data classes (Sacco, Vehicle, Transaction, FeeRule and so on) |
| `app/FeeRules` | The fee rule classes (per passenger, percentage, daily target) |
| `app/Services` | The payment parser, payment processor and statement generator |
| `app/Http/Controllers` | The logic behind each page |
| `app/Http/Middleware` | The role check |
| `database/migrations` | The table definitions |
| `database/seeders` | The starting Sacco and administrator |
| `resources/views` | The pages (Blade templates) |
| `routes/web.php` | The web addresses |
| `tests` | The automated tests |

## Notes and limits

- Payments are **simulated**. The system is not connected to M-Pesa.
- The system records what is owed. It does not move money.
- The QR code on the payment card holds the Pochi number and plate number as text.
- Held messages are shared by all Saccos, so this prototype is meant for one Sacco.
- Never upload the `.env` file to GitHub. It is already ignored by Git.
