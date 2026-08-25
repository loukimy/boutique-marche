# Prompts Stitch — Application de Gestion Boutique / Supérette

Chaque bloc ci-dessous est un prompt indépendant, prêt à coller dans Stitch pour générer un écran. Le style global (bureautique type Office) est répété dans chaque prompt pour garantir la cohérence visuelle même si tu génères les écrans séparément.

---

## 🎨 Socle de style à conserver partout (déjà intégré dans chaque prompt)

- Style bureautique classique type Microsoft Office / Dynamics : barre de menus horizontale en haut, **pas de sidebar verticale**.
- Structure en 3 lignes en haut : (1) barre de titre — logo boutique, nom app, recherche globale, notifications, profil ; (2) barre de menus façon Office (Fichier, Accueil, Articles, Caisse, Stock, Factures, Retours, Utilisateurs, Rapports, Paramètres) ; (3) ruban d'outils contextuel avec icônes + libellés courts groupés par blocs.
- Bouton burger (☰) tout à gauche pour replier la barre de menus.
- Couleur principale bleu institutionnel #1B4F72 (dark #123B55, hover #236A96, light #EAF3F8).
- Neutres : fond #F5F6F8, surfaces blanches #FFFFFF, bordures #D9DEE5, texte #202124, texte secondaire #5F6368.
- Onglets actifs soulignés en bleu (jamais de fond coloré plein).
- Statuts jamais en carte/ligne pleinement colorée : texte + icône monochrome ou fine bordure gauche colorée uniquement.
- Tableaux fond blanc, en-têtes gris clair, bordures fines, alignement strict.
- **Border-radius doux (6–8px)** sur boutons, champs de formulaire, cartes de synthèse, conteneurs de tableau et blocs du ruban — pour adoucir le style bureautique strict sans casser l'esthétique institutionnelle (les angles ne doivent pas être totalement carrés, mais rester discrets, pas de style "app mobile arrondie").
- Layout desktop-first (desktop > tablette > mobile).

---

## 1. Écran de connexion (Login)

```
Crée un écran de connexion pour une application web de gestion de boutique/supérette, style bureautique Office (bleu institutionnel #1B4F72, fond #F5F6F8, surfaces blanches, bordures #D9DEE5, texte #202124). Pas de sidebar, pas de dégradés colorés, pas d'illustrations décoratives.

Contenu :
- Carte de connexion centrée verticalement et horizontalement, fond blanc, bordure fine #D9DEE5, border-radius 8px, ombre légère.
- Logo de la boutique en haut de la carte.
- Titre "Connexion" en texte simple.
- Champ "Identifiant ou email" et champ "Mot de passe" avec bordures fines, border-radius 6px.
- Case à cocher "Se souvenir de moi" et lien "Mot de passe oublié ?" alignés sur la même ligne.
- Bouton "Se connecter" pleine largeur, fond bleu #1B4F72, texte blanc, border-radius 6px, état hover #236A96.
- Message d'erreur discret sous les champs en cas d'échec (texte rouge sobre, pas de bandeau plein rouge).
- Pied de page avec mention de version de l'application, texte gris #5F6368, petite taille.
```

---

## 2. Dashboard Administrateur

```
Crée le tableau de bord Administrateur d'une application de gestion de boutique, style bureautique Office : barre de titre (logo, nom app, recherche globale, notifications, profil) + barre de menus horizontale (Fichier, Accueil, Articles, Caisse, Stock, Factures, Retours, Utilisateurs, Rapports, Paramètres) + ruban d'outils contextuel avec icônes et libellés courts (bloc "Affichage" : Actualiser, Filtrer, Exporter). Bouton burger à gauche pour replier le menu.

Corps de l'écran :
- Rangée de cartes indicateurs en haut (border-radius 8px, fond blanc, bordure fine, PAS de fond coloré plein) : Chiffre d'affaires du jour (HT/TTC), Nombre de ventes du jour, Panier moyen, Valeur du stock. Chaque carte : libellé en texte secondaire gris, valeur en gros chiffre bleu institutionnel.
- Bloc "Produits en stock faible / rupture" : tableau compact fond blanc, en-têtes gris clair, bordures fines, colonne "Statut" avec petite icône monochrome ou fine bordure gauche colorée (jamais de ligne entièrement rouge).
- Graphique "Évolution des ventes sur 30 jours" en courbe simple, ton bleu institutionnel, fond blanc, border-radius 8px sur le conteneur.
- Bloc "Répartition des moyens de paiement" en petit graphique ou tableau.
- Bloc "Produits les plus vendus" en tableau (rang, nom, quantité vendue).
- Aucune carte colorée pleine, aucun emoji, style strictement institutionnel.
```

