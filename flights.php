<div class="carte"><div class="d-flex flex-wrap gap-2 align-items-center mb-2"><h2 class="h5 me-auto mb-0">Recent Flights</h2>
<input type="search" id="q" class="form-control w-auto" placeholder="Rechercher un vol" aria-label="Rechercher un vol">
<?php foreach(['Tous'=>'','On Time'=>'On Time','Delayed'=>'Delayed','Cancelled'=>'Cancelled'] as $n=>$v) echo "<button class='btn btn-sm btn-light filtre' data-v='$v'>$n</button>"; ?></div>
<p class="gris small">Données fictives de démonstration.</p>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Flight Number<th>Airline<th>Departure<th>Arrival<th>Scheduled Time<th>Actual Time<th>Delay<th>Status</tr></thead><tbody id="vols">
<?php foreach([['DM101','AA','DFW','BOS','08:15','08:18','3 min','On Time'],['DM214','DL','ATL','LAX','09:40','10:27','47 min','Delayed'],['DM327','UA','ORD','DEN','11:05','11:05','0 min','On Time'],['DM432','WN','LAS','PHX','13:20','—','—','Cancelled'],['DM548','B6','JFK','MCO','15:50','16:24','34 min','Delayed'],['DM655','AS','SEA','SFO','18:30','18:34','4 min','On Time']] as $v):
$etat=array_pop($v); $c=['On Time'=>'ok','Delayed'=>'ret','Cancelled'=>'ann'][$etat];
echo '<tr data-v="'.$etat.'"><td>'.implode('<td>',$v)."<td><span class='badge-etat $c'>$etat</span></tr>"; endforeach ?>
</tbody></table></div></div>
<script>
(() => { let etat = ''; const q = document.getElementById('q');
  const filtrer = () => document.querySelectorAll('#vols tr').forEach(tr => tr.hidden =
    !((!etat || tr.dataset.v === etat) && tr.textContent.toLowerCase().includes(q.value.toLowerCase())));
  q.addEventListener('input', filtrer);
  document.querySelectorAll('.filtre').forEach(b => b.onclick = () => { etat = b.dataset.v; filtrer(); });
})();
</script>
