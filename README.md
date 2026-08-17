# Cahier des charges — Application de gestion de boutique

> **Projet :** Gestion de boutique / Supérette  
> **Type :** Application web  
> **Frontend :** HTML5 / CSS3 / JavaScript Vanilla  
> **Backend :** PHP Vanilla  
> **Base de données :** MySQL / MariaDB  
> **Architecture :** Client / API / Base de données  
> **Interfaces :** Administrateur / Utilisateur

---

## 1. Présentation du projet

Le projet consiste à concevoir et développer une **application web de gestion de boutique ou de supérette**.

L'application permettra de centraliser les principales opérations quotidiennes d'une boutique :

- gestion des articles ;
    
- gestion de la caisse ;
    
- gestion des ventes ;
    
- gestion du stock ;
    
- inventaire ;
    
- facturation ;
    
- suivi des utilisateurs ;
    
- tableau de bord et statistiques.
    

L'objectif est de proposer une solution **simple, rapide, fiable et évolutive**, adaptée à une petite ou moyenne boutique.

---

# 2. Objectifs du projet

## 2.1 Objectif général

Développer une application permettant au responsable d'une boutique de gérer efficacement ses produits, ses stocks et ses ventes à partir d'une interface web centralisée.

## 2.2 Objectifs spécifiques

L'application devra permettre de :

- gérer le catalogue des produits ;
    
- organiser les produits par catégories ;
    
- enregistrer les entrées et sorties de stock ;
    
- réaliser les ventes depuis une interface de caisse ;
    
- calculer automatiquement les montants ;
    
- enregistrer les paiements ;
    
- générer les factures ;
    
- suivre l'état du stock ;
    
- effectuer des inventaires ;
    
- identifier les produits en rupture ou proches de la rupture ;
    
- suivre le chiffre d'affaires ;
    
- consulter les statistiques ;
    
- gérer les utilisateurs et leurs permissions ;
    
- conserver un historique des opérations importantes.
    

---

# 3. Utilisateurs de l'application

L'application comportera deux profils principaux.

## 3.1 Administrateur

L'administrateur possède les droits de gestion globale de l'application.

### Permissions

- gérer les utilisateurs ;
    
- gérer les articles ;
    
- gérer les catégories ;
    
- gérer les fournisseurs ;
    
- gérer le stock ;
    
- effectuer les inventaires ;
    
- consulter les ventes ;
    
- annuler ou corriger certaines opérations selon les règles définies ;
    
- consulter les factures ;
    
- consulter le tableau de bord ;
    
- consulter les statistiques ;
    
- consulter l'historique ;
    
- modifier les paramètres de la boutique.
    

---

## 3.2 Utilisateur / Caissier

L'utilisateur est principalement destiné aux opérations de vente.

### Permissions

- se connecter ;
    
- consulter les articles ;
    
- rechercher un produit ;
    
- effectuer une vente ;
    
- gérer le panier ;
    
- enregistrer un paiement ;
    
- générer une facture ;
    
- consulter ses ventes ;
    
- consulter certaines informations de stock selon les permissions.
    

### Restrictions

L'utilisateur ne pourra pas :

- gérer les utilisateurs ;
    
- modifier les paramètres système ;
    
- supprimer des produits ;
    
- modifier librement les stocks ;
    
- consulter certaines statistiques administratives.
    

---

# 4. Architecture générale

L'application sera organisée selon une architecture en trois niveaux.

```text
┌──────────────────────────────┐
│           CLIENT             │
│                              │
│ HTML5 + CSS3 + JavaScript    │
│        Vanilla JS            │
└──────────────┬───────────────┘
               │
               │ HTTP / JSON
               ▼
┌──────────────────────────────┐
│           BACKEND            │
│                              │
│          PHP Vanilla         │
│                              │
│ - Authentification           │
│ - API REST                   │
│ - Logique métier             │
│ - Validation                 │
│ - Autorisations              │
└──────────────┬───────────────┘
               │
               │ SQL / PDO
               ▼
┌──────────────────────────────┐
│        BASE DE DONNÉES       │
│                              │
│       MySQL / MariaDB        │
└──────────────────────────────┘
```

---

# 5. Technologies

## 5.1 Frontend

Le frontend sera développé exclusivement avec :

- HTML5 ;
    
- CSS3 ;
    
- JavaScript Vanilla ;
    
- Fetch API ;
    
- JSON ;
    
- éventuellement des bibliothèques JavaScript légères lorsque nécessaire.
    

### Contraintes

Aucun framework frontend lourd ne sera utilisé dans le MVP.

Pas de :

- React ;
    
