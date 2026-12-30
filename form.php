<?php if(session_status()!==PHP_SESSION_ACTIVE) session_start(); $_SESSION['csrf']??=bin2hex(random_bytes(16)); $s=lire_stats(); ?>
<div class="carte"><h2 class="h5 mb-3">Predict Flight Delay</h2>
<form id="f" class="row g-3" novalidate><input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
<?php foreach(['compagnie'=>['Airline','AIRLINE_CODE'],'origine'=>['Departure Airport','ORIGIN'],'destination'=>['Arrival Airport','ORIGIN']] as $id=>[$lib,$k]): ?>
<label class="col-md-4 small"><?= $lib ?><select name="<?= $id ?>" class="form-select" required><option value="">Choisir</option><?php foreach(uniques($s,$k) as $o) echo "<option>".htmlspecialchars($o)."</option>"; ?></select></label>
<?php endforeach ?>
<label class="col-md-4 small">Departure Date<input type="date" name="date" class="form-control" required></label>
<label class="col-md-4 small">Departure Time<input type="time" name="depart" class="form-control" required></label>
<label class="col-md-4 small">Arrival Time<input type="time" name="arrivee" class="form-control" required></label>
<label class="col-md-4 small">Distance (si trajet inconnu)<input type="number" name="distance" min="1" max="6000" class="form-control"></label>
<label class="col-md-4 small">Weather (non utilisé)<select name="meteo" class="form-select"><option value="">Choisir</option><option>Clear</option><option>Cloudy</option><option>Rain</option><option>Snow</option><option>Storm</option></select></label>
<div class="col-md-4 d-flex align-items-end"><button class="btn btn-principal w-100" id="go">Predict Delay</button></div></form>
<div id="erreur" class="alert alert-danger mt-3 d-none" role="alert"></div>
<div id="res" class="mt-3 d-none" aria-live="polite">
<div class="alert alert-warning small" id="simu">Simulation : résultat fixe, aucun modèle n’est connecté.</div>
<div class="row g-3"><div class="col-sm-4"><span class="gris small">Prediction Result</span><div class="chiffre" id="minutes"></div></div>
<div class="col-sm-4"><span class="gris small">Delay Probability</span><div class="chiffre" id="proba"></div><div class="progress"><div id="jauge"></div></div></div>
<div class="col-sm-4"><span class="gris small">Risk Level</span><div><span id="classe"></span></div></div></div>
<p class="gris small mt-2" id="detail"></p><p class="mt-3 mb-0"><b>Recommendation :</b> <span id="conseil"></span></p></div>
<p class="gris small mt-3 mb-0">Cette prédiction est une estimation indicative basée sur les données historiques. Elle ne garantit pas le retard réel du vol.</p></div>
<script src="assets/js/main.js"></script>
