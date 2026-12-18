<?php require 'config.php';$u=auth(true);
if($_POST){$id=(int)$_POST['id'];
  if($_POST['accion']==='estado'){q('UPDATE promociones SET activa=1-activa WHERE id=?',[$id]);ir('promociones.php','Estado actualizado');}
  if($_POST['accion']==='eliminar'){try{q('DELETE FROM promociones WHERE id=?',[$id]);}catch(PDOException $e){ir('promociones.php','Tiene movimientos en el historial. Desactívela en su lugar.','error');}ir('promociones.php','Promoción eliminada');}
  $k=['nombre','descripcion','tipo','valor','costo_puntos','publico','inicio','fin','monto_minimo','condiciones'];
  $d=array_map(fn($x)=>trim($_POST[$x]),$k);
  if($_POST['fin']<$_POST['inicio'] || $_POST['valor']<=0 || $_POST['monto_minimo']<0 || ($_POST['tipo']!=='puntos_extra' && $_POST['costo_puntos']<1))ir('promociones.php','Revise fechas, valor, monto y costo en puntos (mínimo 1 para premio o descuento)','error');
  $id?q('UPDATE promociones SET '.implode('=?,',$k).'=? WHERE id=?',[...$d,$id]):q('INSERT INTO promociones('.implode(',',$k).') VALUES(?,?,?,?,?,?,?,?,?,?)',$d);
  ir('promociones.php','Promoción guardada');}
head('Premios y promociones',$u);$p=q('SELECT * FROM promociones WHERE id=?',[$_GET['editar']??0])->fetch()?:[];$v=fn($k,$d='')=>$p[$k]??$d;
echo '<form method="post" class="card p-3 mb-3"><div class="row g-2">'.csrf().'<input type="hidden" name="id" value="'.$v('id',0).'">'
.lista('tipo','¿Qué desea crear?',['premio'=>'Premio para canjear (gorra, canasta...)','descuento'=>'Descuento para canjear','puntos_extra'=>'Puntos extra al comprar'],$v('tipo','premio'))
.campo('nombre','Nombre',$v('nombre'),'text','required placeholder="Ej. Gorra del grifo"')
.campo('costo_puntos','Puntos para canjearlo',$v('costo_puntos'),'number','min="0" required placeholder="Ej. 30"')
.campo('valor','Cantidad que recibe',$v('valor',1),'number','step="0.01" min="0.01" required placeholder="Ej. 1"')
.campo('descripcion','Descripción (opcional)',$v('descripcion'),'text','placeholder="Ej. Gorra azul talla única"')
.lista('publico','¿Para quién?',['Ambos'=>'Todos','Ocasional'=>'Ocasionales','Regular'=>'Regulares','Permanente'=>'Permanentes'],$v('publico'))
.campo('inicio','Disponible desde',$v('inicio',date('Y-m-d')),'date','required','Ej. 01/12/2026')
.campo('fin','Disponible hasta',$v('fin'),'date','required','Ej. 31/12/2026')
.campo('monto_minimo','Compra mínima S/',$v('monto_minimo',0),'number','step="0.01" min="0" required placeholder="Ej. 50"')
.campo('condiciones','Condiciones (opcional)',$v('condiciones'),'text','placeholder="Ej. Máximo uno por cliente"')
.'</div><button class="btn btn-primary mt-3" name="accion" value="guardar">Guardar</button></form>';
echo <<<'JS'
<script>
(()=>{const t=document.querySelector('[name=tipo]'),caja=n=>document.querySelector('[name='+n+']').closest('label');
const f=()=>{const x=t.value==='puntos_extra',d=t.value==='descuento';
caja('costo_puntos').hidden=x;caja('monto_minimo').hidden=!x;
if(x)document.querySelector('[name=costo_puntos]').value=0;
caja('valor').firstChild.textContent=x?'Puntos extra que gana':d?'Descuento en soles (S/)':'Unidades que recibe';
document.querySelector('[name=valor]').placeholder=x?'Ej. 5':d?'Ej. 10':'Ej. 1';
document.querySelector('[name=nombre]').placeholder=x?'Ej. Bono navideño':d?'Ej. Descuento de S/ 10':'Ej. Gorra del grifo'};
t.onchange=f;f()})();
</script>
JS;
$f=[];foreach(q('SELECT * FROM promociones ORDER BY fin DESC') as $r)$f[]=[h($r['nombre']),$r['tipo'],$r['tipo']==='puntos_extra'?'-':$r['costo_puntos'].' pts',$r['publico'],"{$r['inicio']} a {$r['fin']}",!$r['activa']?'Inactiva':($r['fin']<date('Y-m-d')?'Vencida':($r['inicio']>date('Y-m-d')?'Programada':'Vigente')),"<a class='btn btn-sm btn-outline-secondary' href='?editar={$r['id']}'>Editar</a> ".boton('estado',$r['id'],$r['activa']?'Desactivar':'Activar').' '.eliminar($r['id'],'¿Eliminar esta promoción o premio?')];
tabla(['Nombre','Tipo','Cuesta','Público','Fechas','Estado','Acciones'],$f);foot();
