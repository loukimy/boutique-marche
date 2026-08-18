# Modélisation — Application de Gestion de Boutique / Supérette

> Document de modélisation technique complet : cas d'utilisation, processus,
> architecture, séquences, modèle de données, DDL SQL et règles métier.
> Tous les diagrammes sont en Mermaid natif (Obsidian).

---

## 1. Diagrammes de cas d'utilisation

### 1.1 Vue d'ensemble — Administrateur + Caissier

```mermaid
flowchart LR
    subgraph SYSTEM["Application de gestion de boutique"]
        direction TB
        UC1["S'authentifier"]
        UC2["Se déconnecter"]
        UC3["Gérer articles"]
        UC4["Gérer catégories"]
        UC5["Gérer fournisseurs"]
        UC6["Gérer utilisateurs"]
        UC7["Configurer paramètres"]
        UC8["Consulter stock"]
        UC9["Créer mouvement stock"]
        UC10["Réaliser inventaire"]
        UC11["Rechercher article"]
        UC12["Gérer panier"]
        UC13["Effectuer vente"]
        UC14["Encaisser paiement"]
        UC15["Générer facture"]
        UC16["Traiter retour"]
        UC17["Consulter factures"]
        UC18["Consulter dashboard"]
        UC19["Consulter historique"]
        UC20["Déduire stock"]
        UC21["Réintégrer stock"]
    end

    ADMIN["Administrateur"] --> UC1
    ADMIN --> UC2
    ADMIN --> UC3
    ADMIN --> UC4
    ADMIN --> UC5
    ADMIN --> UC6
    ADMIN --> UC7
    ADMIN --> UC8
    ADMIN --> UC9
    ADMIN --> UC10
    ADMIN --> UC13
    ADMIN --> UC14
    ADMIN --> UC15
    ADMIN --> UC17
    ADMIN --> UC18
    ADMIN --> UC19
    ADMIN --> UC16

    CAISSIER["Caissier"] --> UC1
    CAISSIER --> UC2
    CAISSIER --> UC11
    CAISSIER --> UC12
    CAISSIER --> UC13
    CAISSIER --> UC14
    CAISSIER --> UC15
    CAISSIER --> UC17
    CAISSIER --> UC16
    CAISSIER -.->|consultation seule| UC8

    UC13 ==>|<<include>>| UC12
    UC13 ==>|<<include>>| UC14
    UC13 ==>|<<include>>| UC15
    UC13 ==>|<<include>>| UC20
    UC16 ==>|<<include>>| UC21
```

> **Notes UML :**
> - `<<include>>` (flèche pleine `==>`) = comportement obligatoire à chaque exécution
> - La déduction de stock (`UC20`) est **incluse** dans chaque vente (obligatoire)
> - La réintégration de stock (`UC21`) est **incluse** dans chaque retour (obligatoire)
> - L'Admin a accès à la caisse (CDC §14 : « Caisse : Oui »)
> - Le Caissier accède au stock en consultation seule

---

### 1.2 Module Caisse — Détail (Caissier)

```mermaid
flowchart LR
    subgraph MODULE["Module Caisse"]
        direction TB
        U1["Rechercher / scanner article"]
        U2["Ajouter au panier"]
        U3["Modifier quantité"]
        U4["Supprimer article du panier"]
        U5["Appliquer remise"]
        U6["Sélectionner mode paiement"]
        U7["Valider la vente"]
        U8["Imprimer / envoyer ticket"]
        U9["Initier un retour"]
    end

    CAISSIER2["Caissier"] --> U1
    CAISSIER2 --> U2
    CAISSIER2 --> U3
    CAISSIER2 --> U4
    CAISSIER2 -->|si autorisé| U5
    CAISSIER2 --> U6
    CAISSIER2 --> U7
    CAISSIER2 --> U8
    CAISSIER2 --> U9

    U2 ==>|<<include>>| U1
    U7 ==>|<<include>>| U6
    U8 -.->|<<extend>>| U7
```

> **Notes :**
> - `U8 ..> U7 : <<extend>>` : l'impression est **optionnelle** et **étend** la validation
> - La remise est accessible uniquement avec la permission `remise`

---

### 1.3 Module Articles — Détail (Administrateur)

```mermaid
flowchart LR
    subgraph MODULE["Module Articles"]
        direction TB
        A1["Ajouter article"]
        A2["Modifier article"]
        A3["Désactiver article"]
        A4["Rechercher / filtrer"]
        A5["Consulter fiche"]
        A6["Détecter stocks faibles"]
    end

    ADMIN2["Administrateur"] --> A1
    ADMIN2 --> A2
    ADMIN2 --> A3
    ADMIN2 --> A4
    ADMIN2 --> A5
    ADMIN2 --> A6

    A4 -.->|<<extend>>| A5
```

> **Notes :**
> - La recherche peut **optionnellement** mener à la consultation d'une fiche (extend)
> - La détection de stocks faibles est un cas autonome (alerte dashboard)

---

## 2. Diagrammes de processus / flux de travail

### 2.1 Processus d'authentification

