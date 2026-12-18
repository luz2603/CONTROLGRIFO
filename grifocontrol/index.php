<?php require 'config.php';$u=auth();head('Hola, '.$u['nombre'],$u);
$t=[['people','Clientes activos','SELECT COUNT(*) FROM clientes WHERE activo=1','clientes'],['gift','Promociones vigentes','SELECT COUNT(*) FROM promociones WHERE activa=1 AND CURDATE() BETWEEN inicio AND fin',$u['rol']==='admin'?'promociones':'puntos'],['star','Puntos otorgados hoy','SELECT COALESCE(SUM(puntos),0) FROM acumulaciones WHERE DATE(fecha)=CURDATE()','puntos'],['receipt','Canjes hoy','SELECT COUNT(*) FROM canjes WHERE DATE(fecha)=CURDATE()','puntos']];
echo '<a class="btn btn-primary btn-lg mb-3" href="puntos.php"><i class="bi bi-search me-2"></i>Atender cliente</a><div class="row g-3 mb-4">';
foreach($t as [$i,$n,$s,$l])echo "<div class='col-6 col-xl-3'><a class='card p-3 text-decoration-none h-100' href='$l.php'><i class='bi bi-$i fs-3 text-info'></i><span class='saldo'>".q($s)->fetchColumn()."</span>$n</a></div>";
echo '</div><div class="card p-3 mb-4"><h2 class="h5">Puntos otorgados en los últimos 7 días</h2>';
$dias=q('SELECT DATE(fecha),SUM(puntos) FROM acumulaciones WHERE fecha>=CURDATE()-INTERVAL 6 DAY GROUP BY DATE(fecha)')->fetchAll(PDO::FETCH_KEY_PAIR);
$max=max(1,...array_map('intval',array_values($dias)),...[0]);
for($i=6;$i>=0;$i--){$d=date('Y-m-d',strtotime("-$i day"));$v=(int)($dias[$d]??0);
  echo "<div class='d-flex align-items-center gap-2 mb-1'><span style='width:50px'>".date('d/m',strtotime($d))."</span><div class='progress flex-grow-1'><div class='progress-bar bg-info' style='width:".round($v*100/$max)."%'></div></div><b style='width:50px'>$v</b></div>";}
echo '</div><h2 class="h5">Clientes con más puntos disponibles</h2>';
$f=[];foreach(q('SELECT c.id,c.nombre,c.categoria,COALESCE((SELECT SUM(puntos) FROM acumulaciones WHERE cliente_id=c.id),0)-COALESCE((SELECT SUM(puntos) FROM canjes WHERE cliente_id=c.id),0) saldo FROM clientes c WHERE c.activo=1 ORDER BY saldo DESC LIMIT 5') as $r)$f[]=["<a href='puntos.php?cliente={$r['id']}'>".h($r['nombre']).'</a>',$r['categoria'],$r['saldo']];
tabla(['Cliente','Categoría','Saldo'],$f);foot();
