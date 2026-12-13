# PARFUMANTO — Luxury Perfume E-Commerce Website (Group 6)

A beginner-friendly PHP & MySQL luxury perfume boutique for the University ICT **Group 6** project. It uses plain HTML, CSS, JavaScript, procedural PHP (PDO), and MySQL. Product names, prices, notes, and photos are stored in the database and in `assets/images/` — they are **not** loaded from the internet.

---

## Project title

**PARFUMANTO** — ICT E-Commerce Group 6 (`ict-ecommerce-group6`)

---

## Members and roles

| Name | Role |
| :--- | :--- |
| **Zainab Abbas** | Project lead |
| Athar Imran | Group member |
| Shahzar Ali | Group member |
| Sanaullah Kakar | Group member |
| Ammara Basharat | Group member |
| Ammara Sultan | Group member |
| Pirah Qureshi | Group member |

The About page lists all seven Group 6 members and the ICT CS181, Air University, BS Embedded Systems Security, and National Cyber Security Academy credits.

---

## XAMPP location & URL

- **Folder:** `C:\xampp\htdocs\ict-ecommerce-group6`
- **Website:** http://localhost/ict-ecommerce-group6
- **phpMyAdmin:** http://localhost/phpmyadmin (database `group6_store`)

---

## XAMPP setup

This package uses `group6_store`. It leaves older databases such as
`group6_Perfumestore` alone. Existing accounts and orders in those databases
are not transferred to this demo database.

1. Copy the project folder into XAMPP so the path is `C:\xampp\htdocs\ict-ecommerce-group6`.
2. Open the **XAMPP Control Panel** and click **Start** on **Apache** and **MySQL**.
3. Import the database:
   - Open http://localhost/phpmyadmin
   - Click **Import**
   - Choose `database.sql` from this project and click **Go**
   - This creates `group6_store` with 13 tables and demo data. Select it in the sidebar and confirm that `products` contains 12 rows and `wishlist` is listed.
   - You can import `database.sql` again. It creates missing tables and preserves existing rows. Demo rows are added only when the store tables are empty.
4. Open `includes/db_connect.php` and confirm:
   - host `localhost`
   - user `root`
   - password empty (`''`)
   - database `group6_store`
5. Open http://localhost/ict-ecommerce-group6

### Update an existing Group 6 install

Import this version of `database.sql` once before opening the updated website.
It adds the password recovery table and replaces the retired demo product
with Amber No. 6 at the same product ID. If your existing database has all
store tables except `password_recovery`, the app can add just that table on
the first visit with XAMPP's default database user. If your database account
cannot create tables, select `group6_store` in phpMyAdmin and import
`setup/add-password-recovery.sql` using a database administrator account. Existing order rows and saved purchase
prices are preserved. Old order screens that look up that product ID display
the new catalog name.

### Admin catalog and inventory

Sign in as the demo administrator. Open **Admin → Products & Categories**,
search the catalog for a product, and click **Edit**. Change **Perfume Name**
and **Price (USD)**, then click **Save Changes**. The catalog also supports
quick stock updates, search by product or brand, category and inventory
filters, and featured-product selection. Use **Rename** beside a category
to update its name without changing assigned products. The dashboard links
directly to low-stock products (1–5 units) and out-of-stock items.

### Password recovery on localhost

Sign in and open **My Account → Password recovery code**. Confirm your
current password, then save the one-time code somewhere private. Use **Forgot
password?** on Sign In to enter your email, code and new password. This local
installation uses a saved code and does not need an email service. Resetting
your password uses up the code and signs out older sessions.

### Course submission

The application uses the root `database.sql` for local setup. Include the same
file at `database/database.sql` in the submission package. Keep the project
folder named `ict-ecommerce-group6`.

### Optional reset on your own laptop

If you want an empty Group 6 demo, export any data you need first. Run
`setup/reset_group6_store.sql` in phpMyAdmin, then import the included
`database.sql`. The reset permanently deletes only `group6_store`, including
its users and orders. For a normal install, use `database.sql` alone.

### Test logins

| Role | Email | Password |
| :--- | :--- | :--- |
| Admin | `admin@parfumanto.com` | `Admin@123` |
| Customer | `claire@parfumanto.com` | `Customer@123` |
| Customer | `julian@parfumanto.com` | `Customer@123` |

---

## How products work (no internet API)

Each perfume is a row in the `products` table. The `image` column is a **local file path**, for example:

`assets/images/product-coco-mademoiselle.jpg`

Those files sit in `assets/images/`. To add or change a perfume later:

1. Put the photo in `assets/images/`
2. Update the row in Admin → Products or phpMyAdmin. Update the SQL seed separately if future installations should use the new photo.

`api.php` is only a small PHP file on *this* website. It reads the cart, search box, wishlist, and newsletter from MySQL/session. It does **not** fetch products from outside.

---

## Storefront screenshots

![Home](assets/screenshots/home.jpg)

![Shop](assets/screenshots/shop.png)

![Journal](assets/screenshots/journal.jpg)

---

## Folder structure

```text
ict-ecommerce-group6/
├── index.php, about.php, shop.php, product.php, journal.php, post.php
├── contact.php, cart.php, checkout.php, order_confirmation.php
├── orders.php, order_tracking.php, account.php, wishlist.php
├── login.php, register.php, logout.php, api.php
├── privacy.php, terms.php, 404.php
├── includes/
│   ├── db_connect.php
│   ├── functions.php
│   ├── header.php
│   └── footer.php
├── admin/
├── css/style.css
├── js/main.js, js/cart.js, js/validation.js
├── assets/images/          (perfume photos used by the shop)
├── assets/screenshots/     (README pictures)
├── products/               (original photos you downloaded)
├── report/report.md
├── database.sql
├── setup/reset_group6_store.sql
├── er_diagram.md
└── README.md
```
