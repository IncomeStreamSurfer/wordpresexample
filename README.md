# Irish Tradespeople Ireland (WordPress + Docker)

A full WordPress website for Irish tradespeople with:

- Docker-based local install
- Custom theme (`irishtrades-pro`) with a strong homepage design
- 50+ seeded pages and 8 starter articles
- Structured service, location, directory, and resource architecture
- Built-in quote form shortcode
- Core SEO setup (meta tags, schema, sitemap.xml, robots.txt)

## Quick Start

1. Start WordPress + database:

```bash
make up
```

2. Install and seed everything:

```bash
make install
```

3. Open site:

- Frontend: http://localhost:8090
- Admin: http://localhost:8090/wp-admin

## Admin Login

- Username: `admin`
- Password: `admin`

## Useful Commands

```bash
make start   # up + install
make logs    # stream WordPress logs
make down    # stop containers
make reset   # stop and delete volumes (fresh install next run)
```

## Project Structure

- `docker-compose.yml` - WordPress, MariaDB, and bootstrap services
- `setup/wp-bootstrap.sh` - installs/configures WordPress + activates theme/plugin
- `wordpress/wp-content/themes/irishtrades-pro` - custom website theme
- `wordpress/wp-content/plugins/irishtrades-suite` - content seeding, quote form, SEO tooling

## SEO Features Included

- Clean permalinks (`/%postname%/`)
- Meta description and canonical tags
- Open Graph + Twitter card tags
- JSON-LD organization/website schema (+ article schema on posts)
- XML sitemap at `/sitemap.xml`
- Robots directives including sitemap path

## Notes

- This repository seeds content automatically each time `make install` runs.
- Legal/policy pages are starter templates and should be reviewed before production use.
