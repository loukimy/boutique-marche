
## titre: Cahier des charges - Application de gestion de boutique / supérette version: 2.0 
date: 2026-08-15 statut: Brouillon amélioré tags: [cdc, projet, pos, boutique, php, mysql]

# Cahier des charges

## Application de gestion de boutique / supérette

---

## 1. Présentation du projet

Le projet consiste à concevoir et développer une application web permettant de gérer les principales activités d'une boutique ou d'une supérette à partir d'une interface centralisée.

L'application devra permettre de gérer les articles, les stocks, les ventes en caisse, les factures ainsi que les indicateurs de performance de la boutique.

**Objectif :** remplacer une gestion manuelle ou dispersée par un système simple, fiable et accessible depuis un navigateur web.

---

## 2. Glossaire

|Terme|Définition|
|---|---|
|SKU|Référence unique d'un article (Stock Keeping Unit)|
|Panier|Liste temporaire d'articles avant validation d'une vente|
|Mouvement de stock|Toute opération modifiant la quantité disponible d'un article|
|Seuil d'alerte|Quantité minimale déclenchant une alerte de réapprovisionnement|
|Écart d'inventaire|Différence entre stock théorique et stock physique constaté|
|RBAC|Role-Based Access Control, contrôle d'accès basé sur les rôles|

---

## 3. Objectifs

L'application devra permettre de :

- gérer le catalogue des articles ;
- suivre les entrées, sorties et **retours** de stock ;
- réaliser les ventes depuis une interface de caisse ;
- générer et consulter les factures **conformes** (numérotation séquentielle, TVA) ;
- suivre les ventes et les stocks ;
- disposer d'un tableau de bord synthétique ;
- gérer les utilisateurs et leurs droits d'accès ;
- conserver un historique des opérations importantes.

---

## 4. Exigences non fonctionnelles

|Catégorie|Exigence|
|---|---|
|Performance|Temps de réponse < 300 ms pour une recherche article, < 1 s pour la validation d'une vente|
|Disponibilité|Application utilisable en continu pendant les heures d'ouverture, tolérance de panne minimale sur le module Caisse|
|Compatibilité|Chrome, Firefox, Edge (2 dernières versions) ; résolution desktop et tablette (≥ 1024px)|
|Volumétrie cible|Jusqu'à 10 000 articles, 50 000 ventes/an sans dégradation notable|
|Sauvegarde|Sauvegarde quotidienne de la base de données (au moins en Priorité 2)|
|Accessibilité|Contrastes suffisants, formulaires navigables au clavier (interface caisse)|
|Maintenabilité|Code découpé par module, conventions de nommage documentées, README d'installation|

---

## 5. Architecture générale

### Frontend

- HTML5 / CSS3 / JavaScript Vanilla
- Interface responsive
- Communication avec le backend via HTTP/AJAX ou API REST (JSON)

### Backend

- PHP
- API REST pour les échanges avec le frontend
- Authentification et gestion des sessions
- Règles métier, validation des données, gestion des accès

### Base de données

- MySQL ou MariaDB

### Architecture logique

```mermaid
flowchart TD
    U[Utilisateur] --> F[Frontend<br/>HTML / CSS / JavaScript]
    F -->|HTTP / API REST JSON| B[Backend PHP]
    B --> AUTH[Authentification]
    B --> ART[Gestion des articles]
    B --> STK[Gestion du stock]
    B --> VNT[Gestion des ventes]
    B --> FCT[Facturation]
    B --> DSH[Tableau de bord]
    B --> DB[(MySQL / MariaDB)]
```

### Environnements

|Environnement|Usage|
|---|---|
|Développement (local)|Développement et tests unitaires, données factices|
|Recette / staging|Tests fonctionnels avant mise en production, jeu de données proche du réel|
|Production|Environnement final utilisé par la boutique|

---

## 6. Gestion des utilisateurs

Deux interfaces principales, avec possibilité d'étendre le modèle de rôles (RBAC) au-delà de Admin/Utilisateur si besoin futur (ex. Gérant, Comptable).

### 6.1 Interface Administrateur