```mermaid
flowchart TD
    A["Utilisateur saisit identifiant + mot de passe"] --> B{"Identifiants valides ?"}
    B -- "Non" --> C["Incrémenter compteur d'échecs"]
    C --> D{"Nombre d'échecs > seuil ?"}
    D -- "Oui" --> E["Verrouiller le compte temporairement"]
    D -- "Non" --> F["Afficher message d'erreur"]
    B -- "Oui" --> G["Créer la session / token"]
    G --> H{"Rôle utilisateur ?"}
    H -- "Administrateur" --> I["Redirection Dashboard Admin"]
    H -- "Caissier" --> J["Redirection Module Caisse"]
```

> **Règle :** Les champs `tentatives_echouees` et `verrouille_jusqu_a` dans `users` gèrent le verrouillage.

---

### 2.2 Processus de vente (module Caisse)

```mermaid
flowchart TD
    A["Caissier recherche/scanne un article"] --> B["Ajout au panier"]
    B --> C{"Autre article ?"}
    C -- "Oui" --> A
    C -- "Non" --> D["Calcul sous-total et TVA"]
    D --> E{"Remise applicable ?"}
    E -- "Oui" --> F["Application de la remise selon permission"]
    E -- "Non" --> G["Calcul du total TTC"]
    F --> G
    G --> H["Sélection du mode de paiement"]
    H --> I["Validation de la vente"]
    I --> J{"Transaction OK ?"}
    J -- "Non" --> K["ROLLBACK complet — aucune donnée modifiée"]
    J -- "Oui" --> L["Création vente + lignes de vente"]
    L --> M["Déduction automatique du stock"]
    M --> N["Génération de la facture numérotée"]
    N --> O["Écriture dans audit_logs"]
    O --> P["Impression / envoi du ticket"]
```

> **Règle transactionnelle :** Toute l'opération est dans une transaction SQL. En cas d'erreur → ROLLBACK.

---

### 2.3 Processus de retour / annulation

```mermaid
flowchart TD
    A["Recherche de la facture d'origine"] --> B{"Facture trouvée ?"}
    B -- "Non" --> C["Message : facture introuvable"]
    B -- "Oui" --> D["Sélection des lignes et quantités à retourner"]
    D --> E{"Contrôle : qty retournée ≤ qty vendue ?"}
    E -- "Non" --> F["Erreur : quantité max dépassée"]
    E -- "Oui" --> G{"Retour total ou partiel ?"}
    G -- "Total" --> H["Calcul du montant total"]
    G -- "Partiel" --> I["Calcul du montant partiel"]
    H --> J{"Permission suffisante ?"}
    I --> J
    J -- "Non" --> K["Demande de validation par un administrateur"]
    J -- "Oui" --> L["Validation du retour"]
    L --> M["Réintégration de la quantité au stock"]
    M --> N["Génération de l'avoir / facture rectificative"]
    N --> O["Écriture dans audit_logs"]
```

---

### 2.4 Processus de gestion de stock (entrée / sortie / ajustement)

```mermaid
flowchart TD
    A["Sélection de l'article concerné"] --> B{"Type de mouvement"}
    B -- "Entrée" --> C["Saisie quantité reçue + fournisseur"]
    B -- "Sortie" --> D["Saisie quantité sortie + motif"]
    B -- "Ajustement" --> E["Saisie nouvelle quantité + justification"]
    C --> F["Mise à jour du stock"]
    D --> F
    E --> F
    F --> G["Enregistrement du mouvement dans stock_movements"]
    G --> H{"Stock résultant < seuil d'alerte ?"}
    H -- "Oui" --> I["Déclenchement d'une alerte visuelle Dashboard"]
    H -- "Non" --> J["Fin du processus"]
    I --> J
```

---

### 2.5 Processus d'inventaire

```mermaid
flowchart TD
    A["Administrateur démarre un nouvel inventaire"] --> B["Extraction des quantités théoriques"]
    B --> C["Saisie des quantités réellement constatées"]
    C --> D["Calcul automatique des écarts"]
    D --> E{"Écart détecté ?"}
    E -- "Oui" --> F["Saisie d'une justification"]
    E -- "Non" --> G["Aucune action requise"]
    F --> H["Validation de l'inventaire par l'administrateur"]
    G --> H
    H --> I["Génération des mouvements d'ajustement de stock"]
    I --> J["Écriture dans audit_logs"]
```

---

### 2.6 Cycle de vie global de l'application

```mermaid
flowchart TD
    ADMIN["Administrateur"] --> ART["Gestion Articles / Catégories"]
    ADMIN --> STK["Gestion Stock"]
    ADMIN --> USR["Gestion Utilisateurs"]
    ART --> CAISSE["Module Caisse"]
    STK --> CAISSE
    CAISSE --> VENTE["Vente"]
    VENTE --> STK2["Mise à jour Stock"]
    VENTE --> FACT["Facture"]
    VENTE --> PAY["Paiement"]
    VENTE -.->|"retour éventuel"| RET["Retour"]
    RET --> STK2
    STK2 --> MVT["Historique des mouvements"]
    MVT --> DASH["Dashboard"]
    FACT --> DASH
```

---