- Vue ;
    
- Angular ;
    
- Svelte ;
    
- Tailwind CSS.
    

L'objectif est de conserver une application légère et facilement maintenable.

---

## 5.2 Backend

Le backend sera développé avec :

- PHP ;
    
- PDO ;
    
- API REST ;
    
- sessions ou mécanisme d'authentification adapté ;
    
- validation côté serveur.
    

---

## 5.3 Base de données

La base de données sera basée sur :

- MySQL ;
    

ou

- MariaDB.
    

Les échanges avec la base de données seront réalisés avec **PDO et des requêtes préparées**.

---

# 6. Modules fonctionnels

L'application sera organisée autour des modules suivants :

```text
Application
│
├── Authentification
│
├── Dashboard
│
├── Articles
│
├── Catégories
│
├── Caisse
│
├── Ventes
│
├── Stock
│
├── Inventaire
│
├── Facturation
│
├── Fournisseurs
│
├── Utilisateurs
│
├── Historique
│
└── Paramètres
```

---

# 7. Module Authentification

Le système devra permettre aux utilisateurs de s'authentifier.

## Fonctionnalités

- connexion ;
    
- déconnexion ;
    
- gestion de session ;
    
- contrôle du rôle ;
    
- protection des pages ;
    
- protection des endpoints API.
    

## Informations utilisateur

Un utilisateur pourra posséder :

|Champ|Description|
|---|---|
|ID|Identifiant unique|
|Nom|Nom de l'utilisateur|
|Prénom|Prénom|
|Email|Adresse email|
|Téléphone|Numéro de téléphone|
|Mot de passe|Mot de passe hashé|
|Rôle|Admin / User|
|Statut|Actif / Inactif|
|Date création|Date d'inscription|

---

# 8. Module Articles

Le module Articles permettra de gérer tous les produits vendus dans la boutique.

## Informations d'un article

|Champ|Description|
|---|---|
|ID|Identifiant|
|Référence|Code interne|
|Code-barres|Code produit|
|Nom|Nom de l'article|
|Description|Description|
|Catégorie|Catégorie du produit|
|Prix d'achat|Prix d'achat|
|Prix de vente|Prix de vente|
|Stock|Quantité disponible|
|Seuil d'alerte|Niveau minimum|
|Unité|Pièce, kg, litre, etc.|
|Fournisseur|Fournisseur associé|
|Statut|Actif / Inactif|

## Fonctionnalités

- ajouter un article ;
    
- modifier un article ;
    
- consulter un article ;
    
- rechercher un article ;
    
- filtrer les articles ;
    
- désactiver un article ;
    
- gérer les prix ;
    
- gérer les seuils de stock.
    

---

# 9. Module Catégories

Les articles seront organisés par catégories.

### Exemples

- Boissons ;
    
- Produits alimentaires ;
    
- Produits laitiers ;
    
- Hygiène ;
    
- Entretien ;
    
- Épicerie ;
    
- Fruits et légumes ;
    
- Confiserie ;
    
- Autres.
    

## Fonctionnalités

- créer une catégorie ;
    
- modifier une catégorie ;
    
- désactiver une catégorie ;
    
- consulter les articles d'une catégorie.
    

---

# 10. Module Caisse

Le module Caisse sera l'un des modules principaux de l'application.

Il devra être optimisé pour permettre au caissier de réaliser rapidement une vente.

## Processus

```text
Recherche article
       │
       ▼
Ajout au panier
       │
       ▼
Modification quantité
       │
       ▼
Calcul du total
       │
       ▼
Choix du paiement
       │
       ▼
Validation
       │
       ├──────────────┐
       ▼              ▼
Enregistrement      Mise à jour
de la vente         du stock
       │
       ▼
Génération facture
```

## Fonctionnalités

- rechercher un article ;
    
- rechercher par nom ;
    
- rechercher par référence ;
    
- rechercher par code-barres ;
    
- ajouter au panier ;
    
- modifier les quantités ;
    
- supprimer un article ;
    
- afficher le sous-total ;
    
- appliquer une remise selon les permissions ;
    
- afficher le total ;
    
- sélectionner le moyen de paiement ;
    
- valider la vente ;
    
- imprimer la facture.
    

---

# 11. Gestion des paiements

Les moyens de paiement pourront inclure :

- espèces ;
    
- carte bancaire ;
    
- paiement mobile ;
    
- autre.
    

Le système devra enregistrer le moyen de paiement utilisé pour chaque vente.

---

# 12. Module Ventes

Chaque vente devra être enregistrée dans la base de données.

Une vente contiendra notamment :