- gérer les utilisateurs ;
- ajouter, modifier, désactiver des articles ;
- gérer les catégories ;
- consulter et modifier le stock ;
- consulter toutes les ventes, factures, retours ;
- consulter les statistiques et l'historique ;
- configurer les paramètres de la boutique (TVA, devise, numérotation des factures...).

### 6.2 Interface Utilisateur / Caissier

- consulter les articles disponibles ;
- effectuer une vente ;
- rechercher un article ;
- gérer le panier (ajout, quantité, suppression) ;
- enregistrer le paiement ;
- générer une facture ;
- **initier une demande de retour** (selon permission) ;
- consulter ses propres ventes.

L'utilisateur ne peut pas modifier les paramètres sensibles de l'application.

---

## 7. Module Articles

### Informations principales d'un article

- référence / SKU ;
- code-barres ;
- désignation ;
- catégorie ;
- description ;
- prix d'achat (HT) ;
- prix de vente (HT) ;
- **taux de TVA applicable** ;
- quantité en stock ;
- seuil d'alerte ;
- unité de mesure ;
- fournisseur ;
- statut actif/inactif ;
- date de création / modification.

### Fonctionnalités

- Ajouter, modifier, désactiver un article
- Rechercher et filtrer les articles
- Consulter la fiche d'un article
- Classer par catégorie
- Détecter les articles en stock faible

---

## 8. Module Caisse

### Fonctionnement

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

### Modes de paiement

- espèces ;
- carte bancaire ;
- paiement mobile ;
- autres moyens configurables.

### Validation d'une vente (transaction atomique)

```mermaid
flowchart TD
    V[Vente validée] --> S1[Création de la vente]
    S1 --> S2[Création des lignes de vente]
    S2 --> S3[Déduction du stock]
    S3 --> S4[Génération de la facture numérotée]
    S4 --> S5[Écriture dans audit_logs]
```