---

## 3. Dashboard Caissier

```
Crée le tableau de bord d'un Caissier (droits limités) pour une application de gestion de boutique, même style bureautique Office que l'administrateur mais barre de menus réduite (Accueil, Caisse, Mes ventes, Retours). Barre de titre identique (logo, nom app, recherche, notifications, profil).

Corps de l'écran :
- Cartes indicateurs personnels (border-radius 8px, fond blanc, bordure fine) : Ventes du jour (nombre), Chiffre d'affaires personnel du jour, Panier moyen personnel.
- Tableau "Mes dernières ventes" : colonnes Numéro de facture, Heure, Montant TTC, Mode de paiement, Statut (payée/retournée) avec icône monochrome discrète selon statut.
- Bouton d'accès rapide en évidence "Ouvrir la caisse" (bouton bleu institutionnel, border-radius 6px, taille généreuse) positionné en haut à droite du contenu.
- Pas d'accès visible aux modules Articles/Stock/Utilisateurs dans la barre de menus (droits restreints).
```

---

## 4. Liste des articles (catalogue)

```
Crée l'écran de gestion du catalogue d'articles d'une application boutique, style bureautique Office (barre de titre + barre de menus + ruban contextuel avec blocs "Article" [Nouveau, Modifier, Désactiver, Importer, Exporter] et "Affichage" [Actualiser, Filtrer, Colonnes]).

Corps de l'écran :
- Barre de filtres au-dessus du tableau : recherche par nom/référence/code-barres, filtre par catégorie (menu déroulant), filtre par statut (Actif/Inactif), champs avec border-radius 6px.
- Tableau principal fond blanc, en-têtes gris clair, bordures fines : colonnes Référence/SKU, Désignation, Catégorie, Prix de vente HT, Quantité en stock, Statut, Actions.
- Colonne Statut avec petite pastille ou texte monochrome (pas de ligne colorée pleine) ; ligne mise en évidence légèrement (fine bordure gauche orange/ambre discrète) si stock sous le seuil d'alerte.
- Pagination sobre en bas de tableau.
- Colonne Actions avec icônes "Modifier" et "Désactiver" en gris, hover bleu institutionnel.
```

---

## 5. Formulaire Ajout / Modification d'article

```
Crée un formulaire (en modal ou en page pleine) d'ajout/modification d'article pour une application boutique, style bureautique Office, fond blanc, bordures fines #D9DEE5, border-radius 8px sur le conteneur principal et 6px sur les champs.

Contenu du formulaire organisé en sections claires (séparateurs fins, pas de cartes colorées) :
- Section "Informations générales" : Référence/SKU, Désignation, Code-barres, Description (zone de texte).
- Section "Classification" : Catégorie (menu déroulant), Fournisseur (menu déroulant).
- Section "Prix & TVA" : Prix d'achat HT, Prix de vente HT, Taux de TVA (avec valeur par défaut 20%).
- Section "Stock" : Quantité en stock, Seuil d'alerte, Unité de mesure.
- Section "Image" : zone d'upload avec aperçu miniature, bordure en pointillés, border-radius 8px.
- Case à cocher "Article actif".
- Boutons en bas à droite : "Annuler" (bordure grise, texte gris, border-radius 6px) et "Enregistrer" (fond bleu institutionnel #1B4F72, texte blanc, border-radius 6px).
```

