<?php require 'config.php';$u=auth();
function saldo($id){return (int)q('SELECT (SELECT COALESCE(SUM(puntos),0) FROM acumulaciones WHERE cliente_id=?)-(SELECT COALESCE(SUM(puntos),0) FROM canjes WHERE cliente_id=?)',[$id,$id])->fetchColumn();}
function vigente($id,$cat){return q("SELECT * FROM promociones WHERE id=? AND activa=1 AND CURDATE() BETWEEN inicio AND fin AND publico IN('Ambos',?)",[$id,$cat])->fetch();}
if(isset($_GET['constancia'])){
  $k=q('SELECT k.*,c.nombre,c.documento,c.placa,u.nombre operador FROM canjes k JOIN clientes c ON c.id=k.cliente_id JOIN usuarios u ON u.id=k.usuario_id WHERE k.id=?',[$_GET['constancia']])->fetch();
  if(!$k)ir('puntos.php','Constancia no encontrada','error');
  head('Constancia de canje',$u);
  echo '<div class="card p-4">';foreach(['N.°'=>$k['id'],'Fecha'=>$k['fecha'],'Cliente'=>$k['nombre'],'DNI/RUC'=>$k['documento'],'Placa'=>$k['placa'],'Premio o beneficio'=>$k['premio'],'Puntos descontados'=>$k['puntos'],'Saldo restante'=>$k['saldo_restante'],'Atendido por'=>$k['operador']] as $n=>$val)echo "<p><b>$n:</b> ".h($val).'</p>';
  echo '<div class="d-flex justify-content-around text-center" style="margin-top:80px"><span>_______________________<br>Firma del cliente</span><span>_______________________<br>Firma del operador</span></div><p class="small mt-4">Documento interno. No es un comprobante fiscal.</p></div><button class="btn btn-primary mt-3 no-print" onclick="window.print()">Imprimir o guardar PDF</button>';foot();exit;}
