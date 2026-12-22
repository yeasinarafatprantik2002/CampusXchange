# CampusXchange

CampusXchange is a role-based student marketplace built with PHP-rendered
views, CSS, vanilla JavaScript, and MySQL. The project uses embedded PHP/HTML
views; it does not require standalone `.html` pages.

## Requirements

- PHP 7.4+ with PDO, PDO MySQL, Fileinfo, and file uploads enabled.
- MySQL with InnoDB and JSON column support.
- Apache with `.htaccess` support for the upload-directory protection.

## Setup

1. Start Apache and MySQL in XAMPP.
2. Import `campusxchange.sql` into a fresh MySQL installation using phpMyAdmin.
3. Optionally import `campusxchange_seed.sql` to add linked demo records to
   every table, including 20 additional active listings with local SVG
   illustrations. Reimporting the updated seed adds these records to an
   existing seeded database.
4. Copy the project into XAMPP's `htdocs` directory.
5. Configure database environment variables if your local credentials differ.
6. Set the administrator and moderator registration keys before registering
   those roles.
7. Open `http://localhost/<project-folder>/index.php`.

The seed file is for local testing only. Its demo accounts all use the password
`CampusDemo123!`:

- Buyer: `alex.buyer@demo.campus.edu`
- Seller: `jordan.seller@demo.campus.edu`
- Seller: `riley.seller@demo.campus.edu`
- Moderator: `morgan.moderator@demo.campus.edu`
- Admin: `casey.admin@demo.campus.edu`

The seed also includes a suspended buyer for admin moderation testing. Do not
use these accounts in a production database.

The schema script creates the `campusxchange` database and its tables. For an
existing database, back it up and apply the schema changes with a migration
before using this version; `CREATE TABLE IF NOT EXISTS` does not alter older
tables.

The default database connection uses:

- Host: `127.0.0.1`
- User: `root`
- Password: empty
- Database: `campusxchange`

Override these values with `CAMPUS_DB_HOST`, `CAMPUS_DB_USER`,
`CAMPUS_DB_PASSWORD`, and `CAMPUS_DB_NAME`.

Required authorization keys for registering privileged roles:

- `CAMPUS_ADMIN_REGISTRATION_KEY`
- `CAMPUS_MODERATOR_AUTH_CODE`

## Project Structure

- `lib/db.php` creates configured PDO connections.
- `buyers/model/`, `sellers/model/`, `moderators/model/`, and `admin/model/`
  each contain a self-contained PDO model for that role. The models use the
  shared `users` table while keeping role registration and authentication
  logic in their respective role folders.
- `lib/registration_validation.php` contains shared registration validation.
- `lib/form_validation.php` carries server validation errors back to the form;
  JavaScript and PHP messages render beneath their inputs in red.
- `home/style/theme.css` provides the shared visual theme across the homepage
  and role-based views.
- `<role>/controller/` contains role registration handlers.
- `<role>/view/` contains PHP role views with embedded HTML.
- `home/controller/login.php` selects the role model for authentication and starts sessions.

Buyers can manage their student ID profile, browse and report listings, message
sellers, and place database-backed orders. Sellers create listings that require
moderator approval. Administrators manage account status and platform settings.
The browser cart is temporary and is not trusted for listing prices, stock, or
checkout totals.
