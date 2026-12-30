<?php $titre='Performances des modèles'; require __DIR__.'/includes/header.php'; ?>
<div class="carte mb-3 table-responsive"><h2 class="h5">Classification</h2><table class="table"><tr><th>Modèle<th>Accuracy<th>Precision<th>Recall<th>F1-score<th>AUC-ROC</tr>
<tr><td>Régression logistique<td>0,578<td>0,291<td>0,636<td>0,399<td>à fournir</tr>
<tr><td>Arbre de décision<td>0,598<td>0,298<td>0,608<td>0,400<td>à fournir</tr></table></div>
<div class="row g-3 mb-3"><?php foreach(['Régression logistique'=>[255844,199312,46857,81782],'Arbre de décision'=>[270986,184170,50449,78190]] as $nom=>[$vn,$fp,$fn,$vp]): $c=fn($v)=>"<td style='background:rgba(32,184,166,".round($v/300000,2).")'>".number_format($v,0,',',' '); ?>
<div class="col-lg-6"><div class="carte"><h2 class="h6">Matrice de confusion : <?= $nom ?></h2><table class="table matrice"><tr><th><th>Prédit à l’heure<th>Prédit en retard</tr><tr><th>Réel à l’heure<?= $c($vn).$c($fp) ?></tr><tr><th>Réel en retard<?= $c($fn).$c($vp) ?></tr></table></div></div>
<?php endforeach ?></div>
<div class="carte mb-3"><h2 class="h5">Régression</h2><table class="table"><tr><th>Modèle<th>MAE<th>RMSE<th>R²</tr><tr><td>HistGradientBoosting<td>25,8 min<td>60,9 min<td>0,014</tr></table>Mesuré sur 3 000 vols du fichier de test. Le R² proche de 0 montre que les minutes de retard sont très difficiles à prévoir.</div>
<div class="carte mb-3"><h2 class="h5">Courbe ROC et importance des variables</h2>En attente des résultats de l’équipe ML.</div>
<div class="carte"><h2 class="h5">Conclusion</h2>Les F1-scores sont presque égaux (0,399 et 0,400). La régression logistique détecte plus de retards (recall 0,636), l’arbre produit moins de fausses alertes. La precision reste faible : environ 7 alertes sur 10 sont fausses.</div>
<div class='carte mt-3'><h2 class='h5'>Modèles de la page Prediction</h2>Arbre et régression logistique réentraînés sur 80 % du fichier de test puis calibrés. AUC-ROC sur les 20 % restants : 0,664 et 0,638. Le tableau de classification ci-dessus présente les résultats d’origine de l’équipe.</div>
<?php require __DIR__.'/includes/footer.php';