---

## 6. Interface Caisse (module vente)

```
Crée l'interface de caisse (point de vente) d'une application boutique, style bureautique Office mais optimisée pour la rapidité de saisie. Barre de titre + barre de menus réduite en haut. Layout en deux colonnes :

Colonne gauche (environ 60% de la largeur) :
- Barre de recherche/scan article en haut, grande, avec border-radius 6px, focus visuel bleu institutionnel.
- Grille ou liste de résultats d'articles (nom, prix, catégorie) sous forme de tuiles sobres fond blanc bordure fine border-radius 8px, cliquables pour ajouter au panier — pas de couleurs vives, juste bleu institutionnel en hover.

Colonne droite (environ 40% de la largeur), fond blanc, bordure fine, border-radius 8px, servant de "ticket panier" :
- Liste des lignes du panier : désignation, quantité (avec boutons +/- discrets), prix unitaire, sous-total ligne.
- Zone "Remise" si autorisée.
- Récapitulatif : Total HT, TVA, Total TTC en gros caractères bleu institutionnel.
- Sélecteur de mode de paiement (Espèces / Carte / Mobile / Autre) sous forme de boutons segmentés, border-radius 6px.
- Bouton "Valider la vente" pleine largeur en bas, fond bleu institutionnel, texte blanc, taille généreuse, border-radius 6px.
- Bouton secondaire "Annuler la vente" en dessous, style discret (bordure grise).
```

---

## 7. Liste des factures + détail facture

```
Crée l'écran "Factures" d'une application boutique, style bureautique Office avec ruban contextuel (bloc "Facture" : Nouvelle, Imprimer, Exporter PDF, Générer avoir).

Partie liste :
- Filtres au-dessus du tableau : recherche par numéro de facture, filtre par type (Facture/Avoir/Rectificative), plage de dates, border-radius 6px sur les champs.
- Tableau fond blanc en-têtes gris clair : Numéro, Date, Type, Caissier, Montant TTC, Mode de paiement, Statut.

Partie détail (panneau latéral ou page séparée, fond blanc, bordure fine, border-radius 8px) :
- En-tête avec numéro de facture, date, type, informations boutique (raison sociale, ICE).
- Tableau des lignes d'articles : désignation, quantité, prix unitaire HT, taux TVA, montant TVA, total ligne.
- Récapitulatif Total HT / TVA / Total TTC en bas, aligné à droite, texte bleu institutionnel pour le total final.
- Boutons "Imprimer" et "Exporter PDF" en haut à droite du panneau, style discret bordure grise border-radius 6px.
```

---

## 8. Gestion du stock (mouvements)

```
Crée l'écran de gestion du stock d'une application boutique, style bureautique Office avec ruban contextuel (bloc "Mouvement" : Entrée, Sortie, Ajustement ; bloc "Affichage" : Filtrer, Exporter).

Corps de l'écran :
- Barre de filtres : article, type de mouvement (Entrée/Sortie/Retour/Ajustement), plage de dates, champs border-radius 6px.
- Tableau des mouvements fond blanc en-têtes gris clair : Date, Article, Type de mouvement, Quantité (+/-), Stock avant, Stock après, Utilisateur, Référence liée (vente/retour/inventaire).
- Le type de mouvement affiché en texte avec petite icône monochrome directionnelle (flèche haut pour entrée, flèche bas pour sortie), jamais en badge coloré plein.
- Bandeau discret en haut de tableau listant les articles en stock faible (texte + icône, fine bordure gauche ambre, pas de fond plein).
```

---

## 9. Module Retours / Avoir

