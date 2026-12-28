# Liliana's Trade

Website to manage collections of Magic cards. Symfony and PostgreSQL.

> [lilianastrade.julsql.fr](https://lilianastrade.julsql.fr)

<p align="center">
  <img src="docs/screenshots/home.jpg" alt="Home page" width="49%">
  <img src="docs/screenshots/card.png" alt="Card details" width="49%">
</p>

## Features

- Card collections and decks per user
- Ownership rules enforced by Symfony voters
- Administration back office

## Getting started

### Prerequisites

Docker with Docker Compose.

### Installation

```bash
git clone git@github.com:julsql/lilianastrade.git
cd lilianastrade
```

Then create `.env` (see [Configuration](#configuration)).

### Run

```bash
docker compose up --build   # http://localhost:8005
```

On startup the schema is synced and the fixtures are loaded if the `user` table is empty.

Development accounts are created by the fixtures in [`src/DataFixtures`](src/DataFixtures).

## Configuration

```dotenv
APP_ENV=dev
APP_SECRET=change-me
POSTGRES_PASSWORD=change-me
```

## Tests

Outside Docker: PHP 8.5 (`pdo_pgsql`, `intl`, `zip`, `apcu`) and Composer.

```bash
composer install
# user and password: the ones of DATABASE_URL in phpunit.xml.dist
docker run -d --rm --name lilianastrade-testdb -p 5432:5432 \
    -e POSTGRES_USER='<user>' -e POSTGRES_PASSWORD='<password>' -e POSTGRES_DB=app_test postgres:18-alpine
vendor/bin/phpunit
```

## Deployment

A push to `main` runs the tests, pushes the image to GHCR and **redeploys production** on k3s
(manifests in [`k3s-manifests`](https://github.com/julsql/k3s-manifests)). A major PostgreSQL upgrade
needs a dump and restore **before** merging.

Procedure: [docs/upgrading-postgresql.md](docs/upgrading-postgresql.md).
