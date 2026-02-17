# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Symfony 7.3 web application integrated with Storyblok headless CMS. PHP >=8.2 required. Uses PostgreSQL 16, Doctrine ORM, and Hotwired (Stimulus + Turbo) for frontend interactivity. Assets are managed via Symfony Asset Mapper (importmap-based, no webpack/vite).

## Common Commands

```bash
# Start dev server
symfony server:start

# Start Docker services (PostgreSQL, Mailpit)
docker compose up -d

# Install PHP dependencies
composer install

# Run tests
bin/phpunit

# Run a single test file
bin/phpunit tests/Path/To/TestFile.php

# Symfony console
bin/console

# Run database migrations
bin/console doctrine:migrations:migrate

# Generate migration from entity changes
bin/console doctrine:migrations:diff

# Clear cache
bin/console cache:clear

# Install frontend assets (importmap)
bin/console importmap:install
```

## Architecture

### Backend

- **Routing**: Attribute-based (`#[Route]`) on controllers in `src/Controller/`
- **Entities**: Doctrine ORM with PHP attribute mapping in `src/Entity/`. `Page` extends Storyblok's `ContentType`
- **Storyblok Blocks**: Content blocks live in `src/Entity/Blok/` using `#[AsBlock]` attributes (teaser, feature, grid)
- **Twig Extensions**: `src/Twig/StoryblokExtension.php` provides `storyblok_editable()` for live editing support
- **Services**: Autowiring enabled for `App\` namespace. No explicit service layer — controllers call Storyblok API directly

### Frontend

- **Templates**: Twig in `templates/`. Block templates in `templates/blocks/` are rendered via Storyblok's `render_block` filter
- **Stimulus controllers**: `assets/controllers/` — bootstrapped from `assets/bootstrap.js`
- **Turbo**: Enabled for HTML-over-the-wire navigation
- **Storyblok Bridge**: Loaded in `templates/base.html.twig` for live editing in the Storyblok visual editor

### Configuration

- Symfony config in `config/packages/` (YAML)
- Storyblok API token and base URI configured in `config/packages/storyblok.yaml` (reads from env vars)
- Database URL in `.env` (`DATABASE_URL`)
- Environment-specific overrides in `.env.dev` and `.env.test`

### Docker

- `compose.yaml`: PostgreSQL 16 with healthcheck
- `compose.override.yaml`: Exposes PostgreSQL on 5432, adds Mailpit (SMTP on 1025, UI on 8025)

## Code Style

- 4-space indentation (spaces, not tabs)
- 2-space indentation for YAML files
- UTF-8 encoding, LF line endings
