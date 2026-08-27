-- =====================================================
-- DOUKKANE — Données de test
-- =====================================================

-- =====================================================
-- Rôles
-- =====================================================
INSERT INTO roles (nom, description) VALUES
('Administrateur', 'Gestion complète de l''application'),
('Caissier', 'Opérations de caisse et ventes');

-- =====================================================
-- Permissions (16 clés RBAC)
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
-- Admin = toutes les permissions
-- =====================================================
INSERT INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions;

-- =====================================================
-- Caissier = permissions de base
-- =====================================================
INSERT INTO role_permissions (role_id, permission_id)
SELECT 2, id FROM permissions WHERE cle IN (
    'vente',
    'articles_consulter',
    'stock_consulter',
    'factures_consulter',
    'factures_generer',
    'dashboard_consulter'
);

-- =====================================================
-- Paramètres par défaut
-- =====================================================
INSERT INTO settings (cle, valeur) VALUES
('boutique_nom', 'Doukkane'),
('boutique_adresse', '123 Rue Principale, Casablanca'),
('boutique_telephone', '+212 5 22 00 00 00'),
('boutique_email', 'contact@doukkane.ma'),
('boutique_ice', '001234567000001'),
('tva_defaut', '20.00'),
('devise', 'MAD'),
('format_vente', 'VTE-{AAAA}-{NNNNNN}'),
('format_facture', 'FAC-{AAAA}-{NNNNNN}'),
('prochain_numero_vente', '1'),
('prochain_numero_facture', '1'),
('session_duree_minutes', '480'),
('max_tentatives', '5'),
('duree_verrouillage_minutes', '15');

-- =====================================================
-- Utilisateurs de test
-- Mot de passe: admin123 (admin) / caissier123 (caissier)
-- Hash bcrypt généré via password_hash()
-- =====================================================
INSERT INTO users (nom, prenom, email, telephone, mot_de_passe_hash, role_id) VALUES
('Admin', 'Super', 'admin@doukkane.ma', '+212 6 00 00 00 01', '$2y$12$UiCKbOkbfeMdKhOqpoWCZOxvS0ELlHHmamgOo0imxIYK3ec1cAxpG', 1),
('Caissier', 'Mohamed', 'caissier@doukkane.ma', '+212 6 00 00 00 02', '$2y$12$/NoXt6VBLu2MexgQ947xBuGgJDUwP/PTw5W/d0J6ujbX.qT27tbCC', 2);

-- =====================================================
-- Catégories
-- =====================================================
INSERT INTO categories (nom, couleur_icone) VALUES
('Boissons', '#3498db'),
('Alimentation', '#e67e22'),
('Produits laitiers', '#f1c40f'),
('Hygiène', '#2ecc71'),
('Entretien', '#9b59b6'),
('Épicerie', '#e74c3c'),
('Fruits et légumes', '#27ae60'),
('Confiserie', '#e91e63');

-- =====================================================
-- Fournisseurs
-- =====================================================
INSERT INTO suppliers (nom, telephone, adresse, email) VALUES
('DistriPack Maroc', '+212 5 22 10 10 10', 'Zone Industrielle Ain Sebaa, Casablanca', 'contact@distripack.ma'),
('AgroAlim SA', '+212 5 22 20 20 20', 'Boulevard Zerktouni, Casablanca', 'info@agroalim.ma'),
('FreshDistrib', '+212 5 22 30 30 30', 'Route de Médiouna, Casablanca', 'commandes@freshdistrib.ma');