## 3. Architecture technique

### 3.1 Architecture logique

```mermaid
flowchart TB
    subgraph CLIENT["CLIENT — FRONTEND"]
        UI["Interface Web"]
        JS["JavaScript Vanilla"]
        HTML["HTML5"]
        CSS["CSS3"]
    end

    subgraph API["BACKEND — PHP"]
        ROUTER["API / Router"]
        AUTH["Authentification"]
        CTRL["Controllers"]
        SERVICE["Services / Logique métier"]
        MODEL["Models / DAO"]
        VALID["Validation"]
    end

    subgraph DATA["DATA"]
        DB[("MySQL / MariaDB")]
    end

    UI --> JS
    HTML --> UI
    CSS --> UI
    JS -->|"HTTP / JSON"| ROUTER
    ROUTER --> AUTH
    ROUTER --> CTRL
    CTRL --> VALID
    CTRL --> SERVICE
    SERVICE --> MODEL
    MODEL -->|"PDO / SQL"| DB
```

### 3.2 Architecture physique

```text
Frontend
    |
    | HTTP/JSON
    v
API PHP
    |
    +--> Middleware Auth (vérifie session + permissions)
    |
    +--> Controllers (routing, validation entrées)
    |
    +--> Services (logique métier, calculs)
    |
    +--> Models / DAO (accès données, requêtes préparées)
    |
    v
MySQL / MariaDB (InnoDB, utf8mb4)
```

---

## 4. Diagrammes de séquence

### 4.1 Séquence — Validation d'une vente

```mermaid
sequenceDiagram
    participant C as Caissier (Frontend)
    participant API as API REST (PHP)
    participant DB as Base de données

    C->>API: POST /api/sales (panier, paiement)
    API->>API: Validation des données
    API->>DB: BEGIN TRANSACTION
    API->>DB: INSERT INTO sales
    API->>DB: INSERT INTO sale_items
    API->>DB: UPDATE products (déduction stock)
    API->>DB: INSERT INTO stock_movements
    API->>DB: INSERT INTO invoices
    API->>DB: INSERT INTO payments
    API->>DB: INSERT INTO audit_logs
    alt Toutes les opérations réussissent
        API->>DB: COMMIT
        API-->>C: 201 Created + facture générée
    else Une opération échoue
        API->>DB: ROLLBACK
        API-->>C: 409/500 Erreur — aucune donnée modifiée
    end
```

### 4.2 Séquence — Inventaire

```mermaid
sequenceDiagram
    participant A as Administrateur
    participant UI as Frontend
    participant API as API REST (PHP)
    participant DB as MySQL

    A->>UI: Démarrer inventaire
    UI->>API: POST /api/inventory
    API->>DB: INSERT INTO inventory (statut=en_cours)
    DB-->>API: ID inventaire
    API-->>UI: Inventaire créé + liste articles

    loop Pour chaque article
        A->>UI: Saisir quantité réelle
        UI->>API: PUT /api/inventory/items
        API->>DB: INSERT/UPDATE inventory_items
        DB-->>API: OK
    end

    A->>UI: Valider inventaire
    UI->>API: POST /api/inventory/validate
    API->>DB: BEGIN TRANSACTION
    API->>DB: UPDATE inventory SET statut=valide
    loop Pour chaque écart
        API->>DB: INSERT INTO stock_movements (ajustement)
        API->>DB: UPDATE products SET quantite_stock
    end
    API->>DB: INSERT INTO audit_logs
    API->>DB: COMMIT
    API-->>UI: Inventaire validé
```

---

## 5. Modèle de données

### 5.1 Entités principales

#### ROLES

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| nom | VARCHAR(50) | NOT NULL |
| description | TEXT | |

#### PERMISSIONS

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| cle | VARCHAR(50) | NOT NULL, UNIQUE |
| description | TEXT | |

#### ROLE_PERMISSIONS

| Champ | Type | Contrainte |
|---|---|---|
| role_id | INT | PK, FK → roles |
| permission_id | INT | PK, FK → permissions |

#### USERS

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| nom | VARCHAR(100) | NOT NULL |
| prenom | VARCHAR(100) | NOT NULL |
| email | VARCHAR(150) | NOT NULL, UNIQUE |
| telephone | VARCHAR(30) | |
| mot_de_passe_hash | VARCHAR(255) | NOT NULL |
| role_id | INT | NOT NULL, FK → roles |
| actif | BOOLEAN | DEFAULT TRUE |
| tentatives_echouees | INT | DEFAULT 0 |
| verrouille_jusqu_a | DATETIME | NULL |
| date_creation | DATETIME | DEFAULT CURRENT_TIMESTAMP |

#### CATEGORIES

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| nom | VARCHAR(100) | NOT NULL |
| couleur_icone | VARCHAR(20) | |
| actif | BOOLEAN | DEFAULT TRUE |

#### SUPPLIERS

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| nom | VARCHAR(150) | NOT NULL |
| telephone | VARCHAR(30) | |
| adresse | VARCHAR(255) | |
| email | VARCHAR(150) | |
| informations_complementaires | TEXT | |

