<?php require 'config.php';auth(true);
$d=$_GET['desde']??date('Y-m-01');$a=$_GET['hasta']??date('Y-m-d');$r=[$d.' 00:00:00',$a.' 23:59:59'];
header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="movimientos.csv"');
$out=fopen('php://output','w');fwrite($out,"\xEF\xBB\xBF");
fputcsv($out,['Fecha','Tipo','Cliente','Detalle','Puntos'],';','"','');
$sql="SELECT a.fecha,'Acumulación',c.nombre,a.referencia,a.puntos FROM acumulaciones a JOIN clientes c ON c.id=a.cliente_id WHERE a.fecha BETWEEN ? AND ? UNION ALL SELECT k.fecha,'Canje',c.nombre,k.premio,k.puntos FROM canjes k JOIN clientes c ON c.id=k.cliente_id WHERE k.fecha BETWEEN ? AND ? ORDER BY 1";
foreach(q($sql,[...$r,...$r]) as $x)fputcsv($out,array_map(fn($v)=>preg_match('/^[=+\-@]/',(string)$v)?"'$v":$v,array_values($x)),';','"','');
