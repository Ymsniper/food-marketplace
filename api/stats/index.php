<?php
// api/stats/index.php — Dashboard statistics (admin only)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

$pdo = getPDO();

// KPIs
$kpi = [];

$row = $pdo->query("SELECT COALESCE(SUM(total),0) as v FROM commandes WHERE DATE(date)=CURDATE() AND statut_livraison!='annulee'")->fetch();
$kpi['ventes_jour'] = (float)$row['v'];

$row = $pdo->query("SELECT COALESCE(SUM(total),0) as v FROM commandes WHERE MONTH(date)=MONTH(NOW()) AND YEAR(date)=YEAR(NOW()) AND statut_livraison!='annulee'")->fetch();
$kpi['ventes_mois'] = (float)$row['v'];

$row = $pdo->query("SELECT COALESCE(SUM(total),0) as v FROM commandes WHERE YEAR(date)=YEAR(NOW()) AND statut_livraison!='annulee'")->fetch();
$kpi['ventes_annee'] = (float)$row['v'];

$kpi['nb_commandes']  = (int)$pdo->query("SELECT COUNT(*) FROM commandes")->fetchColumn();
$kpi['nb_clients']    = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='client'")->fetchColumn();
$kpi['nb_restaurants']= (int)$pdo->query("SELECT COUNT(*) FROM restaurants WHERE is_active=1")->fetchColumn();

// Revenue per month (last 12 months)
$monthly = $pdo->query("
    SELECT DATE_FORMAT(date,'%Y-%m') as mois, COALESCE(SUM(total),0) as total, COUNT(*) as nb
    FROM commandes WHERE date >= DATE_SUB(NOW(), INTERVAL 12 MONTH) AND statut_livraison!='annulee'
    GROUP BY mois ORDER BY mois
")->fetchAll();

// Revenue per restaurant
$byRestaurant = $pdo->query("
    SELECT r.nom, COALESCE(SUM(c.total),0) as total
    FROM restaurants r LEFT JOIN commandes c ON c.restaurant_id=r.id AND c.statut_livraison!='annulee'
    GROUP BY r.id ORDER BY total DESC LIMIT 6
")->fetchAll();

// Top/Flop plats
$top5 = $pdo->query("
    SELECT p.nom, r.nom as restaurant, SUM(ci.quantite) as qty
    FROM commande_items ci JOIN plats p ON p.id=ci.plat_id JOIN restaurants r ON r.id=p.restaurant_id
    GROUP BY ci.plat_id ORDER BY qty DESC LIMIT 5
")->fetchAll();

$flop5 = $pdo->query("
    SELECT p.nom, r.nom as restaurant, SUM(ci.quantite) as qty
    FROM commande_items ci JOIN plats p ON p.id=ci.plat_id JOIN restaurants r ON r.id=p.restaurant_id
    GROUP BY ci.plat_id ORDER BY qty ASC LIMIT 5
")->fetchAll();

jsonResponse(compact('kpi','monthly','byRestaurant','top5','flop5'));
