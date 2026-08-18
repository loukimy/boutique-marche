# Design — Application de Gestion de Boutique / Supérette

> Document de design UI/UX avec wireframes, spécifications d'interfaces et
> direction visuelle. Conçu pour Obsidian avec diagrammes Mermaid natifs.

---

## 1. Direction visuelle

### 1.1 Palette de couleurs

| Rôle | Couleur | Code | Usage |
|---|---|---|---|
| Primaire | Bleu profond | `#1E3A5F` | Actions principales, en-têtes, sidebar |
| Primaire clair | Bleu moyen | `#2D5F8A` | Hover, états actifs |
| Fond | Gris très clair | `#F7F8FA` | Arrière-plan général |
| Surface | Blanc | `#FFFFFF` | Cartes, modales, formulaires |
| Succès | Vert | `#2FA84F` | Validations, badges positifs, stock OK |
| Erreur | Rouge | `#E5484D` | Alertes critiques, erreurs, stock nul |
| Avertissement | Orange | `#F5A623` | Stock faible, warnings |
| Texte principal | Noir doux | `#1A1A2E` | Titres, texte principal |
| Texte secondaire | Gris | `#6B7280` | Labels, descriptions, metadata |
| Bordure | Gris clair | `#E5E7EB` | Séparateurs, bordures de tableau |

### 1.2 Typographie

| Élément | Police | Taille | Poids |
|---|---|---|---|
| Titres (h1) | Inter / Roboto | 24px | Bold (700) |
| Titres (h2) | Inter / Roboto | 20px | SemiBold (600) |
| Corps de texte | Inter / Roboto | 14px | Regular (400) |
| Labels | Inter / Roboto | 12px | Medium (500) |
| Montants / KPI | Inter / Roboto | 28-32px | Bold (700) |
| Badges | Inter / Roboto | 11px | SemiBold (600) |

### 1.3 Composants UI

```mermaid
flowchart LR
    subgraph CARTES["Cartes KPI"]
        direction LR
        K1["ICONE<br/>Valeur<br/>Label + variation %"]
    end

    subgraph BOUTONS["Boutons"]
        direction LR
        B1["Primaire<br/>pleine largeur"]
        B2["Secondaire<br/>outline"]
        B3["Danger<br/>rouge"]
        B4["Icône seul<br/>actions ligne"]
    end

    subgraph FORMULAIRES["Champs de formulaire"]
        direction LR
        F1["Input texte<br/>label + bordure grise"]
        F2["Select / dropdown<br/>liste déroulante"]
        F3["Toggle<br/>actif/inactif"]
        F4["Upload image<br/>zone cliquable + aperçu"]
    end

    subgraph TABLEAUX["Tableaux"]
        direction LR
        T1["En-tête grisé<br/>tri activable"]
        T2["Ligne hover<br/>fond légèrement coloré"]
        T3["Badge statut<br/>colored pill"]
        T4["Actions<br/>icônes modif/suppr"]
    end
```

**Règles de composants :**
- Coins arrondis : `8px` partout
- Ombres légères sur les cartes : `box-shadow: 0 1px 3px rgba(0,0,0,0.1)`
- Transitions : `0.2s ease` sur les hover
- Espacement standard : `8px`, `16px`, `24px`, `32px`

### 1.4 Règles d'accessibilité et responsive

| Règle | Détail |
|---|---|
| Contraste texte/fond | Minimum 4.5:1 (WCAG AA) |
| Taille clic cible | Minimum 44x44px pour les boutons |
| Navigation clavier | Tous les formulaires et la caisse navigables au clavier |
| Focus visible | Outline bleu sur l'élément focus |
| Responsive | Desktop (≥1280px) et tablette (≥1024px) |
| Sidebar | Fixe à gauche sur desktop, rétractable sur tablette |

---

## 2. Architecture des écrans

### 2.1 Navigation globale

```mermaid
flowchart TD
    LOGIN["Login"]
    LOGIN -->|"Admin"| DASH_A["Dashboard Admin"]
    LOGIN -->|"Caissier"| DASH_C["Dashboard Caissier"]

    DASH_A --> ARTICLES["Articles"]
    DASH_A --> CATEGORIES["Catégories"]
    DASH_A --> CAISSE_A["Caisse / POS"]
    DASH_A --> STOCK["Stock"]
    DASH_A --> FACTURES["Factures"]
    DASH_A --> RETOURS["Retours"]
    DASH_A --> FOURNISSEURS["Fournisseurs"]
    DASH_A --> UTILISATEURS["Utilisateurs"]
    DASH_A --> PARAMETRES["Paramètres"]
    DASH_A --> HISTORIQUE["Historique / Audit"]

    DASH_C --> CAISSE_C["Caisse / POS"]
    DASH_C --> ARTICLES_C["Articles (lecture)"]
    DASH_C --> FACTURES_C["Factures"]
    DASH_C --> RETOURS_C["Retours (selon permission)"]

    CAISSE_A --> CONFIRM["Confirmation vente"]
    CAISSE_C --> CONFIRM

    STOCK --> STOCK_MVT["Mouvements"]
    STOCK --> STOCK_INV["Inventaire"]

    ARTICLES --> ARTICLE_FORM["Formulaire article"]
    CATEGORIES --> CAT_FORM["Formulaire catégorie"]
    FOURNISSEURS --> FOURN_FORM["Formulaire fournisseur"]
    UTILISATEURS --> USER_FORM["Formulaire utilisateur"]
    RETOURS --> RETOUR_FORM["Formulaire retour"]
    FACTURES --> FACTURE_DETAIL["Détail facture"]
```

### 2.2 Arbre des écrans