- numéro de vente ;
    
- utilisateur ;
    
- date et heure ;
    
- montant total ;
    
- remise éventuelle ;
    
- montant payé ;
    
- moyen de paiement ;
    
- statut.
    

Chaque vente sera composée de plusieurs lignes.

```text
VENTE
│
├── Article A × 2
├── Article B × 1
├── Article C × 3
│
└── Total
```

---

# 13. Module Gestion de stock

Le module Stock permettra de connaître à tout moment la quantité disponible pour chaque produit.

## Opérations

- entrée de stock ;
    
- sortie de stock ;
    
- correction ;
    
- retour ;
    
- vente ;
    
- inventaire.
    

## Principe

```text
Stock initial
     │
     ├── Entrée fournisseur
     │       +20
     │
     ├── Vente
     │       -5
     │
     ├── Vente
     │       -3
     │
     └── Ajustement
             +2
             │
             ▼
        Stock actuel
```

Chaque mouvement devra être enregistré.

---

# 14. Alerte de stock

Chaque produit pourra posséder un seuil minimal.

Exemple :

```text
Produit : Eau 1,5 L
Stock : 7
Seuil : 10
```

Le système devra identifier automatiquement le produit comme :

> **Stock faible**

Autres états possibles :

- disponible ;
    
- stock faible ;
    
- rupture de stock ;
    
- produit désactivé.
    

---

# 15. Module Inventaire

L'inventaire permettra de comparer le stock théorique avec le stock réellement constaté.

## Exemple

|Produit|Stock théorique|Stock réel|Écart|
|---|--:|--:|--:|
|Eau|100|98|-2|
|Lait|50|50|0|
|Riz|30|32|+2|

L'administrateur pourra valider l'inventaire.

Les écarts pourront générer automatiquement des mouvements d'ajustement.

---

# 16. Module Facturation

Chaque vente validée pourra générer une facture.

## Informations

La facture devra contenir :

- numéro de facture ;
    
- date ;
    
- heure ;
    
- informations de la boutique ;
    
- utilisateur / caissier ;
    
- articles vendus ;
    
- quantités ;
    
- prix unitaires ;
    
- remises ;
    
- total ;
    
- moyen de paiement.
    

## Fonctionnalités

- consulter une facture ;
    
- rechercher une facture ;
    
- imprimer une facture ;
    
- télécharger une facture PDF ;
    
- consulter l'historique des factures.
    

---

# 17. Module Fournisseurs

Le module Fournisseurs permettra de gérer les fournisseurs de la boutique.

## Informations

- nom ;
    
- entreprise ;
    
- téléphone ;
    
- email ;
    
- adresse ;
    
- description ;
    
- statut.
    

## Fonctionnalités

- ajouter un fournisseur ;
    
- modifier un fournisseur ;
    
- désactiver un fournisseur ;
    
- consulter ses produits ;
    
- associer une entrée de stock à un fournisseur.
    

---

# 18. Dashboard

Le Dashboard permettra à l'administrateur d'obtenir une vue synthétique de l'activité.

## Indicateurs

```text
┌───────────────┐ ┌───────────────┐
│ CA aujourd'hui│ │ Nombre ventes │
│    25 500      │ │      48       │
└───────────────┘ └───────────────┘

┌───────────────┐ ┌───────────────┐
│ Stock produits│ │ Stock faible  │
│      856       │ │      12       │
└───────────────┘ └───────────────┘
```

## Statistiques

Le dashboard pourra afficher :

- chiffre d'affaires du jour ;
    
- chiffre d'affaires de la semaine ;
    
- chiffre d'affaires du mois ;
    
- nombre de ventes ;
    
- panier moyen ;
    
- produits les plus vendus ;
    
- produits en rupture ;
    
- produits en stock faible ;
    
- évolution des ventes ;
    
- ventes par moyen de paiement.
    

---

# 19. Historique / Journalisation

Les opérations importantes devront pouvoir être enregistrées.

### Exemple

```text
Utilisateur : admin
Action      : Modification produit
Produit     : Coca-Cola 33cl
Date        : 15/08/2026 18:42
```

Les actions pourront inclure :

- connexion ;
    
- déconnexion ;
    
- création ;
    
- modification ;
    
- suppression logique ;
    
- vente ;
    
- modification de stock ;
    
- inventaire ;
    
- modification utilisateur.
    

---

# 20. Gestion des permissions

