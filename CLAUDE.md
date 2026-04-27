# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Onatera international e-commerce platform built on **Sylius 1.14** and **Symfony 6.4** with **PHP 8.2**. The frontend uses **Vue 3**, **TypeScript**, and **Tailwind CSS 3.4**.

## Common Commands

### Development Environment (Docker + Castor)
```bash
castor app:start        # Start Docker stack
castor app:build        # Build assets (npm + composer)
castor app:init         # Initialize database with fixtures
castor app:stop         # Stop Docker stack
```

### Testing
```bash
castor tests:unit                    # Run unit tests
castor tests:integration             # Run integration tests
vendor/bin/phpunit tests/unit/Path/To/TestFile.php  # Run single test file
vendor/bin/phpunit --filter testMethodName          # Run single test method
```

### Code Quality
```bash
vendor/bin/phpstan                   # Static analysis (level 5)
vendor/bin/php-cs-fixer fix          # Fix PHP code style (PSR-12 + Symfony)
vendor/bin/twigcs templates/         # Twig linting
npm run eslint                       # JS/TS/Vue linting
npm run tsc                          # TypeScript type checking
```

### Frontend Build
```bash
npm run dev             # Development build
npm run watch           # Watch mode
npm run build           # Production build
```

### E2E Tests (Playwright)
```bash
cd tests/e2e
make install            # Install Playwright
make test               # Run e2e tests
make ui                 # Open Playwright UI
```

### Migrations
```bash
castor app:console make:migration     # Create migration
castor app:console d:m:m              # Execute migrations
castor app:console d:m:m prev         # Rollback last migration
```

### Algolia Indexation
```bash
castor app:indexation   # Full reindex: products, brands, categories, actives, content
```

## Architecture

### Source Code Structure (`src/`)

- **`App/`** - Domain-organized business logic:
  - `Shop/` - Main e-commerce domain (largest module)
    - `Domain/` - Business logic interfaces, entities, value objects, services
    - `Infra/` - Infrastructure implementations (repositories, external services)
    - `App/` - Application services (search, taxonomy, delivery)
    - `Messenger/` - Async command handlers (AMQP)
    - `Fixture/` - Data fixtures
  - `ABTesting/` - A/B testing framework
  - `Invoicing/` - Invoice management
  - `POS/` - Point of Sale integration
  - `WMS/` - Warehouse Management System

- **`UI/`** - Presentation layer:
  - `Controller/` - HTTP controllers (Admin and Shop)
  - `Form/` - Symfony form types
  - `Command/` - CLI commands
  - `TwigExtension/` - Twig filters and functions
  - `ViewModel/` - View models for templates
  - `Storyblok/` - Storyblok CMS integration
  - `Prismic/` - Prismic CMS integration

- **`Bundles/`** - Forked/customized third-party bundles:
  - `BitBagSyliusAdyenPlugin/` - Adyen payment integration
  - `SyliusGiftCardPlugin/` - Gift card functionality
  - `AdminOrderCreationPlugin/` - Admin order creation
  - `LiipImagineBundle/` - Image processing
  - `NtlmSoapClient/` - NTLM SOAP client

### Frontend (`assets/`)

Two separate webpack configurations:
- **`shop/`** - Customer-facing storefront (Vue 3, Tailwind, TypeScript)
- **`admin/`** - Back-office admin (Vue 3, SASS)

Entry points are defined in `webpack.config.js`. Shop has multiple lazy-loaded entrypoints in `assets/shop/entrypoints/`.

#### Catalyst (Web Components)

The project uses **@github/catalyst** for building TypeScript-based custom elements (web components). Catalyst components use decorators (`@controller`, `@target`, `@attr`) to define reactive custom elements.

**Note**: For new features, prefer Vue.js over Catalyst. Never use Stimulus.

Catalyst component locations:
- `assets/shop/scripts/catalyst/` - Shared shop components (100+ components)
- `assets/shop/entrypoints/*/catalyst/` - Entrypoint-specific components (checkout, product page, etc.)
- `assets/admin/catalyst/` - Admin-specific components

### Configuration

- `config/services.yaml` - Main DI configuration
- `config/routes.yaml` - Route definitions
- `config/packages/` - Bundle configurations
- `src/App/*/Config/services.yaml` - Domain-specific services

## Key Integrations

- **Algolia** - Search engine (products, brands, categories, actives)
- **Storyblok/Prismic** - Headless CMS for content pages
- **Adyen/Dalenys/PayPal** - Payment gateways
- **Zendesk** - Customer support
- **Flagception** - Feature toggles

## Testing Structure

- `tests/unit/` - Unit tests
- `tests/integration/` - Integration tests (with database)
- `tests/e2e/` - Playwright end-to-end tests
- Uses `DAMA\DoctrineTestBundle` for database transaction rollback in integration tests

## Code Standards

- **PHP**: PSR-12 + Symfony rules (php-cs-fixer)
- **Twig**: FriendsOfTwig/TwigCs with custom `OnateraTwigRuleSet`
- **JS/TS**: ESLint with Prettier
- **Git hooks**: GrumPHP validates code style, schema, and tests on commit

### CSS / Tailwind `@apply`

Un `@apply` par ligne par état (`hover:`, `active:`, `disabled:`, `data-[...]:`). Les utilitaires d'un même état restent groupés.

## Pull Requests

- Branch naming: Work on personal forks, not directly on onatera/shop_intl
- PR/commit title format: `<gitmoji> [INTL-<Identifiant Jira>] Description en français`
  - Exemple: `✨ [INTL-7110] Fichier de Paiement : définir une date d'échéance`
  - Gitmojis courants: ✨ (feature), 🐛 (bugfix), ♻️ (refactor), 💄 (UI/style)
- Commits are squashed on merge

## Code Review Format

Lors d'une review de PR, utiliser ce format :

### Méthode
1. Poster un commentaire global de synthèse sur la PR (via `gh pr review --comment`)
2. Ajouter des commentaires sur les lignes de code spécifiques (via `gh api`) quand des changements ou améliorations sont suggérés
   - Pour une ligne unique : `-f line=XX`
   - Pour une plage de lignes : `-f start_line=XX -f line=YY` (YY = dernière ligne de la plage)

### Structure du commentaire global
- **Résumé** : Description courte des changements
- **Points positifs** : Ce qui est bien fait
- **Suggestion** : Suggestions d'amélioration (non-bloquantes, qualité de code, etc.)
- **Points d'attention** : Problèmes potentiels, questions ou points bloquants
- **Verdict** : ✅ Approuvé / ⚠️ Changements demandés / ❌ Refusé
- **Blague/Citation/Rien** : Optionnel, pour détendre l'atmosphère

### Règles
- Lis tous les commentaires de la PR avant de commencer la review pour comprendre le contexte et les retours déjà faits
- Vérifier la cohérence avec les standards du projet (PSR-12, Tailwind, etc.)
- Signaler les problèmes de performance ou sécurité
- Proposer des suggestions constructives, pas juste critiquer
- Langue des commentaires : français
