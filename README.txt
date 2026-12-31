MiniShop - Sanabel Bakery
Online bakery shop built with PHP and MySQL

TEAM MEMBERS
1. Name: Rama Jaradat     ID:
2. Name: Bayan Wardat     ID:

HOW TO RUN ON XAMPP
1. Copy the project folder into C:\xampp\htdocs and name it "minishop".
2. Open XAMPP and start Apache and MySQL.
3. Import the database (below), then open http://localhost/minishop/

HOW TO IMPORT THE DATABASE
1. Open http://localhost/phpmyadmin
2. Click "Import", choose database.sql, then click the import button.
3. To import it again, delete the "minishop" database first.

The connection settings are in includes/db.php (XAMPP default: user root, no password).

LOGIN FOR TESTING
Admin:    admin@sanabel.example / admin123
Customer: sara@example.com / customer123

FILES
*.php           storefront pages (product.php is the product details page)
admin/          admin pages: products, orders, messages (admin login only)
includes/       database connection, shared functions, header and footer
css/style.css   our own styles
js/script.js    JavaScript and jQuery code
database.sql    database tables and sample data
images/         photos (sources are in images/credits.txt)

NOTES
- PHP with PDO and MySQL. The cart is saved in the session. Front end: Bootstrap 5, jQuery and
  JavaScript (js/script.js). Bootstrap and jQuery load from a CDN (needs internet).
- AI help: the first version of the pages and database.sql, and the PHP code, were written with Claude.