|Fonctionnalité|Admin|User|
|---|:-:|:-:|
|Dashboard|✓|Limité|
|Articles|✓|Consultation|
|Catégories|✓|✗|
|Caisse|✓|✓|
|Ventes|✓|Ses ventes|
|Stock|✓|Consultation|
|Inventaire|✓|✗|
|Factures|✓|✓|
|Fournisseurs|✓|✗|
|Utilisateurs|✓|✗|
|Historique|✓|Limité|
|Paramètres|✓|✗|

---

# 21. Base de données prévisionnelle

Les principales tables envisagées sont :

```text
users
roles
categories
products
suppliers
stock_movements
sales
sale_items
payments
invoices
inventory
inventory_items
settings
audit_logs
```

## Relations principales

```text
users
  │
  └──────── sales
               │
               ├──────── sale_items ─────── products
               │
               └──────── payments
               │
               └──────── invoices


products
   │
   ├──────── categories
   │
   ├──────── suppliers
   │
   └──────── stock_movements


inventory
   │
   └──────── inventory_items
                    │
                    └──────── products
```

> Le modèle relationnel définitif sera réalisé lors de la phase de conception de la base de données.

---

# 22. Sécurité

La sécurité constitue une exigence transversale.

## Backend

L'application devra notamment utiliser :

- PDO ;
    
- requêtes préparées ;
    
- validation des entrées ;
    
- contrôle des permissions ;
    
- gestion sécurisée des sessions ;
    
- hashage des mots de passe ;
    
- contrôle des données côté serveur.
    

## Protection contre les attaques courantes

Le développement devra prendre en compte :

- SQL Injection ;
    
- XSS ;
    
- CSRF ;
    
- Session Hijacking ;
    
- accès non autorisé aux endpoints ;
    
- manipulation des paramètres HTTP.
    

---

# 23. API Backend

Le frontend communiquera avec le backend via une API.

Exemple d'organisation :

```text
/api
│
├── /auth
│   ├── login.php
│   └── logout.php
│
├── /products
│   ├── list.php
│   ├── create.php
│   ├── update.php
│   └── delete.php
│
├── /sales
│   ├── create.php
│   └── list.php
│
├── /stock
│   ├── list.php
│   ├── movement.php
│   └── inventory.php
│
├── /invoices
│   ├── list.php
│   └── view.php
│
└── /dashboard
    └── statistics.php
```

> La structure exacte de l'API sera définie pendant la conception technique.

---

# 24. Interface utilisateur

L'interface devra être :

- moderne ;
    
- claire ;
    
- responsive ;
    
- rapide ;
    
- cohérente ;
    
- adaptée à une utilisation quotidienne.
    

## Interface Admin

```text
┌────────────────────────────────────────────┐
│ Logo Boutique          Admin       Logout   │
├───────────────┬────────────────────────────┤
│ Dashboard     │                            │
│ Articles      │       CONTENU               │
│ Catégories    │       PRINCIPAL             │
│ Caisse        │                            │
│ Ventes        │                            │
│ Stock         │                            │
│ Inventaire    │                            │
│ Factures      │                            │
│ Fournisseurs  │                            │
│ Utilisateurs  │                            │
│ Paramètres    │                            │
└───────────────┴────────────────────────────┘
```

## Interface User

L'interface utilisateur sera simplifiée :

```text
┌────────────────────────────────────────────┐
│ Boutique                 User       Logout  │
├───────────────┬────────────────────────────┤
│ Caisse        │                            │
│ Ventes        │       CONTENU               │
│ Articles      │       PRINCIPAL             │
│ Factures      │                            │
└───────────────┴────────────────────────────┘
```

---

# 25. Contraintes fonctionnelles

L'application devra respecter les règles suivantes :

1. Un utilisateur non authentifié ne peut pas accéder aux interfaces privées.
    
2. Les permissions doivent être vérifiées côté backend.
    
3. Une vente validée doit mettre à jour le stock.
    
4. Une vente ne doit pas être enregistrée si les données sont invalides.
    
5. Un produit inactif ne doit pas pouvoir être vendu.
    
6. Un produit en rupture ne doit pas pouvoir être vendu, sauf autorisation spécifique.
    
7. Chaque vente doit être associée à un utilisateur.
    
8. Chaque mouvement de stock doit être historisé.
    
9. Les factures doivent posséder un numéro unique.
    
10. Les suppressions de données sensibles devront privilégier la désactivation ou la suppression logique.
    

---

# 26. MVP — Première version

Le développement sera réalisé progressivement.

## Phase 1 — Authentification

-  Connexion
    
-  Déconnexion
    
-  Gestion des rôles
    
-  Protection des routes
    
-  Gestion des sessions
    

## Phase 2 — Produits

-  CRUD produits
    
-  Catégories
    
-  Recherche
    
