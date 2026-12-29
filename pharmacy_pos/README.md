# MediStock Pharmacy POS

Laravel 12 pharmacy point-of-sale and branch inventory SaaS foundation using MySQL, Blade, Tailwind CSS, Vite, and Spatie Laravel Permission.

## Setup

1. Copy `.env.example` to `.env`; configure the MySQL connection and `PHARMACY_NAME`, `PHARMACY_ADDRESS`, `PHARMACY_PHONE`, and `PHARMACY_LICENSE`.
2. Install dependencies and initialize the application:

   ```sh
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan pharmacy:bootstrap-admin
   npm install
   npm run build
   php artisan serve
   ```

   `pharmacy:bootstrap-admin` prompts for credentials (the password is hidden) and creates the first Super Admin on the `MAIN` branch. It refuses to create another first administrator if one already exists.

   To create a named administrator or promote an existing account, use the hidden password prompt:

   ```sh
   php artisan pharmacy:register-admin admin@example.com --name="Administrator Name"
   ```

   The password is not typed into the command or shell history. Existing accounts require an interactive confirmation before promotion.

3. Sign in at `/admin/login` or `/pos/login`. Run `npm run dev` during frontend development.

## Authentication and access

The login flow uses Laravel's session authentication, password hashing, CSRF protection, session regeneration, and throttled login attempts. Staff may request accounts at `/register`; requests are pending, assigned only the Cashier role, and require administrator approval before login. Super Admins and Branch Managers can approve requests, create staff accounts, assign permitted roles, and suspend accounts. Public registration cannot grant elevated roles.

Roles: Super Admin, Branch Manager, Pharmacist, and Cashier. Super Admins can view all branches. Other roles are scoped to their assigned active branch.

## Features

- Medicine, supplier, batch receiving, branch inventory, low-stock and expiry/quarantine panels.
- POS medicine/barcode search, cart and FEFO batch allocation; checkout locks stock rows inside a retried database transaction and blocks expired, quarantined, inactive, or insufficient stock.
- Discounts require the `apply discounts` permission (Super Admin/Branch Manager by default); due sales require a customer name or phone. The POS shows tender, change, and remaining due before checkout.
- Audited sales, prescription-image requirement for prescription medicines, cash/card/bKash/due payments, signed invoice-verification QR, and 58/80 mm thermal printing.
- Cashier opening cash, cash-in/out, and closing cash reconciliation with expected-versus-counted discrepancy.
- Role-protected admin reporting and branch-scoped staff management.

Ten clearly labelled demo medicines and nineteen sample batches are included by the local database seeder (`php artisan db:seed`) or can be seeded alone with `php artisan db:seed --class=DummyStockSeeder`. For a live pharmacy, do not seed demo stock; enter real stock through **Admin → Inventory batches**. Configure the pharmacy's actual license information before printing receipts.

## Tests

```sh
php artisan test
npm run build
```
