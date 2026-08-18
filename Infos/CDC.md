# Cahier des Charges — Application de Gestion de Boutique / Supérette

> **Projet :** Gestion de boutique / Supérette
> **Version :** 2.0 consolidée
> **Type :** Application web
> **Frontend :** HTML5 / CSS3 / JavaScript Vanilla
> **Backend :** PHP Vanilla
> **Base de données :** MySQL / MariaDB
> **Architecture :** Client → API REST → Base de données

---

## 1. Présentation du projet

Le projet consiste à concevoir et développer une **application web de gestion de boutique ou de supérette**.

L'application permettra de centraliser les principales opérations quotidiennes d'une boutique :

- Gestion des articles et catégories ;
- Gestion des stocks (entrées, sorties, retours, inventaire) ;
- Ventes depuis une interface de caisse optimisée ;
- Facturation conforme (numérotation séquentielle, TVA) ;
- Suivi des retours et annulations ;
- Tableau de bord et statistiques ;
- Gestion des utilisateurs et permissions (RBAC) ;
- Historique des opérations importantes.

**Objectif :** remplacer une gestion manuelle ou dispersée par un système **simple, rapide, fiable et accessible** depuis un navigateur web, suffisamment modulaire pour évoluer (multi-boutique, mobile, comptabilité avancée).

---

## 2. Glossaire

| Terme | Définition |
|---|---|
| SKU | Référence unique d'un article (Stock Keeping Unit) |
| Panier | Liste temporaire d'articles avant validation d'une vente |
| Mouvement de stock | Toute opération modifiant la quantité disponible d'un article |
| Seuil d'alerte | Quantité minimale déclenchant une alerte de réapprovisionnement |
| Écart d'inventaire | Différence entre stock théorique et stock physique constaté |
| RBAC | Role-Based Access Control, contrôle d'accès basé sur les rôles |
| Avoir | Document comptable émis lors d'un retour, réduisant la facture d'origine |
| TVA | Taxe sur la Valeur Ajoutée, appliquée par ligne de vente |
| TTC | Toutes Taxes Comprises (HT + TVA) |
| HT | Hors Taxes |

---

## 3. Objectifs

L'application devra permettre de :

- Gérer le catalogue des articles avec catégories et fournisseurs ;
- Suivre les entrées, sorties et **retours** de stock ;
- Réaliser les ventes depuis une interface de caisse rapide ;
- Générer et consulter les factures conformes (numérotation séquentielle, TVA par ligne) ;
- Traiter les retours totaux et partiels avec génération d'avoir ;
- Suivre les ventes et les stocks en temps réel ;
- Disposer d'un tableau de bord synthétique ;
- Gérer les utilisateurs et leurs droits d'accès (RBAC) ;
- Conserver un historique des opérations importantes ;
- Identifier les produits en stock faible ou rupture.

---

## 4. Exigences non fonctionnelles

| Catégorie | Exigence |
|---|---|
| Performance | Temps de réponse < 300 ms pour une recherche article, < 1 s pour la validation d'une vente |
| Disponibilité | Application utilisable en continu pendant les heures d'ouverture, tolérance de panne minimale sur le module Caisse |
| Compatibilité | Chrome, Firefox, Edge (2 dernières versions) ; résolution desktop et tablette (≥ 1024px) |
| Volumétrie cible | Jusqu'à 10 000 articles, 50 000 ventes/an sans dégradation notable |
| Sauvegarde | Sauvegarde quotidienne de la base de données (Priorité 2) |
| Accessibilité | Contrastes suffisants, formulaires navigables au clavier (interface caisse) |
| Maintenabilité | Code découpé par module, conventions de nommage documentées, README d'installation |

---

## 5. Architecture générale

### 5.1 Vue d'ensemble

```mermaid
flowchart TD
    U[Utilisateur] --> F[Frontend HTML/CSS/Vanilla JS]
    F -->|HTTP / API REST JSON| B[Backend PHP]
    B --> AUTH[Authentification]
    B --> ART[Gestion des articles]
    B --> STK[Gestion du stock]
    B --> VNT[Gestion des ventes]
    B --> FCT[Facturation]
    B --> RET[Gestion des retours]
    B --> DSH[Tableau de bord]
    B --> DB[(MySQL / MariaDB)]
```