```text
Application
├── Login (public)
├── Dashboard
│   ├── Admin — KPI, graphiques, alertes stock
│   └── Caissier — stats personnelles, raccourci caisse
├── Caisse / POS (fullscreen, sans sidebar classique)
│   └── Confirmation / Ticket
├── Articles
│   ├── Liste (recherche, filtres, tableau)
│   └── Formulaire (ajout / modification)
├── Catégories
│   └── Grille de cartes
├── Stock
│   ├── Onglet Mouvements (tableau + filtres)
│   └── Onglet Inventaire (comparatif + validation)
├── Factures
│   ├── Liste (recherche, filtres, tableau)
│   └── Détail (vue document)
├── Retours
│   ├── Liste
│   └── Formulaire retour (2 étapes)
├── Fournisseurs
│   └── Liste + formulaire
├── Utilisateurs (Admin)
│   └── Liste + formulaire avec permissions RBAC
├── Paramètres (Admin)
│   └── Sous-sections (boutique, facturation, sécurité, paiements)
└── Historique / Audit (Admin, lecture seule)
```

---

## 3. Écrans détaillés

### 3.1 Écran de connexion (Login)

#### Description
Page publique, pas de sidebar. Design épuré et centré.

#### Wireframe

```mermaid
flowchart TD
    subgraph PAGE["Page Login — plein écran"]
        direction TB
        subgraph LEFT["Moitié gauche — branding"]
            L1["Logo boutique"]
            L2["Illustration commerce"]
            L3["Texte promotionnel"]
        end
        subgraph RIGHT["Moitié droite — formulaire"]
            R1["Titre : Connexion"]
            R2["Champ : Identifiant ou email"]
            R3["Champ : Mot de passe + icône œil"]
            R4["Case : Se souvenir de moi"]
            R5["Lien : Mot de passe oublié ?"]
            R6["Bouton : Se connecter (pleine largeur, bleu)"]
            R7["Message d'erreur (si échec)"]
        end
    end
```

#### Comportements

| État | Affichage |
|---|---|
| Par défaut | Formulaire vide, pas de message |
| Échec d'authentification | Message rouge discret sous les champs : « Identifiants invalides » |
| Compte verrouillé | Message orange : « Compte temporairement verrouillé. Réessayez dans X minutes. » |
| Loading | Bouton « Connexion... » désactivé avec spinner |
| Succès | Redirection vers Dashboard (Admin) ou Caisse (Caissier) |

#### Règles
- Pas de sidebar ni de navigation
- Le formulaire est centré verticalement et horizontalement
- Sur tablette : le panneau branding est masqué, formulaire seul centré
- Entrée dans le champ mot de passe déclenche la validation au clavier (Enter)

---

### 3.2 Dashboard Administrateur

#### Description
Vue d'ensemble complète avec KPI, graphiques et alertes. Sidebar visible.

#### Wireframe

```mermaid
flowchart TD
    subgraph LAYOUT["Layout"]
        direction LR
        subgraph SIDEBAR["Sidebar gauche fixe"]
            SB0["Logo boutique"]
            SB1["Dashboard ✓"]
            SB2["Caisse"]
            SB3["Articles"]
            SB4["Catégories"]
            SB5["Stock"]
            SB6["Factures"]
            SB7["Retours"]
            SB8["Fournisseurs"]
            SB9["Utilisateurs"]
            SB10["Paramètres"]
            SB11["Historique"]
            SB12["---"]
            SB13["Admin Connecté"]
            SB14["Déconnexion"]
        end
        subgraph CONTENT["Contenu principal"]
            direction TB
            HEADER["En-tête : Dashboard | Admin connecté | Déconnexion"]
            subgraph KPIS["4 cartes KPI"]
                K1["CA du jour<br/>25 500 MAD<br/>+12% vs hier"]
                K2["Ventes<br/>48<br/>+5% vs hier"]
                K3["Panier moyen<br/>531 MAD<br/>-2% vs hier"]
                K4["Valeur stock<br/>186 200 MAD"]
            end
            subgraph GRAPHS["Graphiques"]
                G1["Courbe : Évolution ventes 30j"]
                G2["Camembert : Ventes par catégorie"]
            end
            subgraph TABLES["Tableaux compacts"]
                T1["Produits sous seuil d'alerte<br/>(badge rouge/orange)"]
                T2["Top 10 produits vendus"]
            end
        end
    end
```

#### Comportements
- Les KPI affichent la variation (%) par rapport à la veille (vert si positif, rouge si négatif)
- Le graphique de ventes est filtrable par période (7j, 30j, 90j)
- Le tableau « produits sous seuil » est cliquable → redirige vers Stock avec filtre
- Les données se rechargent toutes les 60 secondes (ou au clic sur un bouton refresh)

---

### 3.3 Dashboard Caissier

#### Description
Version simplifiée avec stats personnelles et raccourci caisse.

#### Wireframe

```mermaid
flowchart TD
    subgraph LAYOUT["Layout"]
        direction LR
        subgraph SIDEBAR["Sidebar (entrées limitées)"]
            SB1["Dashboard ✓"]
            SB2["Caisse"]
            SB3["Articles (lecture)"]
            SB4["Factures"]
            SB5["Retours"]
            SB6["---"]
            SB7["Caissier Connecté"]
            SB8["Déconnexion"]
        end
        subgraph CONTENT["Contenu"]
            direction TB
            HEADER["Dashboard — Bonjour, Prénom"]
            subgraph RACCOURCI["Bloc central"]
                RC1["GRAND BOUTON : Ouvrir la caisse"]
            end
            subgraph STATS["Stats personnelles"]
                S1["Mes ventes du jour<br/>12 ventes — 6 370 MAD"]
                S2["Mon panier moyen<br/>531 MAD"]
                S3["Mes transactions<br/>15 aujourd'hui"]
            end
        end
    end
```