$c=q('SELECT * FROM clientes WHERE id=?',[$_REQUEST['cliente']??0])->fetch();
if($_POST){
  if($c && in_array($_POST['accion'],['del_a','del_k'])){auth(true);$url="puntos.php?cliente={$c['id']}";$db->beginTransaction();q('SELECT id FROM clientes WHERE id=? FOR UPDATE',[$c['id']]);
    q('DELETE FROM '.($_POST['accion']==='del_a'?'acumulaciones':'canjes').' WHERE id=? AND cliente_id=?',[$_POST['id'],$c['id']]);
    if(saldo($c['id'])<0){$db->rollBack();ir($url,'No se puede eliminar: esos puntos ya fueron canjeados','error');}
    $db->commit();ir($url,'Registro eliminado');}
  if(!$c||!$c['activo'])ir('puntos.php','Cliente no válido o inactivo','error');
  $url="puntos.php?cliente={$c['id']}";$pid=(int)($_POST['promo']??0);
  $p=$pid?vigente($pid,$c['categoria']):null;
  if($pid&&(!$p||($p['condiciones']&&empty($_POST['cumple']))))ir($url,'La promoción no está vigente o falta confirmar sus condiciones','error');
  if($_POST['accion']==='acumular'){
    $monto=round((float)$_POST['monto'],2);$ref=strtoupper(trim($_POST['referencia']));
    if($monto<=0||str_starts_with($ref,'GC-'))ir($url,'Ingrese un monto válido. Las boletas GC- son automáticas','error');
    $auto=$ref==='';if($auto)$ref='TMP-'.bin2hex(random_bytes(8));
    if($p&&($p['tipo']!=='puntos_extra'||$monto<$p['monto_minimo']))ir($url,'El consumo no cumple la promoción','error');
    $pts=(int)floor($monto/q('SELECT soles_por_punto FROM config WHERE id=1')->fetchColumn()+0.000001)*(int)q('SELECT puntos_por_tramo FROM config WHERE id=1')->fetchColumn()+($p?(int)$p['valor']:0);
    $g=q('SELECT * FROM config WHERE id=1')->fetch();if($monto>=$g['bono_desde'])$pts+=(int)$g['bono_puntos'];
    if($monto<$g['monto_minimo'])$pts=$p?(int)$p['valor']:0;
    try{q('INSERT INTO acumulaciones(cliente_id,referencia,monto,puntos,promocion_id,usuario_id,fecha) VALUES(?,?,?,?,?,?,?)',[$c['id'],$ref,$monto,$pts,$p?$pid:null,$u['id'],date('Y-m-d H:i:s')]);}
    catch(PDOException $e){ir($url,($e->errorInfo[1]??0)==1062?'Esa referencia ya generó puntos':'No se pudo registrar','error');}
    if($auto){$nid=$db->lastInsertId();$ref='GC-'.str_pad($nid,6,'0',STR_PAD_LEFT);q('UPDATE acumulaciones SET referencia=? WHERE id=?',[$ref,$nid]);}
    ir($url,"Boleta $ref: se acumularon $pts puntos");
  }
  if(!$p||$p['tipo']==='puntos_extra')ir($url,'Seleccione un beneficio canjeable','error');
  $db->beginTransaction();
  q('SELECT id FROM clientes WHERE id=? FOR UPDATE',[$c['id']]);
  $s=saldo($c['id']);$costo=(int)$p['costo_puntos'];
  if($costo<1||$costo>$s){$db->rollBack();ir($url,'Saldo insuficiente','error');}
  $premio=$p['nombre'].($p['tipo']==='descuento'?' (descuento S/ '.$p['valor'].')':'');
  q('INSERT INTO canjes(cliente_id,premio,puntos,saldo_restante,promocion_id,usuario_id,fecha) VALUES(?,?,?,?,?,?,?)',[$c['id'],$premio,$costo,$s-$costo,$pid,$u['id'],date('Y-m-d H:i:s')]);
  $id=$db->lastInsertId();$db->commit();ir("puntos.php?constancia=$id",'Canje registrado');
}
head('Puntos y beneficios',$u);
if(!$c){echo '<input id="buscar" class="form-control mb-3" placeholder="Buscar cliente por nombre, DNI/RUC, teléfono o placa">';$f=[];foreach(q('SELECT * FROM clientes WHERE activo=1 ORDER BY nombre') as $r)$f[]=[h($r['nombre']),h($r['documento']),h($r['telefono']),h($r['placa']),"<a href='?cliente={$r['id']}' class='btn btn-sm btn-primary'>Atender</a>"];tabla(['Cliente','Documento','Teléfono','Placa',''],$f);foot();exit;}
echo '<div class="card panel p-4 mb-3"><h2 class="h4">'.h($c['nombre']).'</h2><div>'.h("{$c['documento']} | {$c['telefono']} | {$c['placa']} | {$c['categoria']}").($c['activo']?'':' | Inactivo').'</div><span class="saldo">'.saldo($c['id']).' pts</span><div>Visitas registradas: <b>'.count($visitas[$c['id']]??[]).'</b><br>Últimas visitas: '.implode(', ',array_map(fn($t)=>$t->format('d/m/Y H:i'),array_reverse(array_slice($visitas[$c['id']]??[],-5)))).'</div></div>';
$pr=q("SELECT * FROM promociones WHERE activa=1 AND CURDATE() BETWEEN inicio AND fin AND publico IN('Ambos',?)",[$c['categoria']])->fetchAll();
$f=[];$extra=[0=>'Sin promoción'];$canje=[];
foreach($pr as $p){$f[]=[h($p['nombre']),h($p['descripcion']),h($p['condiciones']),$p['fin']];if($p['tipo']==='puntos_extra')$extra[$p['id']]="{$p['nombre']} (+".(int)$p['valor']." pts, desde S/ {$p['monto_minimo']})";else $canje[$p['id']]="{$p['nombre']} ({$p['costo_puntos']} pts)";}
tabla(['Promoción vigente','Descripción','Condiciones','Hasta'],$f);
$ok='<label class="my-2"><input type="checkbox" name="cumple" value="1"> Verifiqué las condiciones de la promoción</label>';
$ini='<form method="post" class="card p-3 mb-3">'.csrf()."<input type='hidden' name='cliente' value='{$c['id']}'>";
if($c['activo']){
  echo $ini.'<h2 class="h5">Registrar compra y visita</h2><div class="row g-2">'.campo('referencia','Boleta del grifo (opcional)','','text','placeholder="Ej. B001-4521"','Si lo deja vacío, el número se genera solo.').campo('monto','Total de la compra (S/)','','number','step="0.01" min="0.01" required placeholder="Ej. 80.00"').lista('promo','Promoción',$extra).'</div>'.$ok.'<p>Puntos estimados: <b id="calc">0</b></p><button class="btn btn-primary" name="accion" value="acumular">Registrar compra</button></form>';
  if($canje)echo str_replace('<form ','<form data-confirmar="¿Confirmar el canje?" ',$ini).'<h2 class="h5">Canjear beneficio</h2><input type="hidden" name="accion" value="canjear"><div class="row">'.lista('promo','Premio que desea canjear',$canje).'</div>'.$ok.'<p id="queda" class="fw-bold"></p><button class="btn btn-success">Canjear puntos</button></form>';
  if($canje){$costos=[];foreach($pr as $p)if($p['tipo']!=='puntos_extra')$costos[$p['id']]=(int)$p['costo_puntos'];
    echo '<script>(()=>{const m='.json_encode((object)$costos).',s='.saldo($c['id']).',q=document.getElementById("queda"),e=q.closest("form").querySelector("select"),f=()=>{const r=s-m[e.value];q.textContent=r>=0?"Cuesta "+m[e.value]+" puntos. Le quedarán "+r:"Le faltan "+(-r)+" puntos";q.className="fw-bold text-"+(r>=0?"success":"danger")};e.onchange=f;f()})()</script>';}
  $regla=(float)q('SELECT soles_por_punto FROM config WHERE id=1')->fetchColumn();
  $g=q('SELECT * FROM config WHERE id=1')->fetch();$bd=(float)$g['bono_desde'];$bp=(int)$g['bono_puntos'];
  echo "<p class='alert alert-info'>Se dan puntos desde S/ {$g['monto_minimo']}: {$g['puntos_por_tramo']} por cada S/ $regla. Compras desde S/ $bd suman $bp puntos extra.</p>";
  $bonos=[];foreach($pr as $p)if($p['tipo']==='puntos_extra')$bonos[$p['id']]=[(int)$p['valor'],(float)$p['monto_minimo']];
  echo "<script>document.addEventListener('input',()=>{const m=+document.querySelector('[name=monto]').value,x=(".json_encode((object)$bonos).")[document.querySelector('[name=promo]').value];document.getElementById('calc').textContent=(m>={$g['monto_minimo']}?Math.floor(m/$regla+1e-6)*{$g['puntos_por_tramo']}+(m>=$bd?$bp:0):0)+(x&&m>=x[1]?x[0]:0)})</script>";
}
$f=[];foreach(q("SELECT a.id,'a' t,a.fecha,CONCAT('Compra ',a.referencia,' (S/ ',a.monto,')') d,p.nombre promo,CAST(a.puntos AS SIGNED) pts FROM acumulaciones a LEFT JOIN promociones p ON p.id=a.promocion_id WHERE a.cliente_id=? UNION ALL SELECT id,'k',fecha,CONCAT('Canje: ',premio),NULL,-CAST(puntos AS SIGNED) FROM canjes WHERE cliente_id=? ORDER BY fecha DESC",[$c['id'],$c['id']]) as $r)
  $f[]=[$r['fecha'],h($r['d']),h($r['promo']),$r['pts'],($r['t']==='k'?"<a class='btn btn-sm btn-outline-primary' href='?constancia={$r['id']}'>Reimprimir</a> ":'').($u['rol']==='admin'?eliminar($r['id'],'¿Eliminar este registro? El saldo cambiará.','del_'.$r['t'],"<input type='hidden' name='cliente' value='{$c['id']}'>"):'')];
echo '<h2 class="h5">Historial</h2>';tabla(['Fecha','Detalle','Promoción','Puntos','Acciones'],$f);foot();