-  Filtres
    
-  Gestion des prix
    
-  Seuil d'alerte
    

## Phase 3 — Caisse

-  Recherche produit
    
-  Panier
    
-  Quantités
    
-  Calcul automatique
    
-  Paiement
    
-  Validation de vente
    

## Phase 4 — Stock

-  Entrées
    
-  Sorties
    
-  Ajustements
    
-  Historique
    
-  Alertes
    
-  Inventaire
    

## Phase 5 — Facturation

-  Génération de facture
    
-  Consultation
    
-  Impression
    
-  Export PDF
    

## Phase 6 — Dashboard

-  CA
    
-  Ventes
    
-  Produits populaires
    
-  Stock faible
    
-  Ruptures
    
-  Statistiques
    

---

# 27. Évolutions futures

Après le MVP, l'application pourra évoluer vers :

- lecture de codes-barres avec scanner ;
    
- gestion de plusieurs boutiques ;
    
- gestion de plusieurs caisses ;
    
- gestion avancée des achats ;
    
- gestion des retours clients ;
    
- gestion des promotions ;
    
- gestion des clients ;
    
- système de fidélité ;
    
- notifications ;
    
- export Excel ;
    
- export PDF avancé ;
    
- statistiques avancées ;
    
- sauvegardes automatiques ;
    
- synchronisation cloud ;
    
- application mobile ;
    
- mode hors ligne ;
    
- gestion comptable.
    

---

# 28. Arborescence technique prévisionnelle

```text
gestion-boutique/
│
├── frontend/
│   ├── index.html
│   ├── login.html
│   │
│   ├── admin/
│   │   ├── dashboard.html
│   │   ├── products.html
│   │   ├── categories.html
│   │   ├── stock.html
│   │   ├── inventory.html
│   │   ├── sales.html
│   │   ├── invoices.html
│   │   ├── suppliers.html
│   │   ├── users.html
│   │   └── settings.html
│   │
│   ├── user/
│   │   ├── dashboard.html
│   │   ├── caisse.html
│   │   ├── sales.html
│   │   └── invoices.html
│   │
│   ├── css/
│   │   ├── main.css
│   │   ├── components.css
│   │   └── responsive.css
│   │
│   └── js/
│       ├── api.js
│       ├── auth.js
│       ├── products.js
│       ├── caisse.js
│       ├── stock.js
│       ├── invoices.js
│       └── dashboard.js
│
├── backend/
│   ├── config/
│   ├── api/
│   ├── controllers/
│   ├── models/
│   ├── services/
│   ├── middleware/
│   └── utils/
│
├── database/
│   ├── schema.sql
│   └── seed.sql
│
└── docs/
    └── cahier-des-charges.md
```

---

# 29. Critères de réussite

Le projet sera considéré comme fonctionnel lorsque les scénarios suivants pourront être réalisés sans erreur :

### Scénario 1 — Création d'un produit

```text
Admin
  ↓
Ajoute un produit
  ↓
Produit enregistré
  ↓
Produit visible dans le catalogue
```

### Scénario 2 — Vente

```text
User
  ↓
Recherche produit
  ↓
Ajoute au panier
  ↓
Valide le paiement
  ↓
Vente enregistrée
  ↓
Stock automatiquement diminué
  ↓
Facture générée
```

### Scénario 3 — Inventaire

```text
Admin
  ↓
Lance un inventaire
  ↓
Saisit les quantités réelles
  ↓
Le système calcule les écarts
  ↓
Admin valide
  ↓
Stock ajusté
  ↓
Mouvement enregistré
```

### Scénario 4 — Dashboard

```text
Ventes enregistrées
        │
        ▼
Calcul des statistiques
        │
        ▼
Dashboard
        │
        ├── Chiffre d'affaires
        ├── Nombre de ventes
        ├── Produits populaires
        ├── Stock faible
        └── Ruptures
```

---

# 30. Conclusion

L'application **Gestion de boutique / Supérette** aura pour objectif de fournir une solution complète mais légère pour la gestion quotidienne d'un commerce.

Le projet sera basé sur une architecture **Frontend Vanilla + Backend PHP + MySQL/MariaDB**, avec une séparation claire entre l'interface utilisateur, l'API métier et la base de données.

Le développement devra commencer par le **MVP**, en donnant la priorité aux fonctionnalités essentielles :

> **Authentification → Articles → Caisse → Ventes → Stock → Facturation → Dashboard**

Cette approche permettra de disposer rapidement d'une première version fonctionnelle tout en conservant une architecture suffisamment propre pour intégrer ultérieurement les fonctionnalités avancées.