#### PRODUCTS

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| reference | VARCHAR(50) | NOT NULL, UNIQUE |
| code_barre | VARCHAR(50) | UNIQUE |
| designation | VARCHAR(150) | NOT NULL |
| categorie_id | INT | FK → categories |
| fournisseur_id | INT | FK → suppliers |
| description | TEXT | |
| prix_achat | DECIMAL(10,2) | NOT NULL |
| prix_vente | DECIMAL(10,2) | NOT NULL |
| taux_tva | DECIMAL(5,2) | DEFAULT 20.00 |
| quantite_stock | INT | DEFAULT 0, CHECK ≥ 0 |
| seuil_alerte | INT | DEFAULT 5 |
| unite_mesure | VARCHAR(20) | |
| image | VARCHAR(255) | |
| actif | BOOLEAN | DEFAULT TRUE |
| date_creation | DATETIME | DEFAULT CURRENT_TIMESTAMP |
| date_modification | DATETIME | DEFAULT CURRENT_TIMESTAMP ON UPDATE |

#### STOCK_MOVEMENTS

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| product_id | INT | NOT NULL, FK → products |
| type_mouvement | ENUM('entree','sortie','retour','ajustement') | NOT NULL |
| quantite | INT | NOT NULL |
| quantite_resultante | INT | NOT NULL |
| user_id | INT | NOT NULL, FK → users |
| fournisseur_id | INT | FK → suppliers |
| reference_liee | VARCHAR(100) | |
| motif | TEXT | |
| date_mouvement | DATETIME | DEFAULT CURRENT_TIMESTAMP |

#### SALES

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| user_id | INT | NOT NULL, FK → users |
| numero_vente | VARCHAR(50) | NOT NULL, UNIQUE |
| montant_total_ht | DECIMAL(10,2) | NOT NULL |
| montant_tva | DECIMAL(10,2) | NOT NULL |
| montant_total_ttc | DECIMAL(10,2) | NOT NULL |
| remise | DECIMAL(10,2) | DEFAULT 0 |
| statut | ENUM('validee','annulee') | DEFAULT 'validee' |
| date_vente | DATETIME | DEFAULT CURRENT_TIMESTAMP |

#### SALE_ITEMS

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| sale_id | INT | NOT NULL, FK → sales |
| product_id | INT | NOT NULL, FK → products |
| quantite | INT | NOT NULL |
| prix_unitaire_ht | DECIMAL(10,2) | NOT NULL |
| taux_tva | DECIMAL(5,2) | NOT NULL |
| montant_ligne | DECIMAL(10,2) | NOT NULL |

#### RETURNS

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| sale_id | INT | NOT NULL, FK → sales |
| user_id | INT | NOT NULL, FK → users |
| montant_rembourse | DECIMAL(10,2) | NOT NULL |
| statut | ENUM('en_attente','valide') | DEFAULT 'en_attente' |
| date_retour | DATETIME | DEFAULT CURRENT_TIMESTAMP |

#### RETURN_ITEMS

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| return_id | INT | NOT NULL, FK → returns |
| sale_item_id | INT | NOT NULL, FK → sale_items |
| product_id | INT | NOT NULL, FK → products |
| quantite_retournee | INT | NOT NULL |
| montant_ligne | DECIMAL(10,2) | NOT NULL |

#### INVOICES

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| sale_id | INT | NOT NULL, UNIQUE, FK → sales |
| type | ENUM('facture','avoir','rectificative') | DEFAULT 'facture' |
| return_id | INT | NULL, FK → returns |
| numero_facture | VARCHAR(50) | NOT NULL, UNIQUE |
| montant_ht | DECIMAL(10,2) | NOT NULL |
| montant_tva | DECIMAL(10,2) | NOT NULL |
| montant_ttc | DECIMAL(10,2) | NOT NULL |
| date_emission | DATETIME | DEFAULT CURRENT_TIMESTAMP |

#### PAYMENTS

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| sale_id | INT | NOT NULL, FK → sales |
| mode_paiement | ENUM('especes','carte','mobile','autre') | NOT NULL |
| montant | DECIMAL(10,2) | NOT NULL |
| statut | ENUM('en_attente','valide','echoue') | DEFAULT 'valide' |
| reference | VARCHAR(100) | |
| date_paiement | DATETIME | DEFAULT CURRENT_TIMESTAMP |

#### INVENTORY

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| user_id | INT | NOT NULL, FK → users |
| statut | ENUM('en_cours','valide') | DEFAULT 'en_cours' |
| date_debut | DATETIME | DEFAULT CURRENT_TIMESTAMP |
| date_validation | DATETIME | |

#### INVENTORY_ITEMS

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| inventory_id | INT | NOT NULL, FK → inventory |
| product_id | INT | NOT NULL, FK → products |
| quantite_theorique | INT | NOT NULL |
| quantite_constatee | INT | NOT NULL |
| ecart | INT | NOT NULL |
| justification | TEXT | |

#### SETTINGS

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| cle | VARCHAR(100) | NOT NULL, UNIQUE |
| valeur | VARCHAR(255) | |

#### AUDIT_LOGS

