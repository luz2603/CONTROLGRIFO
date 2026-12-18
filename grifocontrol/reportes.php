<?php require 'config.php';$u=auth(true);
$d=$_GET['desde']??date('Y-m-01');$a=$_GET['hasta']??date('Y-m-d');$r=[$d.' 00:00:00',$a.' 23:59:59'];
head('Reportes',$u);
echo '<form class="row g-2 mb-3 no-print">'.campo('desde','Desde',$d,'date').campo('hasta','Hasta',$a,'date').'<div class="col-md-4 align-self-end"><button class="btn btn-primary">Filtrar</button> <button type="button" class="btn btn-outline-primary" onclick="print()">Imprimir</button> <a class="btn btn-success" href="exportar.php?'.h(http_build_query(['desde'=>$d,'hasta'=>$a])).'">Excel (CSV)</a></div></form>';
echo '<p class="fs-5">Puntos acumulados: <b>'.q('SELECT COALESCE(SUM(puntos),0) FROM acumulaciones WHERE fecha BETWEEN ? AND ?',$r)->fetchColumn().'</b><br>Puntos canjeados: <b>'.q('SELECT COALESCE(SUM(puntos),0) FROM canjes WHERE fecha BETWEEN ? AND ?',$r)->fetchColumn().'</b></p>';
function rep($t,$cab,$sql,$p){echo "<h2 class='h5'>$t</h2>";$f=[];foreach(q($sql,$p) as $x)$f[]=array_map('h',array_values($x));tabla($cab,$f);}
rep('Clientes inscritos en el periodo, por categoría',['Categoría','Total','Activos'],'SELECT categoria,COUNT(*),SUM(activo) FROM clientes WHERE creado BETWEEN ? AND ? GROUP BY categoria',$r);
rep('Promociones activas y vencidas del periodo',['Promoción','Inicio','Fin','Estado'],"SELECT nombre,inicio,fin,IF(fin<CURDATE(),'Vencida',IF(activa=0,'Inactiva',IF(inicio>CURDATE(),'Programada','Activa'))) FROM promociones WHERE inicio<=? AND fin>=?",[$a,$d]);
rep('Beneficios y premios entregados',['Fecha','Cliente','Premio','Puntos'],'SELECT k.fecha,c.nombre,k.premio,k.puntos FROM canjes k JOIN clientes c ON c.id=k.cliente_id WHERE k.fecha BETWEEN ? AND ? ORDER BY k.fecha',$r);
foot();