> [!warning] Règle importante L'ensemble de l'opération doit être **transactionnelle** (rollback complet en cas d'échec) afin d'éviter qu'une vente soit enregistrée sans mise à jour correcte du stock ou sans facture associée.

### Retours et annulations (nouveau)

- Un retour peut être total ou partiel (par ligne de vente) ;
- Un retour réintègre automatiquement la quantité au stock (mouvement de type "retour") ;
- Un retour génère un avoir ou une facture rectificative ;
- Seul un Administrateur (ou un caissier avec permission explicite) peut valider un retour au-delà d'un délai/montant configurable.

---

## 9. Module Gestion de stock

### Opérations principales

- entrée de stock ;
- sortie de stock ;
- **retour** (nouveau) ;
- ajustement de stock ;
- inventaire ;
- consultation des mouvements et du stock actuel ;
- détection des stocks faibles.

### Exemple de mouvement

```mermaid
flowchart LR
    A[Stock initial: 50] --> B[Vente: -3]
    B --> C[Vente: -5]
    C --> D[Entrée fournisseur: +20]
    D --> E[Stock actuel: 62]
```

Chaque mouvement est enregistré dans un historique (table `stock_movements`), avec type, quantité, référence de l'opération liée (vente, retour, inventaire) et utilisateur responsable.

### Inventaire

Comparaison entre :

- quantité théorique ;
- quantité réellement constatée ;
- écart ;
- justification éventuelle.

---

## 10. Module Facturation

### Contenu de la facture

- numéro de facture (**séquentiel et non modifiable**, conforme aux usages comptables) ;
- date et heure ;
- informations de la boutique (raison sociale, ICE si applicable) ;
- utilisateur / caissier ;
- liste des articles, quantités, prix unitaires HT ;
- **taux et montant de TVA par ligne** ;
- remises éventuelles ;
- montant total HT, TVA, TTC ;
- mode de paiement.

### Actions possibles

- consultation ;
- impression (y compris ticket format imprimante thermique en Priorité 2) ;
- export PDF ;
- génération d'un avoir en cas de retour.

---

## 11. Tableau de bord

### Indicateurs principaux

- chiffre d'affaires du jour / de la période (HT et TTC) ;
- nombre de ventes ;
- panier moyen ;
- nombre d'articles ;
- valeur du stock ;
- produits en rupture / sous seuil d'alerte.

### Statistiques

- évolution des ventes ;
- ventes par période ;
- produits et catégories les plus vendus ;
- répartition des moyens de paiement ;
- évolution du stock ;
- **taux de retours** (nouveau).

---

## 12. Gestion des catégories

Exemples : Boissons, Alimentation, Produits laitiers, Hygiène, Entretien, Épicerie, Autres.

L'administrateur peut créer, modifier, désactiver une catégorie et consulter les articles associés.

---

## 13. Gestion des fournisseurs

Un fournisseur peut contenir : nom, téléphone, adresse, email, informations complémentaires.

Permet d'associer les entrées de stock à un fournisseur et, en Priorité 2, de suivre un historique d'achats par fournisseur.

---

## 14. Gestion des permissions (RBAC)

|Fonctionnalité|Administrateur|Utilisateur|
|---|:-:|:-:|
|Dashboard|Oui|Limité|
|Articles|Oui|Consultation|
|Catégories|Oui|Non|
|Caisse|Oui|Oui|
|Retours|Oui|Selon permission|
|Stock|Oui|Consultation|
|Inventaire|Oui|Non|
|Factures|Oui|Oui|
|Utilisateurs|Oui|Non|
|Fournisseurs|Oui|Non|
|Paramètres (TVA, numérotation...)|Oui|Non|
|Historique|Oui|Limité|

---

## 15. Base de données prévisionnelle

```text
users
roles
categories
products
suppliers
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

### Relations principales

```mermaid
erDiagram
    USERS ||--o{ SALES : effectue
    SALES ||--|{ SALE_ITEMS : contient
    SALE_ITEMS }o--|| PRODUCTS : concerne
    SALES ||--o| INVOICES : genere
    SALES ||--o{ RETURNS : peut_avoir
    RETURNS ||--|{ RETURN_ITEMS : contient
    PRODUCTS }o--|| CATEGORIES : appartient
    PRODUCTS }o--|| SUPPLIERS : fourni_par
    PRODUCTS ||--o{ STOCK_MOVEMENTS : genere
```

Cette structure sera affinée lors de la conception technique (types, contraintes, index).

---

## 16. Spécification API (indicative)

|Endpoint|Méthode|Description|Accès|
|---|---|---|---|
|`/api/auth/login`|POST|Authentification, retourne un token/session|Public|
|`/api/auth/logout`|POST|Déconnexion|Authentifié|
|`/api/products`|GET/POST|Lister / créer un article|Admin (POST), Tous (GET)|
|`/api/products/{id}`|PUT/DELETE|Modifier / désactiver un article|Admin|
|`/api/categories`|GET/POST|Lister / créer une catégorie|Admin|
|`/api/stock/movements`|GET/POST|Consulter / créer un mouvement|Selon rôle|
|`/api/sales`|POST|Enregistrer une vente (transactionnel)|Caissier, Admin|
|`/api/sales/{id}/return`|POST|Créer un retour lié à une vente|Selon permission|
|`/api/invoices/{id}`|GET|Consulter / exporter une facture|Selon rôle|
|`/api/dashboard/summary`|GET|Indicateurs synthétiques|Admin|

Toutes les réponses au format JSON, avec codes HTTP standards (200, 201, 400, 401, 403, 404, 409, 500).

---

## 17. Sécurité

### Authentification

- connexion par identifiant/email et mot de passe ;
- mots de passe hashés (`password_hash`, algorithme bcrypt/argon2) ;
- **politique de mot de passe minimale** (longueur ≥ 8, mélange de caractères) ;
- **limitation des tentatives de connexion** (verrouillage temporaire après N échecs) ;
- gestion des sessions avec expiration ;
- déconnexion explicite ;
- contrôle des permissions à chaque requête.

### Backend

- requêtes préparées PDO ;
- validation des données côté serveur (types, formats, bornes) ;
- protection contre les injections SQL ;
- contrôle des autorisations sur chaque endpoint ;
- protection CSRF sur les formulaires sensibles ;
- limitation des accès aux données sensibles ;
- en-têtes HTTP de sécurité (CSP, X-Frame-Options) en Priorité 2.

### Journalisation (`audit_logs`)

```text
Utilisateur
Action
Module
Objet concerné
Date / heure
Adresse IP
```

---

## 18. Stratégie de tests

|Type|Objectif|Portée|
|---|---|---|
|Tests unitaires (backend)|Vérifier la logique métier (calcul TVA, déduction stock, etc.)|Priorité 1 pour le module Caisse et Stock|
|Tests d'intégration|Vérifier le flux vente → stock → facture|Priorité 1|
|Tests manuels de recette|Valider les parcours Admin et Caissier|Avant chaque mise en production|
|Tests de charge|Vérifier le comportement sous forte volumétrie|Priorité 2|

---

## 19. Interface utilisateur

### Structure générale

```mermaid
flowchart TB
    subgraph Header
        L[Logo / Boutique] --- UI[Utilisateur connecté]
    end
    subgraph Layout
        direction LR
        NAV["Navigation<br/>Dashboard<br/>Caisse<br/>Articles<br/>Stock<br/>Factures<br/>Utilisateurs<br/>Paramètres"]
        CONTENT[Contenu principal]
    end
    Header --> Layout
```

L'interface de caisse doit privilégier la rapidité : recherche produit, ajout au panier, modification de quantité et validation du paiement accessibles en un minimum d'actions (idéalement au clavier pour les caissiers expérimentés).

---

## 20. Contraintes techniques

- Frontend : HTML5 / CSS3 / JavaScript Vanilla (aucune dépendance lourde) ;
- Backend : PHP ;
- Base de données : MySQL ou MariaDB ;
- architecture modulaire, code maintenable ;
- séparation stricte frontend / backend ;
- API pensée pour permettre une évolution future (app mobile, multi-boutique).

---

## 21. Périmètre du MVP

### Priorité 1 — indispensable

- authentification sécurisée ;
- rôles Admin / User ;
- gestion des articles et catégories ;
- caisse et ventes (transactionnel) ;
- mise à jour automatique du stock ;
- factures avec numérotation séquentielle et TVA ;
- dashboard de base.

### Priorité 2 — importante

- retours / annulations ;
- inventaire ;
- fournisseurs ;
- historique des mouvements ;
- statistiques avancées ;
- export PDF, impression ticket ;
- sauvegarde automatique de la base.

### Priorité 3 — évolutions futures

- lecture de codes-barres ;
- gestion multi-boutiques / multi-caisses ;
- gestion avancée des achats ;
- notifications de stock ;
- application mobile ;
- synchronisation cloud ;
- comptabilité avancée.

---

## 22. Exemples de user stories

- _En tant que caissier_, je veux rechercher un article par code-barres pour l'ajouter rapidement au panier sans ralentir le passage en caisse.
- _En tant qu'administrateur_, je veux voir en un coup d'œil les produits sous le seuil d'alerte pour anticiper les commandes fournisseurs.
- _En tant que caissier_, je veux pouvoir traiter un retour partiel sur une vente pour rembourser un client sans annuler toute la transaction.
- _En tant qu'administrateur_, je veux configurer le taux de TVA par défaut pour que toutes les nouvelles factures soient correctement calculées.

---

## 23. Flux principal de fonctionnement

```mermaid
flowchart TD
    ADMIN[Administrateur] --> ART[Articles]
    ADMIN --> STK[Stock]
    ADMIN --> USR[Utilisateurs]
    ART --> CAISSE[Caisse]
    STK --> CAISSE
    CAISSE --> VENTE[Vente]
    VENTE --> STK2[Mise à jour Stock]
    VENTE --> FACT[Facture]
    VENTE --> PAY[Paiement]
    VENTE -.-> RET[Retour éventuel]
    STK2 --> MVT[Mouvements]
    MVT --> DASH[Dashboard]
    FACT --> DASH
```

---

## 24. Résultat attendu

À la fin du projet, l'application fournira une solution centralisée permettant à une boutique ou une supérette de gérer ses produits, ses ventes, sa caisse, ses stocks, ses retours et ses factures conformes.

L'administrateur disposera d'une vision globale de l'activité, tandis que les utilisateurs disposeront d'une interface adaptée à leurs opérations quotidiennes, principalement la vente et la caisse.

L'architecture restera suffisamment modulaire pour permettre l'ajout ultérieur de nouvelles fonctionnalités (multi-boutique, application mobile, comptabilité avancée) sans remettre en cause le noyau de l'application.