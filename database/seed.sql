USE food_marketplace;

-- Admin user (password: admin123)
INSERT INTO users (nom, email, telephone, password, role) VALUES
('Admin Système', 'admin@foodmarket.tn', '+216 71 000 000',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uDutS/G', 'admin');

-- Client users (password: client123)
INSERT INTO users (nom, email, telephone, password, role, adresse) VALUES
('Ahmed Ben Ali',    'ahmed@mail.tn',   '+216 22 111 111', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uDutS/G', 'client', '12 Rue de la Liberté, Tunis'),
('Sarra Mansour',    'sarra@mail.tn',   '+216 55 222 222', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uDutS/G', 'client', '7 Avenue Habib Bourguiba, Sfax'),
('Youssef Trabelsi', 'youssef@mail.tn', '+216 98 333 333', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uDutS/G', 'client', '3 Rue Ibn Khaldoun, Sousse');

-- Restaurants
INSERT INTO restaurants (nom, description, image, adresse, horaires, type_cuisine, note_moyenne, temps_livraison_estime, is_active) VALUES
('Le Gourmet Tunisien',  'Cuisine traditionnelle tunisienne raffinée', NULL, '15 Rue de Carthage, Tunis',      '09:00 - 23:00', 'Tunisienne',     4.80, 25, TRUE),
('Pizza Roma',           'Pizzas artisanales au feu de bois',          NULL, '8 Avenue de la Médina, Tunis',   '11:00 - 00:00', 'Italienne',      4.50, 30, TRUE),
('Burger Street',        'Burgers gourmets et frites maison',          NULL, '22 Boulevard 7 Novembre, Sfax',  '10:00 - 22:00', 'Américaine',     4.20, 20, TRUE),
('Sushi Zen',            'Sushi frais et cuisine japonaise authentique',NULL, '5 Rue du Lac, Lac 2, Tunis',    '12:00 - 23:00', 'Japonaise',      4.70, 40, TRUE),
('La Brasserie',         'Plats français traditionnels',               NULL, '11 Avenue de France, Tunis',    '08:00 - 22:00', 'Française',      4.30, 35, TRUE),
('Shawarma Palace',      'Shawarmas et grillades orientales',          NULL, '30 Rue Alain Savary, Tunis',    '10:00 - 02:00', 'Orientale',      4.60, 15, TRUE);

-- Plats — Le Gourmet Tunisien (id=1)
INSERT INTO plats (restaurant_id, nom, description, prix, categorie, is_available) VALUES
(1, 'Salade Mechouia',    'Salade de légumes grillés à la tunisienne',       8.500,  'Entrées',  TRUE),
(1, 'Brik à l''oeuf',     'Feuille de brick croustillante farcie à l''oeuf', 6.500,  'Entrées',  TRUE),
(1, 'Couscous Royal',     'Couscous avec agneau, merguez et légumes',        28.000, 'Plats',    TRUE),
(1, 'Tajine Malsouka',    'Tajine au poulet et fromage en feuille de brick', 22.000, 'Plats',    TRUE),
(1, 'Assida au Zgougou',  'Dessert traditionnel à la pâte de pin',           9.000,  'Desserts', TRUE),
(1, 'Makroud',            'Gâteaux aux dattes et à la semoule',              5.000,  'Desserts', TRUE),
(1, 'Thé à la Menthe',    'Thé vert à la menthe fraîche',                   3.000,  'Boissons', TRUE),
(1, 'Jus de Grenade',     'Jus de grenade frais pressé',                    5.500,  'Boissons', TRUE);

-- Plats — Pizza Roma (id=2)
INSERT INTO plats (restaurant_id, nom, description, prix, categorie, is_available) VALUES
(2, 'Bruschetta',         'Pain grillé, tomates fraîches et basilic',        7.000,  'Entrées',  TRUE),
(2, 'Salade César',       'Salade romaine, parmesan et croûtons',           10.000,  'Entrées',  TRUE),
(2, 'Pizza Margherita',   'Sauce tomate, mozzarella, basilic',              18.000,  'Plats',    TRUE),
(2, 'Pizza 4 Fromages',   'Mozzarella, gorgonzola, parmesan, chèvre',      22.000,  'Plats',    TRUE),
(2, 'Pizza Végétarienne', 'Légumes de saison, sauce tomate, mozzarella',   20.000,  'Plats',    TRUE),
(2, 'Tiramisu',           'Dessert classique au café et mascarpone',        10.000,  'Desserts', TRUE),
(2, 'Panna Cotta',        'Crème cuite à la vanille et coulis de fruits',   9.000,  'Desserts', TRUE),
(2, 'Limonade Italienne', 'Limonade fraîche au citron sicilien',            5.000,  'Boissons', TRUE);

-- Plats — Burger Street (id=3)
INSERT INTO plats (restaurant_id, nom, description, prix, categorie, is_available) VALUES
(3, 'Onion Rings',        'Rondelles d''oignon croustillantes',              8.000,  'Entrées',  TRUE),
(3, 'Classic Burger',     'Steak haché, cheddar, salade, tomate',          18.000,  'Plats',    TRUE),
(3, 'Double Smash',       'Double steak, sauce spéciale, pickles',         25.000,  'Plats',    TRUE),
(3, 'Chicken Crispy',     'Poulet croustillant, sauce ranch, coleslaw',    20.000,  'Plats',    TRUE),
(3, 'Brownie Maison',     'Brownie au chocolat noir, boule de glace',       9.000,  'Desserts', TRUE),
(3, 'Milkshake Vanille',  'Milkshake à la vanille, crème fouettée',        10.000,  'Boissons', TRUE),
(3, 'Coca-Cola',          'Coca-Cola en canette',                           3.000,  'Boissons', TRUE);

-- Plats — Sushi Zen (id=4)
INSERT INTO plats (restaurant_id, nom, description, prix, categorie, is_available) VALUES
(4, 'Edamame',            'Fèves de soya salées',                           6.000,  'Entrées',  TRUE),
(4, 'Soupe Miso',         'Soupe miso avec tofu et wakame',                 7.000,  'Entrées',  TRUE),
(4, 'Sushi Saumon x8',   '8 pièces de sushi au saumon frais',             22.000,  'Plats',    TRUE),
(4, 'California Roll x8','Rouleau avocat, crabe, concombre',              18.000,  'Plats',    TRUE),
(4, 'Dragon Roll x6',    'Rouleau avec crevette tempura et avocat',        28.000,  'Plats',    TRUE),
(4, 'Mochi Glacé',        'Glace enrobée de mochi',                         9.000,  'Desserts', TRUE),
(4, 'Thé Matcha',         'Thé matcha chaud ou frappé',                     5.000,  'Boissons', TRUE),
(4, 'Sake',               'Saké japonais servi chaud',                      8.000,  'Boissons', TRUE);

-- Sample commandes
INSERT INTO commandes (user_id, restaurant_id, date, total, statut_livraison, adresse_livraison, mode_paiement) VALUES
(2, 1, DATE_SUB(NOW(), INTERVAL 2  DAY), 43.000, 'livree',          '12 Rue de la Liberté, Tunis',   'carte'),
(3, 2, DATE_SUB(NOW(), INTERVAL 1  DAY), 40.000, 'en_livraison',    '7 Avenue Habib Bourguiba, Sfax','livraison'),
(4, 3, DATE_SUB(NOW(), INTERVAL 3  HOUR),43.000, 'en_preparation',  '3 Rue Ibn Khaldoun, Sousse',    'mobile_money'),
(2, 4, NOW(),                            29.000, 'en_attente',       '12 Rue de la Liberté, Tunis',  'carte');

INSERT INTO commande_items (commande_id, plat_id, quantite, prix_unitaire, sous_total) VALUES
(1, 3, 1, 28.000, 28.000),
(1, 7, 2,  3.000,  6.000),
(1, 1, 1,  8.500,  8.500),
(2,11, 1, 18.000, 18.000),
(2,12, 1, 22.000, 22.000),
(3,20, 1, 18.000, 18.000),
(3,21, 1, 25.000, 25.000),
(4,26, 1, 22.000, 22.000),
(4,28, 1,  7.000,  7.000);