### 5.2 Environnements

| Environnement | Usage |
|---|---|
| Développement (local) | Développement et tests unitaires, données factices |
| Recette / staging | Tests fonctionnels avant mise en production, jeu de données proche du réel |
| Production | Environnement final utilisé par la boutique |

---

## 6. Gestion des utilisateurs

Deux interfaces principales, avec possibilité d'étendre le modèle RBAC au-delà de Admin/Caissier (Gérant, Comptable, etc.).

### 6.1 Interface Administrateur

- Gérer les utilisateurs (CRUD + désactivation) ;
- Ajouter, modifier, désactiver des articles ;
- Gérer les catégories et fournisseurs ;
- Consulter et modifier le stock ;
- Réaliser les inventaires ;
- Consulter toutes les ventes, factures, retours ;
- Consulter les statistiques et l'historique ;
- Configurer les paramètres de la boutique (TVA, devise, numérotation) ;
- **Effectuer des ventes en caisse** (selon CDC §14, « Caisse : Oui » pour Admin).

### 6.2 Interface Utilisateur / Caissier

- Consulter les articles disponibles ;
- Rechercher un article (nom, référence, code-barres) ;
- Effectuer une vente (panier, paiement, facturation) ;
- **Initier une demande de retour** (selon permission RBAC) ;
- Consulter ses propres ventes et factures ;
- Consulter le stock (lecture seule).

> L'utilisateur ne peut pas modifier les paramètres sensibles de l'application.

---

## 7. Module Articles

### 7.1 Informations principales d'un article

| Champ | Description | Contrainte |
|---|---|---|
| Référence / SKU | Code interne unique | UNIQUE, NOT NULL |
| Code-barres | Code produit | UNIQUE (si renseigné), index pour recherche < 300 ms |
| Désignation | Nom de l'article | NOT NULL |
| Catégorie | Catégorie associée | FK → categories |
| Fournisseur | Fournisseur associé | FK → suppliers (nullable) |
| Description | Description détaillée | TEXT |
| Prix d'achat (HT) | Prix d'achat unitaire | DECIMAL(10,2) |
| Prix de vente (HT) | Prix de vente unitaire | DECIMAL(10,2) |
| Taux de TVA | Taux applicable | DECIMAL(5,2), défaut 20% |
| Quantité en stock | Stock actuel | INT, CHECK ≥ 0 |
| Seuil d'alerte | Niveau minimum avant alerte | INT, défaut 5 |
| Unité de mesure | Pièce, kg, litre, etc. | VARCHAR(20) |
| Image | Photo du produit (upload + miniature) | VARCHAR(255), nullable |
| Statut | Actif / Inactif | BOOLEAN |
| Date création | Horodatage création | DATETIME |
| Date modification | Dernière modification | DATETIME, AUTO-UPDATE |

### 7.2 Fonctionnalités

- Ajouter, modifier, désactiver un article
- Rechercher et filtrer les articles (nom, référence, code-barres, catégorie, statut)
- Consulter la fiche détaillée d'un article
- Classer par catégorie
- Détecter les articles en stock faible (alerte dashboard)

---

## 8. Module Caisse

### 8.1 Processus de vente

```mermaid
flowchart LR
    A[Rechercher / sélectionner un article] --> B[Ajouter au panier]
    B --> C[Modifier quantité]
    C --> D[Consulter sous-total]
    D --> E[Appliquer remise si autorisé]
    E --> F[Calculer montant total TTC]
    F --> G[Sélectionner mode de paiement]
    G --> H[Enregistrer la vente]
    H --> I[Générer la facture]
```

### 8.2 Modes de paiement

- Espèces
- Carte bancaire
- Paiement mobile
- Autres moyens configurables

### 8.3 Validation transactionnelle

```mermaid
flowchart TD
    V[Vente validée] --> S1[Création de la vente]
    S1 --> S2[Création des lignes de vente]
    S2 --> S3[Déduction du stock]
    S3 --> S4[Génération de la facture numérotée]
    S4 --> S5[Écriture dans audit_logs]
```

