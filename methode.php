<?php $titre='Méthode et limites'; require __DIR__.'/includes/header.php';
foreach([
'Méthodologie'=>'Collecte BTS, nettoyage, prétraitement, sélection des variables, division des données, entraînement, évaluation, prédiction.',
'Fuite de données'=>'Il y a fuite quand le modèle utilise une information inconnue au moment de la prédiction, par exemple l’heure réelle d’arrivée ou les causes du retard. La liste exacte des variables exclues reste à confirmer par l’équipe ML.',
'Déséquilibre des classes'=>'Les vols en retard sont minoritaires. Les modèles de classification utilisent class_weight="balanced". L’accuracy seule trompe : il faut suivre precision, recall et F1-score.',
'Limites'=>'Qualité des données historiques, météo imprévue, incidents opérationnels, évolution du trafic et incertitude des prédictions.'
] as $t=>$x) echo "<div class='carte mb-3'><h2 class='h5'>$t</h2><p class='mb-0'>$x</p></div>"; ?>
<div class="alert alert-warning">Les estimations sont indicatives et ne remplacent pas les informations de la compagnie.</div>
<?php require __DIR__.'/includes/footer.php';
