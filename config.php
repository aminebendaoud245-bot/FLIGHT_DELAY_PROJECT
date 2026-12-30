<?php
const DEMO_MODE = false;                             // true = simulation sans Python
const API_URL   = 'http://127.0.0.1:8000/predict';
const RISK_LOW = 0.20;  const RISK_HIGH = 0.35;      // provisoires, selon les probabilités calibrées
const EQUIPE    = ['Bendaoud Mohamed Amine','Nouha Mangari','Ihsane Ahaizoune'];
const ENCADRANT = 'Pr. Youness Abouqora';

// Lit data/stats.csv (agrégats du jeu de test)
function lire_stats(): array {
    $f = fopen(__DIR__.'/../data/stats.csv','r'); $h = fgetcsv($f, 0, ',', '"', ''); $l = [];
    while ($r = fgetcsv($f, 0, ',', '"', '')) $l[] = array_combine($h,$r);
    fclose($f); return $l;
}
function uniques(array $l, string $k): array { $u = array_unique(array_column($l,$k)); sort($u); return $u; }