#### Comportements
- Le bouton « Ouvrir la caisse » est le focus principal, centré et large
- Les stats sont personnelles (filtrées par `user_id` connecté)
- Pas d'accès aux stats globales ni aux alertes stock avancées

---

### 3.4 Liste des articles

#### Description
Tableau de recherche et gestion des articles avec filtres et actions rapides.

#### Wireframe

```mermaid
flowchart TD
    subgraph SCREEN["Écran Articles"]
        direction TB
        HEADER["Titre : Articles | Bouton : + Ajouter un article"]
        subgraph FILTRES["Barre de filtres"]
            direction LR
            F1["🔍 Recherche (nom / référence / code-barres)"]
            F2["Filtre catégorie ▼"]
            F3["Filtre statut ▼ (Actif / Inactif)"]
        end
        subgraph TABLE["Tableau des articles"]
            direction TB
            TH["Image | Réf | Désignation | Catégorie | Prix vente | Stock | Statut | Actions"]
            TR1["📷 | ART001 | Coca-Cola 33cl | Boissons | 8.00 | 150 ✓ | Actif | ✏️ 🚫"]
            TR2["📷 | ART002 | Eau 1.5L | Boissons | 5.00 | 3 ⚠️ | Actif | ✏️ 🚫"]
            TR3["📷 | ART003 | Savon Mains | Hygiène | 12.00 | 0 ✗ | Inactif | ✏️ 🔄"]
        end
        PAGINATION["Pagination : « 1 2 3 ... 12 »"]
    end
```

#### Comportements

| Élément | Comportement |
|---|---|
| Recherche | Recherche instantanée (debounce 300ms) |
| Badge stock vert | Stock > seuil d'alerte |
| Badge stock orange | Stock ≤ seuil d'alerte |
| Badge stock rouge | Stock = 0 (rupture) |
| Ligne hover | Fond gris clair, souligner la ligne |
| Bouton ✏️ | Ouvre le formulaire de modification (modale ou panneau latéral) |
| Bouton 🚫 / 🔄 | Désactive ou réactive le produit (confirmation requise) |
| Image miniature | 40x40px, crop rond, placeholder si pas d'image |
| Pagination | 20 lignes par page |

---

### 3.5 Formulaire Article (ajout / modification)

#### Description
Modale ou panneau latéral droit. Champs organisés en deux colonnes.

#### Wireframe

```mermaid
flowchart TD
    subgraph MODAL["Modale : Ajouter / Modifier un article"]
        direction TB
        TITLE["Titre : Nouvel article / Modifier article"]
        subgraph COLS["Contenu en 2 colonnes"]
            direction LR
            subgraph COL1["Colonne gauche"]
                C1["Image du produit<br/>(zone upload + aperçu)"]
                C2["Référence / SKU *"]
                C3["Code-barres"]
                C4["Désignation *"]
                C5["Description (textarea)"]
                C6["Catégorie (dropdown) *"]
                C7["Fournisseur (dropdown)"]
            end
            subgraph COL2["Colonne droite"]
                C8["Prix d'achat HT *"]
                C9["Prix de vente HT *"]
                C10["Taux de TVA (dropdown, défaut 20%)"]
                C11["Quantité en stock"]
                C12["Seuil d'alerte (défaut 5)"]
                C13["Unité de mesure (dropdown)"]
                C14["Statut : Actif / Inactif (toggle)"]
            end
        end
        ACTIONS["Boutons : Annuler | Enregistrer"]
    end
```

#### Comportements
- Les champs marqués `*` sont obligatoires
- L'upload d'image accepte JPG, PNG, max 2 Mo. Miniature générée automatiquement
- La validation se fait à la soumission (pas en temps réel)
- En cas d'erreur : les champs erronnés sont soulignés en rouge avec message
- Après enregistrement : modale se ferme, notification toast « Article enregistré », retour à la liste

---

### 3.6 Gestion des Catégories

#### Description
Grille de cartes visuelles, pas un tableau classique.

#### Wireframe

```mermaid
flowchart TD
    subgraph SCREEN["Écran Catégories"]
        direction TB
        HEADER["Titre : Catégories | Bouton : + Nouvelle catégorie"]
        subgraph GRID["Grille de cartes"]
            direction LR
            CARD1["🔵 Boissons<br/>42 articles<br/>✏️ 🚫 👁️"]
            CARD2["🟢 Alimentation<br/>86 articles<br/>✏️ 🚫 👁️"]
            CARD3["🟡 Produits laitiers<br/>23 articles<br/>✏️ 🚫 👁️"]
            CARD4["🔴 Hygiène<br/>31 articles<br/>✏️ 🚫 👁️"]
            CARD5["🟣 Entretien<br/>18 articles<br/>✏️ 🚫 👁️"]
            CARD6["⬜ Autres<br/>12 articles<br/>✏️ 🚫 👁️"]
        end
    end
```

#### Comportements
- Chaque carte affiche la couleur associée, le nom et le nombre d'articles
- Le clic sur 👁️ ouvre la liste des articles filtrée par cette catégorie
- La modale d'ajout/modification contient juste : nom + sélecteur de couleur/icône
- Désactiver une catégorie ne supprime pas les articles associés

---

### 3.7 Module Caisse (POS)

#### Description
Interface plein écran optimisée pour la rapidité. Pas de sidebar classique. Layout en 2 colonnes.

#### Wireframe