-- =====================================================
-- Articles (20 produits de test)
-- =====================================================
INSERT INTO products (reference, code_barre, designation, categorie_id, fournisseur_id, description, prix_achat, prix_vente, taux_tva, quantite_stock, seuil_alerte, unite_mesure) VALUES
('BOI-001', '6111001000012', 'Eau minérale 1.5L', 1, 1, 'Eau minérale naturelle, bouteille 1.5L', 2.50, 4.00, 20.00, 120, 20, 'piece'),
('BOI-002', '6111001000029', 'Jus d''orange 1L', 1, 1, 'Jus d''orange pur jus, bouteille 1L', 5.00, 8.50, 20.00, 45, 10, 'piece'),
('BOI-003', '6111001000036', 'Coca-Cola 33cl', 1, 1, 'Coca-Cola canette 33cl', 3.00, 5.00, 20.00, 80, 15, 'piece'),
('ALI-001', '6111002000012', 'Huile d''olive 1L', 2, 2, 'Huile d''olive extra vierge, 1L', 35.00, 55.00, 20.00, 30, 8, 'piece'),
('ALI-002', '6111002000029', 'Sucre en poudre 1kg', 2, 2, 'Sucre blanc cristallisé, sac 1kg', 6.00, 9.50, 20.00, 60, 10, 'piece'),
('ALI-003', '6111002000036', 'Farine de blé 1kg', 2, 2, 'Farine type 55, sachet 1kg', 4.00, 7.00, 20.00, 50, 10, 'piece'),
('LAI-001', '6111003000012', 'Lait entier 1L', 3, 3, 'Lait de vache entier UHT, 1L', 5.50, 8.00, 20.00, 40, 10, 'piece'),
('LAI-002', '6111003000029', 'Yaourt nature 4x125g', 3, 3, 'Pack de 4 yaourts nature 125g', 6.00, 10.00, 20.00, 35, 8, 'piece'),
('LAI-003', '6111003000036', 'Fromage blanc 500g', 3, 3, 'Fromage blanc 20%, pot 500g', 8.00, 13.50, 20.00, 20, 5, 'piece'),
('HYG-001', '6111004000012', 'Savon liquide 500ml', 4, 1, 'Savon liquide mains, flacon 500ml', 12.00, 19.90, 20.00, 25, 5, 'piece'),
('HYG-002', '6111004000029', 'Shampooing 400ml', 4, 1, 'Shampooing universel, flacon 400ml', 15.00, 25.00, 20.00, 18, 5, 'piece'),
('ENT-001', '6111005000012', 'Lessive liquide 3L', 5, 1, 'Lessive concentrée pour machines, 3L', 22.00, 35.00, 20.00, 15, 3, 'piece'),
('ENT-002', '6111005000029', 'Produit vaisselle 1L', 5, 1, 'Liquide vaisselle concentré, 1L', 5.00, 9.00, 20.00, 30, 5, 'piece'),
('EPI-001', '6111006000012', 'Pâtes spaghetti 500g', 6, 2, 'Spaghetti n°5, sachet 500g', 4.50, 7.50, 20.00, 55, 10, 'piece'),
('EPI-002', '6111006000029', 'Riz basmati 1kg', 6, 2, 'Riz basmati long grain, sachet 1kg', 8.00, 13.00, 20.00, 40, 8, 'piece'),
('EPI-003', '6111006000036', 'Concentré de tomate 400g', 6, 2, 'Concentré de tomates double, boîte 400g', 4.00, 6.50, 20.00, 45, 10, 'piece'),
('FRL-001', '6111007000012', 'Pommes Golden 1kg', 7, 3, 'Pommes Golden新鲜, sachet 1kg', 8.00, 14.00, 20.00, 25, 5, 'kg'),
('FRL-002', '6111007000029', 'Tomates fraîches 1kg', 7, 3, 'Tomates rouges mûries, sachet 1kg', 5.00, 9.00, 20.00, 30, 8, 'kg'),
('CON-001', '6111008000012', 'Chocolat au lait 100g', 8, 1, 'Tablette chocolat au lait 30%, 100g', 6.00, 10.50, 20.00, 50, 10, 'piece'),
('CON-002', '6111008000029', 'Biscuits beurre 200g', 8, 1, 'Petits-beurre classiques, paquet 200g', 4.00, 7.00, 20.00, 35, 8, 'piece');