>[!warning]  **Règle importante**
> L'ensemble de l'opération doit être **transactionnel** (rollback complet en cas d'échec) afin d'éviter qu'une vente soit enregistrée sans mise à jour correcte du stock ou sans facture associée.

### 8.4 Retours et annulations

- Un retour peut être **total ou partiel** (par ligne de vente) ;
- Un retour réintègre automatiquement la quantité au stock (mouvement de type « retour ») ;
- Un retour génère un **avoir** ou une **facture rectificative** ;
- Seul un Administrateur (ou un caissier avec **permission explicite** via RBAC) peut valider un retour au-delà d'un délai/montant configurable ;
- Le contrôle de la quantité maximale retournable se fait **par ligne de vente** (table `return_items.sale_item_id`).

---

## 9. Module Gestion de stock

### 9.1 Opérations principales

- Entrée de stock (réapprovisionnement fournisseur)
- Sortie de stock (hors vente, motif requis)
- **Retour** client
- Ajustement de stock (inventaire)
- Consultation des mouvements et du stock actuel
- Détection des stocks faibles

### 9.2 Exemple de mouvement

```mermaid
flowchart LR
    A[Stock initial: 50] --> B[Vente: -3]
    B --> C[Vente: -5]
    C --> D[Entrée fournisseur: +20]
    D --> E[Stock actuel: 62]
```

Chaque mouvement est enregistré dans `stock_movements` avec type, quantité, référence de l'opération liée (vente, retour, inventaire) et utilisateur responsable.

### 9.3 Inventaire

Comparaison entre :
- Quantité théorique (stock logiciel)
- Quantité réellement constatée (comptage physique)
- Écart (calculé automatiquement)
- Justification éventuelle

La validation d'un inventaire génère automatiquement des mouvements d'ajustement de stock.

---

## 10. Module Facturation

### 10.1 Contenu de la facture

| Champ | Description |
|---|---|
| Numéro de facture | Séquentiel et non modifiable (conforme aux usages comptables) |
| Type | `facture`, `avoir`, `rectificative` |
| Date et heure | Date d'émission |
| Informations boutique | Raison sociale, ICE si applicable |
| Utilisateur / caissier | Personne ayant effectué la vente |
| Articles | Liste avec désignation, quantités, prix unitaires HT |
| TVA par ligne | Taux et montant de TVA pour chaque ligne |
| Remises | Éventuelles remises appliquées |
| Totaux | Montant total HT, TVA, TTC |
| Mode de paiement | Espèces, carte, mobile, autre |

### 10.2 Actions possibles

- Consultation (liste + détail)
- Impression (y compris ticket format imprimante thermique, Priorité 2)
- Export PDF
- Génération d'un **avoir** en cas de retour (lié à `returns.id`)

---

## 11. Module Retours / Annulations

### 11.1 Règles

- Un retour est toujours lié à une facture d'origine ;
- Le retour peut être **total** (toutes les lignes) ou **partiel** (sélection de lignes et quantités) ;
- La quantité retournée par ligne ne peut pas dépasser la quantité initialement vendue moins les retours déjà traités ;
- Un retour génère un mouvement de stock de type `retour` qui réincrémente le stock ;
- Un retour génère un **avoir** (facture de type `avoir` dans `invoices`) ;
- La validation d'un retour au-delà d'un seuil configurable nécessite une **permission explicite** ou une validation admin.

### 11.2 Processus

```mermaid
flowchart TD
    A[Rechercher facture d'origine] --> B{Facture trouvée ?}
    B -- Non --> C[Message erreur]
    B -- Oui --> D[Sélectionner lignes et quantités]
    D --> E{Contrôle : qty retournée ≤ qty vendue ?}
    E -- Non --> F[Erreur : quantité max dépassée]
    E -- Oui --> G[Calculer montant du retour]
    G --> H{Permission suffisante ?}
    H -- Non --> I[Demande validation admin]
    H -- Oui --> J[Créer retour]
    J --> K[Créer mouvement stock RETOUR]
    K --> L[Générer avoir / facture rectificative]
    L --> M[Journaliser dans audit_logs]
```

---

## 12. Tableau de bord

### 12.1 Indicateurs principaux

- Chiffre d'affaires du jour / de la période (HT et TTC)
- Nombre de ventes
- Panier moyen
- Nombre d'articles
- Valeur du stock
- Produits en rupture / sous seuil d'alerte

### 12.2 Statistiques

- Évolution des ventes (courbe 30 jours)
- Ventes par période
- Produits et catégories les plus vendus
- Répartition des moyens de paiement
- Évolution du stock
- **Taux de retours**

---

## 13. Gestion des catégories

Exemples : Boissons, Alimentation, Produits laitiers, Hygiène, Entretien, Épicerie, Fruits et légumes, Confiserie, Autres.

L'administrateur peut créer, modifier, désactiver une catégorie et consulter les articles associés.

---

## 14. Gestion des fournisseurs

Un fournisseur possède : nom, téléphone, adresse, email, informations complémentaires, statut.

Permet d'associer les entrées de stock à un fournisseur et, en Priorité 2, de suivre un historique d'achats par fournisseur.

---

## 15. Gestion des permissions (RBAC)

### 15.1 Matrice des permissions

| Fonctionnalité | Administrateur | Caissier |
|---|---|---|
| Dashboard | Oui | Limité (stats personnelles) |
| Articles | Gérer (CRUD) | Consultation seule |
| Catégories | Gérer | Non |
| Fournisseurs | Gérer | Non |
| Caisse | Oui | Oui |
| Retours | Oui | Selon permission RBAC |
| Remises | Oui | Selon permission RBAC |
| Stock | Gérer | Consultation seule |
| Inventaire | Gérer | Non |
| Factures | Gérer + Consulter | Consulter + Générer |
| Utilisateurs | Gérer | Non |
| Paramètres (TVA, numérotation...) | Gérer | Non |
| Historique | Oui | Limité (ses propres actions) |

### 15.2 Modèle RBAC

Le système utilise trois tables pour gérer les permissions :

- **`roles`** — Les profils (Administrateur, Caissier, et extensible)
- **`permissions`** — Les actions possibles (clé + description)
- **`role_permissions`** — Matrice rôles ↔ permissions

Permissions prédéfinies :

| Clé | Description |
|---|---|
| `vente` | Effectuer des ventes en caisse |
| `retour` | Traiter les retours clients |
| `remise` | Appliquer des remises sur les ventes |
| `stock_consulter` | Consulter les niveaux de stock |
| `stock_modifier` | Modifier les stocks (entrées, sorties, ajustements) |
| `inventaire` | Réaliser et valider les inventaires |
| `articles_consulter` | Consulter les fiches articles |
| `articles_gerer` | Ajouter, modifier, désactiver des articles |
| `categories_gerer` | Gérer les catégories |
| `fournisseurs_gerer` | Gérer les fournisseurs |
| `utilisateurs_gerer` | Gérer les utilisateurs |
| `parametres_gerer` | Configurer les paramètres de l'application |
| `historique_consulter` | Consulter l'historique / audit |
| `dashboard_consulter` | Consulter le tableau de bord |
| `factures_consulter` | Consulter les factures |
| `factures_generer` | Générer des factures |

> Les permissions sont vérifiées **côté backend** à chaque requête. Le frontend masque uniquement les éléments non autorisés, mais la sécurité repose sur le serveur.

---

## 16. Base de données prévisionnelle

### 16.1 Tables

```text
roles
permissions
role_permissions
users
categories
suppliers
products
stock_movements
sales
sale_items
returns
return_items
invoices
payments
inventory
inventory_items
settings
audit_logs
```

### 16.2 Relations principales

```mermaid
erDiagram
    ROLES ||--o{ USERS : possede
    ROLES ||--o{ ROLE_PERMISSIONS : definit
    PERMISSIONS ||--o{ ROLE_PERMISSIONS : accorde
    USERS ||--o{ SALES : effectue
    USERS ||--o{ STOCK_MOVEMENTS : realise
    USERS ||--o{ INVENTORY : realise
    USERS ||--o{ RETURNS : traite
    USERS ||--o{ AUDIT_LOGS : genere
    CATEGORIES ||--o{ PRODUCTS : classe
    SUPPLIERS ||--o{ PRODUCTS : fournit
    PRODUCTS ||--o{ SALE_ITEMS : est_vendu
    PRODUCTS ||--o{ STOCK_MOVEMENTS : subit
    PRODUCTS ||--o{ RETURN_ITEMS : est_retourne
    PRODUCTS ||--o{ INVENTORY_ITEMS : est_compte
    SALES ||--|{ SALE_ITEMS : contient
    SALES ||--o| INVOICES : genere
    SALES ||--o{ RETURNS : peut_avoir
    SALES ||--o{ PAYMENTS : est_reglee_par
    SALE_ITEMS ||--o{ RETURN_ITEMS : concerne
    RETURNS ||--|{ RETURN_ITEMS : contient
    INVENTORY ||--|{ INVENTORY_ITEMS : contient
```

---

## 17. Spécification API (indicative)

| Endpoint | Méthode | Description | Accès |
|---|---|---|---|
| `/api/auth/login` | POST | Authentification | Public |
| `/api/auth/logout` | POST | Déconnexion | Authentifié |
| `/api/products` | GET/POST | Lister / créer un article | Admin (POST), Tous (GET) |
| `/api/products/{id}` | PUT/DELETE | Modifier / désactiver un article | Admin |
| `/api/products/search` | GET | Recherche article (nom, ref, code-barres) | Tous (authentifiés) |
| `/api/categories` | GET/POST | Lister / créer une catégorie | Admin |
| `/api/stock/movements` | GET/POST | Consulter / créer un mouvement | Selon rôle |
| `/api/sales` | POST | Enregistrer une vente (transactionnel) | Caissier, Admin |
| `/api/sales/{id}/return` | POST | Créer un retour lié à une vente | Selon permission RBAC |
| `/api/invoices` | GET | Lister les factures | Selon rôle |
| `/api/invoices/{id}` | GET | Consulter / exporter une facture | Selon rôle |
| `/api/dashboard/summary` | GET | Indicateurs synthétiques | Admin |
| `/api/users` | GET/POST | Gérer les utilisateurs | Admin |
| `/api/inventory` | GET/POST | Gérer les inventaires | Admin |

Toutes les réponses au format JSON, avec codes HTTP standards (200, 201, 400, 401, 403, 404, 409, 500).

---

## 18. Sécurité

### 18.1 Authentification

- Connexion par identifiant/email et mot de passe ;
- Mots de passe hashés (`password_hash`, algorithme bcrypt/argon2) ;
- **Politique de mot de passe minimale** : longueur ≥ 8, mélange de caractères ;
- **Limitation des tentatives de connexion** : verrouillage temporaire après N échecs (champs `tentatives_echouees` et `verrouille_jusqu_a` dans `users`) ;
- Gestion des sessions avec expiration ;
- Déconnexion explicite ;
- Contrôle des permissions à chaque requête.

### 18.2 Backend

- Requêtes préparées PDO ;
- Validation des données côté serveur (types, formats, bornes) ;
- Protection contre les injections SQL ;
- Contrôle des autorisations sur chaque endpoint ;
- Protection CSRF sur les formulaires sensibles ;
- Limitation des accès aux données sensibles ;
- En-têtes HTTP de sécurité (CSP, X-Frame-Options) en Priorité 2.

### 18.3 Journalisation (audit_logs)

Chaque événement important est enregistré :

| Champ | Description |
|---|---|
| Utilisateur | Qui a effectué l'action |
| Action | Type d'action (création, modification, suppression, vente, etc.) |
| Module | Module concerné (Articles, Stock, Ventes, etc.) |
| Objet concerné | Entité impactée |
| Date / heure | Horodatage |
| Adresse IP | IP de l'utilisateur |

---

## 19. Stratégie de tests

| Type | Objectif | Priorité |
|---|---|---|
| Tests unitaires (backend) | Vérifier la logique métier (calcul TVA, déduction stock, etc.) | Priorité 1 — module Caisse et Stock |
| Tests d'intégration | Vérifier le flux vente → stock → facture | Priorité 1 |
| Tests manuels de recette | Valider les parcours Admin et Caissier | Avant chaque mise en production |
| Tests de charge | Vérifier le comportement sous forte volumétrie | Priorité 2 |

---

## 20. Contraintes techniques

- Frontend : HTML5 / CSS3 / JavaScript Vanilla (aucune dépendance lourde)
- Backend : PHP
- Base de données : MySQL ou MariaDB
- Architecture modulaire, code maintenable
- Séparation stricte frontend / backend
- API pensée pour permettre une évolution future (app mobile, multi-boutique)

---

## 21. Périmètre du MVP

### Priorité 1 — Indispensable

- Authentification sécurisée (verrouillage après échecs)
- Rôles Admin / Caissier avec RBAC
- Gestion des articles et catégories
- Caisse et ventes (transactionnel avec rollback)
- Mise à jour automatique du stock
- Factures avec numérotation séquentielle et TVA
- Dashboard de base

### Priorité 2 — Importante

- Retours / annulations (total + partiel par ligne)
- Avoir / facture rectificative
- Inventaire
- Fournisseurs
- Historique des mouvements
- Statistiques avancées
- Export PDF, impression ticket
- Sauvegarde automatique de la base

### Priorité 3 — Évolutions futures

- Lecture de codes-barres
- Gestion multi-boutiques / multi-caisses
- Gestion avancée des achats
- Notifications de stock
- Application mobile
- Synchronisation cloud
- Comptabilité avancée

---

## 22. User Stories

### Admin
- _En tant qu'administrateur_, je veux voir en un coup d'œil les produits sous le seuil d'alerte pour anticiper les commandes fournisseurs.
- _En tant qu'administrateur_, je veux configurer le taux de TVA par défaut pour que toutes les nouvelles factures soient correctement calculées.
- _En tant qu'administrateur_, je veux gérer les permissions de chaque caissier (retours, remises) pour contrôler les opérations sensibles.
- _En tant qu'administrateur_, je veux effectuer des ventes en caisse quand le caissier est absent.

### Caissier
- _En tant que caissier_, je veux rechercher un article par code-barres pour l'ajouter rapidement au panier sans ralentir le passage en caisse.
- _En tant que caissier_, je veux pouvoir traiter un retour partiel sur une vente pour rembourser un client sans annuler toute la transaction (si j'en ai la permission).
- _En tant que caissier_, je veux voir mes statistiques personnelles (ventes du jour, panier moyen) pour suivre ma performance.

---

## 23. Flux principal de fonctionnement

```mermaid
flowchart TD
    ADMIN[Administrateur] --> ART[Articles / Catégories]
    ADMIN --> STK[Stock]
    ADMIN --> USR[Utilisateurs]
    ART --> CAISSE[Caisse]
    STK --> CAISSE
    CAISSE --> VENTE[Vente transactionnelle]
    VENTE --> STK2[Mise à jour Stock]
    VENTE --> FACT[Facture numérotée]
    VENTE --> PAY[Paiement]
    VENTE -.->|retour éventuel| RET[Retour / Avoir]
    RET --> STK2
    STK2 --> MVT[Mouvements]
    MVT --> DASH[Dashboard]
    FACT --> DASH
```

---

## 24. Résultat attendu

À la fin du projet, l'application fournira une solution centralisée permettant à une boutique ou une supérette de gérer ses produits, ses ventes, sa caisse, ses stocks, ses retours et ses factures conformes.

L'administrateur disposera d'une vision globale de l'activité (dashboard, statistiques, historique), tandis que les caissiers disposeront d'une interface optimisée pour la rapidité de vente. Le système de permissions RBAC permettra de contrôler finement les opérations sensibles (retours, remises).

L'architecture restera suffisamment modulaire pour permettre l'ajout ultérieur de nouvelles fonctionnalités (multi-boutique, application mobile, comptabilité avancée) sans remettre en cause le noyau de l'application.
