# Arcade - HTML5 / Web Game Portal CMS

Arcade is a lightweight CMS for HTML5 games. It is based on CloudArcade CMS and runs on PHP 7 or newer (including PHP 8+).

## Features

- Standalone game portal CMS, no framework needed.
- PHP 7+ and PHP 8+ support.
- HTML5 game management.
- Categories, tags, users and comments.
- Themes and plugins.
- Midnight Arcade public theme (responsive, mobile-first).
- Technical SEO: clean canonical URLs, robots.txt, sitemap.xml, Open Graph, Twitter cards and JSON-LD.
- Apache `.htaccess` support for pretty URLs and security.

## Requirements

- PHP 7.0 or newer.
- MySQL or MariaDB.
- Apache with mod_rewrite (recommended).
- PHP extensions: PDO, mysqli, GD, cURL, mbstring.

## Install

1. Upload the project files to your web server.
2. Create a database.
3. Open `install.php` in your browser and follow the setup steps.
4. Remove or secure `install.php` after installation.
5. Set folder permissions if needed (see `includes/commons.php` messages).

## Configuration

- `config.php` loads the database connection and debug setting.
- `connect.php` holds database credentials. See `connect-sample.php`.
- Set `CLOUDARCADE_DEBUG=1` in the environment to show errors during development.

## SEO

- Public pages use canonical URLs and indexable metadata.
- Search, login, register, user profiles, splash and 404 pages use `noindex, follow`.
- `/robots.txt` and `/sitemap.xml` are served dynamically by `.htaccess`.
- Game pages include `VideoGame` and `BreadcrumbList` structured data.

## Credits

- Original CloudArcade CMS by marcodeplay: https://github.com/marcocodeplay/CloudArcade
- This repository is maintained as `J0L30/Arcade`.
- Bundled libraries include Bootstrap and HTML Purifier. See their own licenses.

## License

This project is licensed under the GNU General Public License v3.0. See the `LICENSE` file for the full text.