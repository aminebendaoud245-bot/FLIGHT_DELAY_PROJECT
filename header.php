<?php require_once __DIR__.'/config.php'; $page=basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $titre ?> | Flight Delay Prediction</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-expand-xl verre barre mx-2 mx-md-4 mt-3 px-3">
  <a class="navbar-brand marque" href="dashboard.php"><span class="logo"><i class="fa-solid fa-plane"></i></span> Flight Delay Prediction</a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
  <div class="collapse navbar-collapse" id="menu"><ul class="navbar-nav mx-auto gap-1">
  <?php foreach(['dashboard.php'=>'Dashboard','analyse.php'=>'Flight Analysis','prediction.php'=>'Prediction','statistics.php'=>'Statistics','history.php'=>'History'] as $u=>$n): ?>
    <li><a class="nav-link <?= $page===$u?'actif':'' ?>" href="<?= $u ?>"><?= $n ?></a></li><?php endforeach ?>
    <li class="dropdown"><a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Settings</a><ul class="dropdown-menu">
      <li><a class="dropdown-item" href="accueil.php">À propos du projet</a></li><li><a class="dropdown-item" href="methode.php">Méthode et limites</a></li></ul></li>
  </ul>
  <div class="d-flex align-items-center gap-3">
    <div class="dropdown"><button class="rond" data-bs-toggle="dropdown" aria-label="Notifications"><i class="fa-regular fa-bell"></i></button><div class="dropdown-menu dropdown-menu-end p-3 small">Aucune notification.</div></div>
    <span class="rond avatar" title="Profil utilisateur">B</span>
  </div></div>
</nav>
<main class="container-fluid p-3 p-md-4">
<div class="d-flex flex-wrap align-items-center gap-2 mb-4"><div class="me-auto"><h1 class="h3 mb-1"><?= $titre ?></h1>
<?php if(!empty($soustitre)) echo "<p class='gris m-0'>$soustitre</p>"; ?></div>
<?php if(DEMO_MODE): ?><span class="badge-etat ok">Mode démonstration</span><?php endif ?></div>