```mermaid
flowchart TD
    subgraph POS["POS — Plein écran"]
        direction TB
        TOPBAR["← Retour menu | CAISSE | Nom caissier"]

        subgraph MAIN["Layout 2 colonnes"]
            direction LR

            subgraph LEFT["Colonne gauche — Produits (65%)"]
                direction TB
                SEARCH["🔍 Rechercher un produit ou scanner code-barres"]
                subgraph TABS["Onglets catégories"]
                    T1["Boissons"] ~~~ T2["Alimentation"] ~~~ T3["Hygiène"] ~~~ T4["Tout"]
                end
                subgraph GRID["Grille de boutons produits"]
                    direction LR
                    P1["🧃 Coca 33cl<br/>8.00 MAD"]
                    P2["💧 Eau 1.5L<br/>5.00 MAD"]
                    P3["🥛 Lait 1L<br/>12.00 MAD"]
                    P4["🧴 Savon<br/>12.00 MAD"]
                    P5["..."]
                end
            end

            subgraph RIGHT["Colonne droite — Panier (35%)"]
                direction TB
                CART_TITLE["Panier (3 articles)"]
                subgraph ITEMS["Articles du panier"]
                    I1["Coca 33cl<br/>×2  [−][+]  16.00  🗑️"]
                    I2["Eau 1.5L<br/>×1  [−][+]  5.00  🗑️"]
                    I3["Savon<br/>×1  [−][+]  12.00  🗑️"]
                end
                TOTALS["Sous-total HT: 33.00<br/>TVA (20%): 6.60<br/>Remise: -0.00<br/>━━━━━━━━━━<br/>TOTAL TTC: 39.60"]
                PAYMENT["Mode de paiement :<br/>[💵 Espèces] [💳 Carte] [📱 Mobile]"]
                BTN_VALID["✅ Valider le paiement"]
            end
        end
    end
```

#### Comportements

| Élément | Comportement |
|---|---|
| Barre de recherche | Focus automatique au chargement, accepte nom/réf/code-barres |
| Scan code-barres | Si scanner USB, le champ reçoit le code et cherche automatiquement |
| Boutons produits | Clic = ajout au panier (quantité 1). Si déjà présent, incrémente |
| Sélecteur quantité | [−] décrémente, [+] incrémente. Si qty=0, article retiré du panier |
| 🗑️ | Supprime la ligne du panier (confirmation si qty>1) |
| Remise | Affichée uniquement si l'utilisateur a la permission `remise` |
| Mode paiement | Sélection unique, bouton segmenté. Le bouton « Valider » est grisé si aucun mode sélectionné |
| Validation | Ouvre la modale de confirmation (écran 3.8) |
| Raccourci clavier | F2 = nouveau panier, F3 = recherche, F4 = valider |

---

### 3.8 Confirmation de vente / Ticket

#### Description
Modale après validation réussie. Affiche le récapitulatif et les actions post-vente.

#### Wireframe

```mermaid
flowchart TD
    subgraph MODAL["Modale confirmation vente"]
        direction TB
        ICON["✅ Icône succès verte"]
        MSG["Vente enregistrée avec succès"]
        NUM["Facture : FAC-2026-001458"]
        subgraph TICKET["Aperçu ticket (cadre pointillé)"]
            TK1["BOUTIQUE XYZ"]
            TK2["Date: 18/08/2026 14:32"]
            TK3["Caissier: Ahmed"]
            TK4["━━━━━━━━━━━━━━━━━"]
            TK5["Coca 33cl ×2    16.00"]
            TK6["Eau 1.5L ×1     5.00"]
            TK7["Savon ×1        12.00"]
            TK8["━━━━━━━━━━━━━━━━━"]
            TK9["TOTAL: 39.60 MAD"]
            TK10["Paiement: Carte"]
        end
        ACTIONS["[🖨️ Imprimer] [📧 Envoyer email] [🛒 Nouvelle vente]"]
    end
```

#### Comportements
- Le bouton « Nouvelle vente » est le focus principal (bleu, pleine largeur)
- « Imprimer » envoie le ticket à l'imprimante thermique (Priorité 2)
- « Envoyer email » ouvre une modale pour saisir l'email du client
- La modale se ferme automatiquement après 30 secondes d'inactivité

---

### 3.9 Stock — Mouvements

#### Description
Tableau historique des mouvements de stock avec filtres avancés.

#### Wireframe

```mermaid
flowchart TD
    subgraph SCREEN["Écran Stock — Onglet Mouvements"]
        direction TB
        HEADER["Titre : Stock | [Mouvements] [Inventaire]"]
        subgraph FILTRES["Filtres"]
            direction LR
            F1["Type ▼ (Entrée / Sortie / Retour / Ajustement)"]
            F2["Article 🔍"]
            F3["Période 📅"]
            F4["+ Nouveau mouvement"]
        end
        subgraph TABLE["Tableau"]
            TH["Date | Article | Type | Qté | Résultat | Utilisateur | Réf"]
            TR1["18/08 14:32 | Coca 33cl | 🔵 Entrée +20 | +20 | 170 | Admin | Fourn. X"]
            TR2["18/08 12:15 | Eau 1.5L | 🔴 Sortie -5 | -5 | 45 | Ahmed | Motif: cassé"]
            TR3["18/08 10:00 | Savon | 🟡 Retour +2 | +2 | 33 | Sara | Vente #145"]
            TR4["17/08 18:00 | Lait 1L | 🟠 Ajustement +3 | +3 | 53 | Admin | Inventaire"]
        end
    end
```