```
Crée l'écran de traitement d'un retour client pour une application boutique, style bureautique Office, fond blanc, border-radius 8px sur les conteneurs principaux.

Étapes affichées sous forme de tunnel clair (pas de wizard coloré, juste des sections numérotées sobres) :
1. Recherche de la facture d'origine (champ numéro de facture, border-radius 6px, bouton "Rechercher").
2. Affichage des lignes de la facture trouvée dans un tableau, avec pour chaque ligne : désignation, quantité vendue, quantité déjà retournée, quantité retournable restante, et un champ de saisie "Quantité à retourner" (border-radius 6px).
3. Récapitulatif du montant du retour calculé automatiquement (HT, TVA, TTC), affiché en bleu institutionnel.
4. Si le retour dépasse un seuil configuré : bandeau discret "Validation administrateur requise" (texte + icône, fine bordure gauche ambre, pas de fond plein).
5. Bouton "Valider le retour" (fond bleu institutionnel, texte blanc, border-radius 6px) et bouton secondaire "Annuler" (bordure grise).
```

---

## 10. Gestion des utilisateurs & permissions (RBAC)

```
Crée l'écran de gestion des utilisateurs et des permissions (RBAC) d'une application boutique, réservé à l'Administrateur, style bureautique Office avec ruban contextuel (bloc "Utilisateur" : Nouveau, Modifier, Désactiver).

Partie liste des utilisateurs :
- Tableau fond blanc en-têtes gris clair : Nom, Identifiant/email, Rôle (Administrateur/Caissier), Statut (Actif/Verrouillé), Dernière connexion, Actions.
- Statut "Verrouillé" affiché en texte + icône cadenas monochrome, pas de badge coloré plein.

Partie matrice de permissions (tableau croisé, fond blanc, bordures fines, border-radius 8px sur le conteneur) :
- Lignes = permissions (vente, retour, remise, stock_modifier, inventaire, articles_gerer, etc.).
- Colonnes = rôles (Administrateur, Caissier).
- Cellules = cases à cocher simples, alignées, pas de couleur de fond dans les cellules cochées (juste la coche en bleu institutionnel).
```

---

## 11. Inventaire

```
Crée l'écran de gestion d'un inventaire physique pour une application boutique, style bureautique Office, ruban contextuel (bloc "Inventaire" : Nouveau, Valider, Exporter).

Corps de l'écran :
- En-tête d'inventaire : date de création, statut (En cours/Validé), utilisateur responsable.
- Tableau fond blanc en-têtes gris clair : Article, Quantité théorique (stock logiciel), Quantité comptée (champ de saisie, border-radius 6px), Écart (calculé automatiquement, en texte, positif en bleu discret / négatif en gris foncé — jamais rouge/vert plein), Justification (champ texte optionnel).
- Barre de synthèse en bas : nombre d'articles comptés / total, valeur totale de l'écart, border-radius 8px sur le conteneur.
- Bouton "Valider l'inventaire" (fond bleu institutionnel, texte blanc, border-radius 6px) qui déclenche la génération des mouvements d'ajustement.
```

---

## 12. Paramètres

```
Crée l'écran "Paramètres" d'une application boutique, réservé à l'Administrateur, style bureautique Office. Layout en onglets horizontaux sobres (soulignés en bleu institutionnel pour l'onglet actif, pas de fond coloré) : "Boutique", "Facturation", "Sécurité", "Rôles & permissions".

Contenu de l'onglet "Boutique" (exemple) :
- Formulaire avec raison sociale, ICE, adresse, devise, logo (upload avec aperçu), tous les champs en border-radius 6px, fond blanc, bordures fines.

Contenu de l'onglet "Facturation" (exemple) :
- Taux de TVA par défaut, format de numérotation des factures, préfixe des avoirs.

Bouton "Enregistrer les modifications" en bas à droite de chaque onglet, fond bleu institutionnel, border-radius 6px.
```

---

💡 **Conseil d'usage** : génère les écrans dans cet ordre (Login → Dashboard Admin → Articles → Caisse → Factures → Stock → Retours → Utilisateurs) pour que Stitch garde une cohérence de composants (boutons, champs, tableaux) d'un écran à l'autre en réutilisant le contexte visuel des écrans précédents.