| Champ | Type | Contrainte |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| user_id | INT | FK → users |
| action | VARCHAR(100) | NOT NULL |
| module | VARCHAR(100) | NOT NULL |
| objet_concerne | VARCHAR(150) | |
| adresse_ip | VARCHAR(45) | |
| date_action | DATETIME | DEFAULT CURRENT_TIMESTAMP |

---

### 5.2 Diagramme Entité-Relation (ER)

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
    SUPPLIERS ||--o{ STOCK_MOVEMENTS : concerne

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

    ROLES {
        int id PK
        string nom
        text description
    }

    PERMISSIONS {
        int id PK
        string cle UK
        text description
    }

    ROLE_PERMISSIONS {
        int role_id FK
        int permission_id FK
    }

    USERS {
        int id PK
        string nom
        string prenom
        string email UK
        string telephone
        string mot_de_passe_hash
        int role_id FK
        boolean actif
        int tentatives_echouees
        datetime verrouille_jusqu_a
        datetime date_creation
    }

    CATEGORIES {
        int id PK
        string nom
        string couleur_icone
        boolean actif
    }

    SUPPLIERS {
        int id PK
        string nom
        string telephone
        string adresse
        string email
        text informations_complementaires
    }

    PRODUCTS {
        int id PK
        string reference UK
        string code_barre UK
        string designation
        int categorie_id FK
        int fournisseur_id FK
        text description
        decimal prix_achat
        decimal prix_vente
        decimal taux_tva
        int quantite_stock
        int seuil_alerte
        string unite_mesure
        string image
        boolean actif
        datetime date_creation
        datetime date_modification
    }

    STOCK_MOVEMENTS {
        int id PK
        int product_id FK
        string type_mouvement
        int quantite
        int quantite_resultante
        int user_id FK
        int fournisseur_id FK
        string reference_liee
        text motif
        datetime date_mouvement
    }

    SALES {
        int id PK
        int user_id FK
        string numero_vente UK
        decimal montant_total_ht
        decimal montant_tva
        decimal montant_total_ttc
        decimal remise
        string statut
        datetime date_vente
    }

    SALE_ITEMS {
        int id PK
        int sale_id FK
        int product_id FK
        int quantite
        decimal prix_unitaire_ht
        decimal taux_tva
        decimal montant_ligne
    }

    RETURNS {
        int id PK
        int sale_id FK
        int user_id FK
        decimal montant_rembourse
        string statut
        datetime date_retour
    }

    RETURN_ITEMS {
        int id PK
        int return_id FK
        int sale_item_id FK
        int product_id FK
        int quantite_retournee
        decimal montant_ligne
    }

    INVOICES {
        int id PK
        int sale_id FK UK
        string type
        int return_id FK
        string numero_facture UK
        decimal montant_ht
        decimal montant_tva
        decimal montant_ttc
        datetime date_emission
    }

    PAYMENTS {
        int id PK
        int sale_id FK
        string mode_paiement
        decimal montant
        string statut
        string reference
        datetime date_paiement
    }

    INVENTORY {
        int id PK
        int user_id FK
        string statut
        datetime date_debut
        datetime date_validation
    }

    INVENTORY_ITEMS {
        int id PK
        int inventory_id FK
        int product_id FK
        int quantite_theorique
        int quantite_constatee
        int ecart
        text justification
    }

    SETTINGS {
        int id PK
        string cle UK
        string valeur
    }

    AUDIT_LOGS {
        int id PK
        int user_id FK
        string action
        string module
        string objet_concerne
        string adresse_ip
        datetime date_action
    }
```

---

### 5.3 Relations détaillées

#### ROLES → USERS
Un rôle peut être attribué à plusieurs utilisateurs.
- Relation : `ROLES 1 ---- N USERS`
- FK : `users.role_id → roles.id`

#### ROLES → ROLE_PERMISSIONS → PERMISSIONS
Un rôle possède plusieurs permissions, une permission peut appartenir à plusieurs rôles.
- Relation : `ROLES N ---- N PERMISSIONS` (via `role_permissions`)
- FK : `role_permissions.role_id → roles.id`, `role_permissions.permission_id → permissions.id`

#### USERS → SALES
Un utilisateur peut effectuer plusieurs ventes.
- Relation : `USERS 1 ---- N SALES`
- FK : `sales.user_id → users.id`

#### SALES → SALE_ITEMS
Une vente contient une ou plusieurs lignes.
- Relation : `SALES 1 ---- N SALE_ITEMS`
- FK : `sale_items.sale_id → sales.id`

#### PRODUCTS → SALE_ITEMS
Un produit peut apparaître dans plusieurs lignes de vente.
- Relation : `PRODUCTS 1 ---- N SALE_ITEMS`
- FK : `sale_items.product_id → products.id`

#### SALES → INVOICES
Une vente génère exactement une facture (1-1).
- Relation : `SALES 1 ---- 1 INVOICES`
- FK : `invoices.sale_id → sales.id`
- Contrainte : `UNIQUE(invoices.sale_id)`

#### SALES → PAYMENTS
Une vente peut avoir un ou plusieurs paiements.
- Relation : `SALES 1 ---- N PAYMENTS`
- FK : `payments.sale_id → sales.id`

#### SALES → RETURNS
Une vente peut avoir zéro ou plusieurs retours.
- Relation : `SALES 1 ---- N RETURNS`
- FK : `returns.sale_id → sales.id`

#### RETURNS → RETURN_ITEMS
Un retour contient une ou plusieurs lignes.
- Relation : `RETURNS 1 ---- N RETURN_ITEMS`
- FK : `return_items.return_id → returns.id`

#### SALE_ITEMS → RETURN_ITEMS
Une ligne de vente peut faire l'objet de retours partiels.
- Relation : `SALE_ITEMS 1 ---- N RETURN_ITEMS`
- FK : `return_items.sale_item_id → sale_items.id`

#### PRODUCTS → STOCK_MOVEMENTS
Un produit possède plusieurs mouvements de stock.
- Relation : `PRODUCTS 1 ---- N STOCK_MOVEMENTS`
- FK : `stock_movements.product_id → products.id`

#### USERS → STOCK_MOVEMENTS
Un utilisateur peut créer plusieurs mouvements.
- Relation : `USERS 1 ---- N STOCK_MOVEMENTS`
- FK : `stock_movements.user_id → users.id`

#### INVENTORY → INVENTORY_ITEMS
Un inventaire possède plusieurs lignes.
- Relation : `INVENTORY 1 ---- N INVENTORY_ITEMS`
- FK : `inventory_items.inventory_id → inventory.id`

#### USERS → INVENTORY
Un utilisateur peut réaliser plusieurs inventaires.
- Relation : `USERS 1 ---- N INVENTORY`
- FK : `inventory.user_id → users.id`

---

### 5.4 Tableau récapitulatif des tables

| Table | Fonction |
|---|---|
| `roles` | Rôles et profils |
| `permissions` | Actions possibles (RBAC) |
| `role_permissions` | Matrice rôles ↔ permissions |
| `users` | Utilisateurs |
| `categories` | Catégories de produits |
| `suppliers` | Fournisseurs |
| `products` | Produits/articles |
| `stock_movements` | Mouvements de stock |
| `sales` | En-tête des ventes |
| `sale_items` | Lignes des ventes |
| `payments` | Paiements |
| `invoices` | Factures / Avoirs |
| `returns` | Retours |
| `return_items` | Lignes de retour |
| `inventory` | Sessions d'inventaire |
| `inventory_items` | Lignes d'inventaire |
| `settings` | Paramètres de l'application |
| `audit_logs` | Journal d'audit |

---

## 6. DDL SQL (MySQL / MariaDB)

### 6.1 Script complet

```sql
-- =====================================================
-- ROLES
-- =====================================================
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- PERMISSIONS (RBAC)
-- =====================================================
CREATE TABLE permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cle VARCHAR(50) NOT NULL UNIQUE,
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- ROLE_PERMISSIONS (RBAC — jointure)
-- =====================================================
CREATE TABLE role_permissions (
    role_id INT NOT NULL,
    permission_id INT NOT NULL,
    PRIMARY KEY (role_id, permission_id),
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- USERS
-- =====================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(30),
    mot_de_passe_hash VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    actif BOOLEAN DEFAULT TRUE,
    tentatives_echouees INT DEFAULT 0,
    verrouille_jusqu_a DATETIME NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- CATEGORIES
-- =====================================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    couleur_icone VARCHAR(20),
    actif BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- SUPPLIERS
-- =====================================================
CREATE TABLE suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    telephone VARCHAR(30),
    adresse VARCHAR(255),
    email VARCHAR(150),
    informations_complementaires TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- PRODUCTS
-- =====================================================
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(50) NOT NULL UNIQUE,
    code_barre VARCHAR(50) UNIQUE,
    designation VARCHAR(150) NOT NULL,
    categorie_id INT,
    fournisseur_id INT,
    description TEXT,
    prix_achat DECIMAL(10,2) NOT NULL,
    prix_vente DECIMAL(10,2) NOT NULL,
    taux_tva DECIMAL(5,2) DEFAULT 20.00,
    quantite_stock INT DEFAULT 0,
    seuil_alerte INT DEFAULT 5,
    unite_mesure VARCHAR(20),
    image VARCHAR(255),
    actif BOOLEAN DEFAULT TRUE,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id),
    FOREIGN KEY (fournisseur_id) REFERENCES suppliers(id),
    CHECK (quantite_stock >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- STOCK_MOVEMENTS
-- =====================================================
CREATE TABLE stock_movements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    type_mouvement ENUM('entree','sortie','retour','ajustement') NOT NULL,
    quantite INT NOT NULL,
    quantite_resultante INT NOT NULL,
    user_id INT NOT NULL,
    fournisseur_id INT,
    reference_liee VARCHAR(100),
    motif TEXT,
    date_mouvement DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (fournisseur_id) REFERENCES suppliers(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- SALES
-- =====================================================
CREATE TABLE sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    numero_vente VARCHAR(50) NOT NULL UNIQUE,
    montant_total_ht DECIMAL(10,2) NOT NULL,
    montant_tva DECIMAL(10,2) NOT NULL,
    montant_total_ttc DECIMAL(10,2) NOT NULL,
    remise DECIMAL(10,2) DEFAULT 0,
    statut ENUM('validee','annulee') DEFAULT 'validee',
    date_vente DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- SALE_ITEMS
-- =====================================================
CREATE TABLE sale_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    product_id INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire_ht DECIMAL(10,2) NOT NULL,
    taux_tva DECIMAL(5,2) NOT NULL,
    montant_ligne DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (sale_id) REFERENCES sales(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- RETURNS
-- =====================================================
CREATE TABLE returns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    user_id INT NOT NULL,
    montant_rembourse DECIMAL(10,2) NOT NULL,
    statut ENUM('en_attente','valide') DEFAULT 'en_attente',
    date_retour DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sale_id) REFERENCES sales(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- RETURN_ITEMS
-- =====================================================
CREATE TABLE return_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    return_id INT NOT NULL,
    sale_item_id INT NOT NULL,
    product_id INT NOT NULL,
    quantite_retournee INT NOT NULL,
    montant_ligne DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (return_id) REFERENCES returns(id),
    FOREIGN KEY (sale_item_id) REFERENCES sale_items(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- INVOICES
-- =====================================================
CREATE TABLE invoices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    type ENUM('facture','avoir','rectificative') DEFAULT 'facture',
    return_id INT NULL,
    numero_facture VARCHAR(50) NOT NULL UNIQUE,
    montant_ht DECIMAL(10,2) NOT NULL,
    montant_tva DECIMAL(10,2) NOT NULL,
    montant_ttc DECIMAL(10,2) NOT NULL,
    date_emission DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sale_id) REFERENCES sales(id),
    FOREIGN KEY (return_id) REFERENCES returns(id),
    UNIQUE (sale_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- PAYMENTS
-- =====================================================
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    mode_paiement ENUM('especes','carte','mobile','autre') NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    statut ENUM('en_attente','valide','echoue') DEFAULT 'valide',
    reference VARCHAR(100),
    date_paiement DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sale_id) REFERENCES sales(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- INVENTORY
-- =====================================================
CREATE TABLE inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    statut ENUM('en_cours','valide') DEFAULT 'en_cours',
    date_debut DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_validation DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- INVENTORY_ITEMS
-- =====================================================
CREATE TABLE inventory_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inventory_id INT NOT NULL,
    product_id INT NOT NULL,
    quantite_theorique INT NOT NULL,
    quantite_constatee INT NOT NULL,
    ecart INT NOT NULL,
    justification TEXT,
    FOREIGN KEY (inventory_id) REFERENCES inventory(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- SETTINGS
-- =====================================================
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cle VARCHAR(100) NOT NULL UNIQUE,
    valeur VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- AUDIT_LOGS
-- =====================================================
CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    module VARCHAR(100) NOT NULL,
    objet_concerne VARCHAR(150),
    adresse_ip VARCHAR(45),
    date_action DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 6.2 Seed RBAC

```sql
-- =====================================================
-- SEED — Rôles
-- =====================================================
INSERT INTO roles (nom, description) VALUES
('Administrateur', 'Gestion complète de l''application'),
('Caissier', 'Opérations de caisse et ventes');

-- =====================================================
-- SEED — Permissions
-- =====================================================
INSERT INTO permissions (cle, description) VALUES
('vente', 'Effectuer des ventes en caisse'),
('retour', 'Traiter les retours clients'),
('remise', 'Appliquer des remises sur les ventes'),
('stock_consulter', 'Consulter les niveaux de stock'),
('stock_modifier', 'Modifier les stocks (entrées, sorties, ajustements)'),
('inventaire', 'Réaliser et valider les inventaires'),
('articles_consulter', 'Consulter les fiches articles'),
('articles_gerer', 'Ajouter, modifier, désactiver des articles'),
('categories_gerer', 'Gérer les catégories'),
('fournisseurs_gerer', 'Gérer les fournisseurs'),
('utilisateurs_gerer', 'Gérer les utilisateurs'),
('parametres_gerer', 'Configurer les paramètres de l''application'),
('historique_consulter', 'Consulter l''historique / audit'),
('dashboard_consulter', 'Consulter le tableau de bord'),
('factures_consulter', 'Consulter les factures'),
('factures_generer', 'Générer des factures');

-- =====================================================
-- SEED — Admin = toutes les permissions
-- =====================================================
INSERT INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions;

-- =====================================================
-- SEED — Caissier = permissions de base
-- =====================================================
INSERT INTO role_permissions (role_id, permission_id)
SELECT 2, id FROM permissions WHERE cle IN (
    'vente',
    'articles_consulter',
    'factures_consulter',
    'factures_generer',
    'dashboard_consulter'
);

-- =====================================================
-- SEED — Paramètres par défaut
-- =====================================================
INSERT INTO settings (cle, valeur) VALUES
('boutique_nom', 'Ma Boutique'),
('boutique_adresse', ''),
('boutique_telephone', ''),
('boutique_email', ''),
('boutique_ice', ''),
('tva_defaut', '20.00'),
('devise', 'MAD'),
('format_facture', 'FAC-{AAAA}-{NNNNNN}'),
('prochain_numero_facture', '1'),
('session_duree_minutes', '480'),
('max_tentatives', '5'),
('duree_verrouillage_minutes', '15');
```

### 6.3 Diagramme de dépendances de la base

```mermaid
flowchart TD
    ROLES[(roles)] --> USERS[(users)]
    PERMISSIONS[(permissions)] --> ROLE_PERMISSIONS[(role_permissions)]
    ROLES --> ROLE_PERMISSIONS

    CATEGORIES[(categories)] --> PRODUCTS[(products)]
    SUPPLIERS[(suppliers)] --> PRODUCTS

    USERS --> SALES[(sales)]
    SALES --> SALE_ITEMS[(sale_items)]
    PRODUCTS --> SALE_ITEMS

    SALES --> PAYMENTS[(payments)]
    SALES --> INVOICES[(invoices)]

    PRODUCTS --> STOCK[(stock_movements)]
    USERS --> STOCK
    SUPPLIERS --> STOCK

    USERS --> INVENTORY[(inventories)]
    INVENTORY --> INVENTORY_ITEMS[(inventory_items)]
    PRODUCTS --> INVENTORY_ITEMS

    SALES --> RETURNS[(returns)]
    USERS --> RETURNS
    RETURNS --> RETURN_ITEMS[(return_items)]
    PRODUCTS --> RETURN_ITEMS
    SALE_ITEMS --> RETURN_ITEMS

    USERS --> AUDIT[(audit_logs)]
```

---

## 7. Règles métier

| Code | Règle |
|---|---|
| RB01 | Un utilisateur doit être authentifié avant d'accéder aux fonctionnalités privées |
| RB02 | Les permissions doivent être vérifiées côté backend à chaque requête |
| RB03 | Un produit inactif ne peut pas être vendu |
| RB04 | Une vente ne peut pas être validée si le stock est insuffisant (CHECK ≥ 0 en DB) |
| RB05 | Chaque vente validée diminue automatiquement le stock (transactionnel) |
| RB06 | Chaque mouvement de stock doit être historisé dans `stock_movements` |
| RB07 | Chaque vente validée doit être associée à une facture (1-1) |
| RB08 | La validation d'un inventaire génère des mouvements d'ajustement |
| RB09 | La suppression physique doit être évitée — préférer le statut actif/inactif |
| RB10 | Les numéros de facture et de vente doivent être uniques et séquentiels |
| RB11 | Un retour par ligne ne peut pas dépasser la quantité initialement vendue |
| RB12 | Un retour au-delà d'un seuil configurable nécessite une permission RBAC |
| RB13 | Le verrouillage de compte est temporaire et auto-résolu après durée configurée |
| RB14 | Le backend doit recalculer les montants — ne pas faire confiance au frontend |

---

## 8. Recommandations de modélisation

1. **Clés primaires** : `INT UNSIGNED AUTO_INCREMENT` pour toutes les tables
2. **Clés étrangères** : intégrité référentielle systématique
3. **Montants financiers** : `DECIMAL(10,2)` — jamais `FLOAT`
4. **Dates** : `DATETIME` ou `TIMESTAMP` pour les horodatages
5. **Index** : sur `code_barre` (UNIQUE), `reference` (UNIQUE), `email` (UNIQUE), `numero_facture` (UNIQUE), `numero_vente` (UNIQUE), `created_at`
6. **Transactions SQL** : obligatoires pour les ventes, retours et inventaires
7. **Prix historiques** : conservés dans `sale_items.prix_unitaire_ht`
8. **Montants recalculés** : le backend recalcule toujours — le frontend propose, le backend valide
9. **Engine** : `InnoDB` pour le support des transactions et clés étrangères
10. **Charset** : `utf8mb4` pour supporter les caractères spéciaux et emojis

---

## 9. Livrables de modélisation

| # | Livrable | Format | Section |
|---|---|---|---|
| 01 | Diagramme UC — Vue d'ensemble | Mermaid | §1.1 |
| 02 | Diagramme UC — Module Caisse | Mermaid | §1.2 |
| 03 | Diagramme UC — Module Articles | Mermaid | §1.3 |
| 04 | Processus Authentification | Mermaid | §2.1 |
| 05 | Processus Vente | Mermaid | §2.2 |
| 06 | Processus Retour | Mermaid | §2.3 |
| 07 | Processus Stock | Mermaid | §2.4 |
| 08 | Processus Inventaire | Mermaid | §2.5 |
| 09 | Cycle global | Mermaid | §2.6 |
| 10 | Architecture logique | Mermaid | §3.1 |
| 11 | Architecture physique | Texte | §3.2 |
| 12 | Séquence Vente | Mermaid | §4.1 |
| 13 | Séquence Inventaire | Mermaid | §4.2 |
| 14 | Diagramme ER | Mermaid | §5.2 |
| 15 | DDL SQL complet | SQL | §6.1 |
| 16 | Seed RBAC | SQL | §6.2 |
| 17 | Dépendances DB | Mermaid | §6.3 |