#### Comportements
- Les badges type sont colorés : 🔵 Entrée (bleu), 🔴 Sortie (rouge), 🟡 Retour (orange), 🟠 Ajustement (violet)
- Le bouton « Nouveau mouvement » ouvre un formulaire : sélection article, type, quantité, motif/référence
- Le tri est possible sur toutes les colonnes
- Les données sont en lecture seule (pas de modification d'un mouvement existant)

---

### 3.10 Stock — Inventaire

#### Description
Interface de comptage physique avec comparaison au stock théorique.

#### Wireframe

```mermaid
flowchart TD
    subgraph SCREEN["Écran Stock — Onglet Inventaire"]
        direction TB
        HEADER["Titre : Inventaire | [Mouvements] [Inventaire]"]
        ACTION["Bouton : + Démarrer un nouvel inventaire"]
        subgraph TABLE["Tableau inventaire en cours"]
            TH["Article | Stock théorique | Quantité réelle | Écart | Justification"]
            TR1["Coca 33cl | 150 | [148] | -2 🔴 | [Perte 2 caisses]"]
            TR2["Eau 1.5L | 48 | [48] | 0 🟢 | —"]
            TR3["Savon | 33 | [35] | +2 🟢 | [Surcomptage]"]
        end
        TOTALS["Écarts : 2 négatifs, 0 positifs"]
        ACTIONS["[Annuler] [Valider l'inventaire → ajuste le stock]"]
    end
```

#### Comportements
- Les champs « Quantité réelle » sont éditables (input number)
- L'écart est calculé automatiquement : `réelle - théorique`
- L'écart est coloré : 🟢 (0 ou positif), 🔴 (négatif)
- La justification est requise si l'écart est négatif
- « Valider l'inventaire » génère les mouvements `ajustement` dans `stock_movements`
- Un inventaire validé ne peut pas être modifié

---

### 3.11 Fournisseurs

#### Description
Tableau de gestion des fournisseurs avec formulaire d'ajout.

#### Wireframe

```mermaid
flowchart TD
    subgraph SCREEN["Écran Fournisseurs"]
        direction TB
        HEADER["Titre : Fournisseurs | Bouton : + Ajouter un fournisseur"]
        subgraph TABLE["Tableau"]
            TH["Nom | Téléphone | Email | Adresse | Produits | Actions"]
            TR1["DistriPalme | 0612345678 | contact@distri.ma | Casablanca | 24 | ✏️ 📋"]
            TR2["EauxPlus | 0698765432 | info@eaux.ma | Rabat | 8 | ✏️ 📋"]
        end
    end
```

#### Comportements
- Le bouton ✏️ ouvre la modale de modification
- Le bouton 📋 affiche l'historique des achats / entrées de stock liées à ce fournisseur (Priorité 2)
- La modale d'ajout contient : nom, téléphone, adresse, email, informations complémentaires

---

### 3.12 Factures — Liste

#### Description
Tableau consultatif des factures avec filtres et actions d'export.

#### Wireframe

```mermaid
flowchart TD
    subgraph SCREEN["Écran Factures"]
        direction TB
        HEADER["Titre : Factures"]
        subgraph FILTRES["Filtres"]
            direction LR
            F1["🔍 Numéro de facture"]
            F2["Période 📅"]
            F3["Caissier ▼"]
            F4["Mode paiement ▼"]
            F5["Type ▼ (Facture / Avoir)"]
        end
        subgraph TABLE["Tableau"]
            TH["N° Facture | Date | Caissier | HT | TVA | TTC | Paiement | Type | Actions"]
            TR1["FAC-001458 | 18/08 | Ahmed | 33.00 | 6.60 | 39.60 | Carte | Facture | 👁️ 🖨️ 📥"]
            TR2["AVO-000023 | 18/08 | Ahmed | 12.00 | 2.40 | 14.40 | Carte | Avoir | 👁️ 🖨️ 📥"]
        end
    end
```

#### Comportements
- 👁️ = Voir le détail (écran 3.13)
- 🖨️ = Imprimer
- 📥 = Exporter en PDF
- Les avoirs sont affichés en alternance visuelle (fond légèrement different)
- La recherche par numéro est instantanée

---

### 3.13 Facture — Détail

#### Description
Vue document formelle de la facture, prête à l'impression.

#### Wireframe

```mermaid
flowchart TD
    subgraph PAGE["Détail facture"]
        direction TB
        subgraph HEADER_DOC["En-tête document"]
            direction LR
            LOGO["Logo boutique"]
            INFO_BOUTIQUE["Boutique XYZ<br/>123 Rue Principale<br/>Casablanca<br/>ICE: 12345678"]
            INFO_FACTURE["Facture N° FAC-2026-001458<br/>Date: 18/08/2026 14:32<br/>Caissier: Ahmed Benali"]
        end
        subgraph TABLEAU["Tableau des articles"]
            TH["Désignation | Qty | Prix unit. HT | TVA % | TVA amt | Total ligne"]
            TR1["Coca-Cola 33cl | 2 | 8.00 | 20% | 3.20 | 19.20"]
            TR2["Eau 1.5L | 1 | 5.00 | 20% | 1.00 | 6.00"]
            TR3["Savon Mains | 1 | 12.00 | 20% | 2.40 | 14.40"]
        end
        subgraph TOTAUX["Totaux"]
            TT1["Sous-total HT: 49.60"]
            TT2["Total TVA: 6.60"]
            TT3["TOTAL TTC: 56.00"]
            TT4["Mode de paiement: Carte bancaire"]
        end
        subgraph ACTIONS["Actions"]
            A1["[🖨️ Imprimer] [📥 PDF] [🔄 Créer un avoir / retour]"]
        end
    end
```

#### Comportements
- La vue est imprimable (CSS print optimisé)
- Le bouton « Créer un avoir / retour » redirige vers l'écran Retours (3.14) avec la facture pré-sélectionnée
- Le PDF est généré côté backend et téléchargé automatiquement

---

### 3.14 Retours

#### Description
Gestion des retours avec flux en 2 étapes : recherche facture → sélection lignes.

#### Wireframe

```mermaid
flowchart TD
    subgraph SCREEN["Écran Retours"]
        direction TB
        HEADER["Titre : Retours | + Nouveau retour"]
        subgraph LISTE["Liste des retours existants"]
            LT["TH: Date | Facture | Articles | Montant | Caissier | Statut"]
            LR1["18/08 | FAC-00145 | Coca ×2 | 16.00 | Sara | ✅ Validé"]
            LR2["17/08 | FAC-00138 | Savon ×1 | 12.00 | Ahmed | ⏳ En attente"]
        end
    end

    subgraph FORM["Formulaire retour — Étape 1"]
        direction TB
        F_TITLE["Rechercher la facture d'origine"]
        F_SEARCH["🔍 Numéro de facture"]
        F_RESULT["Facture FAC-2026-00145 trouvée<br/>Date: 17/08/2026 | Montant: 56.00 MAD"]
    end

    subgraph FORM2["Formulaire retour — Étape 2"]
        direction TB
        F2_TITLE["Sélectionner les lignes à retourner"]
        subgraph LIGNES["Lignes de la facture"]
            direction TB
            L1["☑️ Coca-Cola 33cl ×2 (max: 2) | [−][2][+] | 16.00"]
            L2["☐ Eau 1.5L ×1 (max: 1) | [−][0][+] | 0.00"]
            L3["☐ Savon ×1 (max: 1) | [−][0][+] | 0.00"]
        end
        MONTANT["Montant à rembourser : 16.00 MAD"]
        MOTIF["Motif (optionnel) : Produit défectueux"]
        BTN["[Annuler] [Valider le retour]"]
    end
```

#### Comportements
- La recherche de facture accepte le numéro exact
- Seules les lignes dont la quantité restante (vendue - déjà retournée) est > 0 sont affichées
- Le sélecteur de quantité ne peut pas dépasser la quantité max retournable par ligne
- Le montant est recalculé en temps réel
- Après validation : mouvement stock `retour`, avoir généré, entrée dans `audit_logs`
- Si l'utilisateur n'a pas la permission `retour`, un message « Demande envoyée à l'administrateur » s'affiche

---

### 3.15 Gestion des Utilisateurs

#### Description
Tableau de gestion des comptes avec formulaire incluant les permissions RBAC.

#### Wireframe

```mermaid
flowchart TD
    subgraph SCREEN["Écran Utilisateurs"]
        direction TB
        HEADER["Titre : Utilisateurs | + Ajouter un utilisateur"]
        subgraph TABLE["Tableau"]
            TH["Avatar | Nom | Email | Rôle | Statut | Créé le | Actions"]
            TR1["👤 | Ahmed B. | ahmed@boutique.ma | Admin | 🟢 Actif | 01/01 | ✏️ 🚫 🔑"]
            TR2["👤 | Sara M. | sara@boutique.ma | Caissier | 🟢 Actif | 15/03 | ✏️ 🚫 🔑"]
            TR3["👤 | Youssef K. | youssef@boutique.ma | Caissier | 🔴 Inactif | 20/06 | ✏️ 🔄 🔑"]
        end
    end

    subgraph MODAL["Modale : Ajouter / Modifier"]
        direction TB
        M1["Nom *"]
        M2["Prénom *"]
        M3["Email *"]
        M4["Téléphone"]
        M5["Mot de passe (ajout) / Nouveau mot de passe (modif)"]
        M6["Rôle ▼ (Administrateur / Caissier)"]
        M7["Permissions spécifiques :"]
        M8["☑️ Autoriser les retours"]
        M9["☑️ Autoriser les remises"]
        M10["Statut : Actif / Inactif (toggle)"]
    end
```

#### Comportements
- 🔑 = Réinitialiser le mot de passe (modale avec mot de passe temporaire)
- 🚫 = Désactiver (confirmation requise)
- 🔄 = Réactiver
- Les permissions « retours » et « remises » n'apparaissent que pour le rôle Caissier
- Pour le rôle Admin, toutes les permissions RBAC sont accordées automatiquement
- L'ajout génère une entrée dans `audit_logs`

---

### 3.16 Paramètres

#### Description
Page organisée en sous-sections avec navigation verticale interne.

#### Wireframe

```mermaid
flowchart TD
    subgraph SCREEN["Écran Paramètres"]
        direction LR
        subgraph NAV["Menu latéral"]
            N1["🏪 Informations boutique"]
            N2["📄 Facturation"]
            N3["🔒 Sécurité"]
            N4["💳 Modes de paiement"]
        end
        subgraph CONTENT["Contenu"]
            direction TB
            subgraph SEC1["Informations boutique"]
                S1["Nom de la boutique"]
                S2["Adresse"]
                S3["Téléphone"]
                S4["Email"]
                S5["Logo (upload)"]
                S6["ICE / Identifiant fiscal"]
            end
            subgraph SEC2["Facturation"]
                F1["Taux de TVA par défaut (%)"]
                F2["Format numérotation factures"]
                F3["Prochain numéro"]
                F4["Devise"]
            end
            subgraph SEC3["Sécurité"]
                SE1["Durée session (minutes)"]
                SE2["Nombre max tentatives"]
                SE3["Durée verrouillage (minutes)"]
            end
            subgraph SEC4["Modes de paiement"]
                P1["☑️ Espèces"]
                P2["☑️ Carte bancaire"]
                P3["☑️ Paiement mobile"]
                P4["☐ Autre"]
            end
            BTN["Enregistrer les modifications"]
        end
    end
```

#### Comportements
- Seul l'Admin a accès à cette page
- Chaque section a son propre bouton « Enregistrer »
- La modification de la numérotation ne réinitialise pas le compteur existant
- Les changements de sécurité prennent effet à la prochaine connexion

---

### 3.17 Historique / Journal d'Audit

#### Description
Journal de toutes les opérations importantes. Lecture seule.

#### Wireframe

```mermaid
flowchart TD
    subgraph SCREEN["Écran Historique"]
        direction TB
        HEADER["Titre : Historique / Journal d'audit"]
        subgraph FILTRES["Filtres"]
            direction LR
            F1["Utilisateur ▼"]
            F2["Module ▼ (Articles, Stock, Ventes...)"]
            F3["Action ▼ (Création, Modification, Suppression...)"]
            F4["Période 📅"]
        end
        subgraph TABLE["Tableau"]
            TH["Date | Utilisateur | Action | Module | Objet | IP"]
            TR1["18/08 14:32 | Ahmed | Vente | Caisse | FAC-001458 | 192.168.1.1"]
            TR2["18/08 14:00 | Admin | Création | Articles | ART045 | 192.168.1.10"]
            TR3["18/08 12:15 | Sara | Modification | Stock | Mouvement #892 | 192.168.1.5"]
        end
    end
```

#### Comportements
- Aucune action possible (pas de modification, suppression, création)
- L'historique est consultable par l'Admin en totalité
- Le Caissier ne voit que ses propres actions (filtrage automatique côté backend)
- L'export CSV est possible (Priorité 2)

---

## 4. Diagramme de flux utilisateur

### 4.1 Parcours Admin — bout en bout

```mermaid
flowchart TD
    START["Connexion"] --> DASH["Dashboard"]
    DASH --> ART["Gestion articles"]
    DASH --> STK["Gestion stock"]
    DASH --> USR["Gestion utilisateurs"]
    DASH --> VNT["Vente en caisse"]
    DASH --> INV["Inventaire"]
    DASH --> HIST["Historique"]

    ART --> ART_LIST["Liste articles"]
    ART_LIST --> ART_ADD["Ajouter"]
    ART_LIST --> ART_EDIT["Modifier"]
    ART_LIST --> ART_DETAIL["Fiche article"]

    STK --> STK_MVT["Mouvements"]
    STK --> STK_INV["Inventaire"]
    STK_MVT --> STK_ADD["Nouveau mouvement"]
    STK_INV --> STK_VAL["Valider inventaire"]

    VNT --> POS["Interface Caisse"]
    POS --> CART["Panier"]
    CART --> PAY["Paiement"]
    PAY --> CONFIRM["Confirmation"]
    CONFIRM --> PRINT["Impression ticket"]
```

### 4.2 Parcours Caissier — vente quotidienne

```mermaid
flowchart TD
    START["Connexion"] --> DASH["Dashboard personnel"]
    DASH -->|"Grand bouton"| POS["Ouvrir la caisse"]
    POS --> SEARCH["Rechercher / scanner produit"]
    SEARCH --> ADD["Ajouter au panier"]
    ADD --> MORE{"Autre article ?"}
    MORE -->|"Oui"| SEARCH
    MORE -->|"Non"| CART["Voir panier"]
    CART --> DISCOUNT{"Remise ?"}
    DISCOUNT -->|"Oui"| APPLY["Appliquer remise"]
    DISCOUNT -->|"Non"| TOTAL["Calculer total"]
    APPLY --> TOTAL
    TOTAL --> PAY["Choisir mode paiement"]
    PAY --> VALID["Valider"]
    VALID --> CONFIRM["Ticket de confirmation"]
    CONFIRM --> NEW{"Nouvelle vente ?"}
    NEW -->|"Oui"| SEARCH
    NEW -->|"Non"| DASH
```

### 4.3 Parcours retour client

```mermaid
flowchart TD
    START["Accéder aux retours"] --> SEARCH["Rechercher facture"]
    SEARCH --> FOUND{"Facture trouvée ?"}
    FOUND -->|"Non"| ERR["Message erreur"]
    FOUND -->|"Oui"| SELECT["Sélectionner lignes"]
    SELECT --> QTY["Définir quantités"]
    QTY --> CHECK{"Qty ≤ max ?"}
    CHECK -->|"Non"| ERR2["Erreur : qty max dépassée"]
    CHECK -->|"Oui"| CALC["Calculer montant"]
    CALC --> PERM{"Permission OK ?"}
    PERM -->|"Non"| WAIT["En attente admin"]
    PERM -->|"Oui"| VALID["Valider retour"]
    VALID --> STOCK["Réintégration stock"]
    STOCK --> AVOIR["Générer avoir"]
    AVOIR --> AUDIT["Audit log"]
```

---

## 5. Prompts Google Stitch (Annexe)

> **Instructions :** Copier-coller chaque prompt un par un dans Google Stitch
> (un écran = un prompt). Générer d'abord le Style Guide (écran 0) en premier,
> puis réutiliser le même thème/couleurs pour tous les écrans suivants.
> Si Stitch propose de partir d'un écran existant, repartez toujours du
> Dashboard Administrateur pour garder la même sidebar.

### 0. Style Guide / Direction visuelle

Crée une direction visuelle pour une application web de gestion de point de
vente (POS) destinée à une boutique/supérette. Style moderne, propre et
professionnel, pensé pour un usage rapide en caisse (peu de distractions
visuelles, forte lisibilité). Palette principale : bleu profond (#1E3A5F ou
proche) pour les actions principales, blanc/gris très clair (#F7F8FA) pour
les fonds, vert (#2FA84F) pour les états positifs et validations, rouge
(#E5484D) pour les alertes stock et erreurs, orange (#F5A623) pour les
avertissements (stock faible). Typographie sans-serif moderne (type Inter
ou Roboto), coins arrondis modérés (8px), ombres légères sur les cartes.
Interface responsive desktop et tablette. Layout général : barre latérale
gauche fixe avec logo en haut, navigation par icônes + libellés (Dashboard,
Caisse, Articles, Catégories, Stock, Factures, Retours, Fournisseurs,
Utilisateurs, Paramètres, Historique), en-tête en haut avec nom de
l'utilisateur connecté, son rôle et un bouton de déconnexion.

### 1. Écran de connexion (Login)

Crée une page de connexion pour une application de gestion de boutique.
Design épuré et centré : logo de la boutique en haut, titre "Connexion",
champ "Identifiant ou email", champ "Mot de passe" avec icône œil pour
afficher/masquer, case à cocher "Se souvenir de moi", lien "Mot de passe
oublié ?", bouton principal "Se connecter" pleine largeur en bleu foncé.
Message d'erreur discret sous les champs en cas d'échec (identifiants
invalides / compte verrouillé après plusieurs tentatives). Fond avec un
dégradé doux ou une illustration simple liée au commerce.

### 2. Dashboard Administrateur

Crée le tableau de bord principal pour l'administrateur avec la sidebar de
navigation complète et un en-tête avec le nom de l'utilisateur et son rôle.
Contenu : 4 cartes KPI en haut ("Chiffre d'affaires du jour", "Nombre de
ventes", "Panier moyen", "Valeur du stock") avec icônes et variation en
pourcentage. En dessous, un graphique en courbes "Évolution des ventes" sur
les 30 derniers jours, et à côté un graphique en barres "Catégories les plus
vendues". Plus bas, deux tableaux compacts : "Produits en rupture / sous
seuil d'alerte" et "Produits les plus vendus".

### 3. Liste des articles

Crée l'écran "Articles" avec la sidebar, section active "Articles". En haut :
barre de recherche, filtres par catégorie et par statut, bouton "+ Ajouter
un article". Tableau avec colonnes : image miniature, référence, désignation,
catégorie, prix de vente, quantité en stock (badge rouge/orange selon état),
statut, actions (modifier / désactiver). Pagination en bas.

### 4. Formulaire Article

Crée une modale pour ajouter ou modifier un article. Champs en deux
colonnes : référence/SKU, code-barres, désignation, catégorie (dropdown),
fournisseur (dropdown), description, prix d'achat, prix de vente, taux de
TVA (dropdown), quantité en stock, seuil d'alerte, unité de mesure, statut
actif/inactif (toggle). Zone d'upload d'image avec aperçu. Boutons
"Annuler" et "Enregistrer".

### 5. Catégories

Crée l'écran "Catégories" avec la sidebar. Grille de cartes (icône/couleur,
nom, nombre d'articles), menu d'actions discret (modifier, désactiver, voir
articles). Bouton "+ Nouvelle catégorie".

### 6. Module Caisse (POS)

Crée l'interface de caisse optimisée pour la rapidité. Layout deux colonnes :
gauche (65%) = barre de recherche + grille de boutons produits par catégorie
en onglets ; droite (35%) = panier avec articles, sélecteur quantité,
sous-total, remise, TVA, total TTC, sélecteur mode de paiement (espèces,
carte, mobile), grand bouton vert "Valider le paiement". Pas de sidebar,
juste un bouton "Retour au menu".

### 7. Confirmation de vente

Crée une modale de confirmation : icône succès, "Vente enregistrée avec
succès", numéro de facture, aperçu ticket (liste articles, totaux, paiement)
dans un cadre pointillé. Boutons : "Imprimer", "Envoyer par email",
"Nouvelle vente".

### 8. Stock — Mouvements

Crée l'écran "Stock" avec onglets "Mouvements" et "Inventaire". Sous
Mouvements : filtres par type/article/période, bouton "+ Nouveau mouvement",
tableau avec date, article, type (badge coloré), quantité, résultat,
utilisateur, référence.

### 9. Stock — Inventaire

Crée l'onglet "Inventaire" avec tableau comparatif : article, stock
théorique, quantité réelle (champ modifiable), écart (coloré), justification.
Bouton "Démarrer inventaire" et "Valider l'inventaire".

### 10. Fournisseurs

Crée l'écran "Fournisseurs" avec tableau : nom, téléphone, email, adresse,
produits associés, actions. Bouton "+ Ajouter un fournisseur".

### 11. Factures — Liste

Crée l'écran "Factures" avec filtres (période, caissier, paiement, type),
tableau : numéro, date, caissier, HT, TVA, TTC, paiement, type (facture/avoir),
actions (voir, imprimer, PDF).

### 12. Facture — Détail

Crée une vue document formelle : en-tête logo + infos boutique, numéro et
date facture, tableau articles (désignation, qty, prix HT, TVA, total ligne),
totaux HT/TVA/TTC, mode paiement. Boutons : "Imprimer", "PDF", "Créer un
avoir / retour".

### 13. Retours

Crée l'écran "Retours" avec tableau (date, facture, articles, montant,
caissier, statut) et flux en 2 étapes : 1) recherche facture, 2) sélection
lignes et quantités avec calcul automatique et validation.

### 14. Utilisateurs

Crée l'écran "Utilisateurs" (Admin) avec tableau : avatar, nom, email, rôle
(badge), statut, date, actions. Modale d'ajout avec champs + cases à cocher
permissions (retours, remises).

### 15. Paramètres

Crée l'écran "Paramètres" avec menu vertical : "Informations boutique",
"Facturation" (TVA, numérotation, devise), "Sécurité" (session, tentatives),
"Modes de paiement". Formulaires par section avec bouton "Enregistrer".

### 16. Historique / Audit

Crée l'écran "Historique" (Admin) avec filtres (utilisateur, module, action,
période), tableau : date, utilisateur, action, module, objet, IP. Lecture
seule, lignes grises.

### 17. Dashboard Caissier

Crée une version simplifiée du dashboard avec stats personnelles : "Mes
ventes du jour", "Nombre de transactions", "Mon panier moyen", et un grand
bouton "Ouvrir la caisse" centré.
