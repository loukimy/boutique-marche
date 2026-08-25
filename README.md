# Doukkane — Application de gestion de boutique

Application web de gestion de supérette / boutique, développée avec PHP vanilla, MySQL/MariaDB et un frontend vanilla HTML/CSS/JS.

## Prérequis

- PHP 8.1+
- MySQL / MariaDB
- Composer (pour les tests)

## Installation

### 1. Cloner le dépôt

```bash
git clone <url-du-depot>
cd boutique-marche
```

### 2. Base de données

Créer la base de données et exécuter le schéma :

```bash
mysql -u root -p -e "CREATE DATABASE doukkane CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p doukkane < backend/database/schema.sql
mysql -u root -p doukkane < backend/database/seed.sql
```

### 3. Configuration

Modifier les identifiants de connexion dans `backend/config/autoload.php` si nécessaire. Par défaut :

| Paramètre | Valeur |
|---|---|
| Host | `127.0.0.1` |
| Port | `3306` |
| DB Name | `doukkane` |
| User | `root` |
| Password | (vide) |

### 4. Lancer le serveur PHP intégré

```bash
php -S localhost:8000 -t public/
```

L'application est accessible sur : `http://localhost:8000`

### 5. Connexion

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | admin@doukkane.ma | admin123 |
| Caissier | caissier@doukkane.ma | caissier123 |

## Tests

### Installer les dépendances

```bash
composer install
```

### Lancer les tests

```bash
vendor/bin/phpunit
```

## Structure du projet

```
boutique-marche/
├── backend/
│   ├── config/           # Autoload
│   ├── database/         # schema.sql, seed.sql
│   ├── public/           # Front controller (index.php)
│   ├── src/
│   │   ├── Controllers/  # Auth, Product, Category, Sale, Invoice, Dashboard, User, Settings
│   │   ├── Core/         # Database, Router, Request, Response, Config
│   │   ├── Helpers/      # Validator, AuditLogger, TaxCalculator
│   │   └── Middleware/   # Auth, Permission, CSRF
│   └── tests/Unit/       # PHPUnit tests
├── frontend/
│   ├── assets/css/       # variables, base, layout, components, pages
│   ├── assets/js/        # api, auth, ui
│   └── pages/            # login, dashboard, articles, categories, caisse, factures, utilisateurs, parametres
├── composer.json
├── phpunit.xml
└── README.md
```

## Permissions RBAC

| Permission | Description |
|---|---|
| `vente` | Effectuer des ventes |
| `remise` | Appliquer des remises |
| `stock_consulter` | Consulter le stock |
| `stock_modifier` | Modifier le stock |
| `articles_consulter` | Consulter les articles |
| `articles_gerer` | Gérer les articles |
| `categories_gerer` | Gérer les catégories |
| `fournisseurs_gerer` | Gérer les fournisseurs |
| `utilisateurs_gerer` | Gérer les utilisateurs |
| `parametres_gerer` | Gérer les paramètres |
| `historique_consulter` | Consulter l'historique |
| `dashboard_consulter` | Consulter le tableau de bord |
| `factures_consulter` | Consulter les factures |
| `factures_generer` | Générer des factures |

## Conventions

- Numérotation ventes : `VTE-{AAAA}-{NNNNNN}`
- Numérotation factures : `FAC-{AAAA}-{NNNNNN}`
- Devise par défaut : MAD (Dirham marocain)
- TVA par défaut : 20%
