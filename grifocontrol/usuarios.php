<?php require 'config.php';$u=auth(true);
if($_POST){$a=$_POST['accion'];
  if($a==='regla'){$k=['monto_minimo','soles_por_punto','bono_desde','bono_puntos','vis_ocasional','vis_regular','vis_permanente','dias','puntos_por_tramo'];$d=array_map(fn($x)=>(float)($_POST[$x]??0),$k);
  if(min($d)<0||$d[1]<=0||$d[4]<1||$d[5]<=$d[4]||$d[6]<=$d[5]||$d[7]<1||$d[8]<1)ir('usuarios.php','Revise los valores: las visitas deben ir de menor a mayor (Ocasional, Regular, Permanente)','error');
  q('UPDATE config SET '.implode('=?,',$k).'=? WHERE id=1',$d);}
  elseif($a==='eliminar'){if($_POST['id']==$u['id'])ir('usuarios.php','No puede eliminarse a sí mismo','error');try{q('DELETE FROM usuarios WHERE id=?',[$_POST['id']]);}catch(PDOException $e){ir('usuarios.php','Ese usuario tiene movimientos. Desactívelo en su lugar.','error');}}
  elseif($a==='estado'){if($_POST['id']==$u['id'])ir('usuarios.php','No puede desactivarse a sí mismo','error');q('UPDATE usuarios SET activo=1-activo WHERE id=?',[$_POST['id']]);}
  else{if(strlen($_POST['clave'])<8)ir('usuarios.php','La contraseña requiere 8 caracteres','error');
    try{q('INSERT INTO usuarios(nombre,usuario,clave,rol) VALUES(?,?,?,?)',[$_POST['nombre'],$_POST['usuario'],password_hash($_POST['clave'],PASSWORD_DEFAULT),$_POST['rol']]);}catch(PDOException $e){ir('usuarios.php','Ese usuario ya existe','error');}}
  ir('usuarios.php','Cambios guardados');}
head('Configuración y usuarios',$u);
$g=q('SELECT * FROM config WHERE id=1')->fetch();echo '<form method="post" class="card p-3 mb-3"><h2 class="h5">Reglas de puntos y categorías</h2><div class="row g-2">'.csrf();
foreach(['monto_minimo'=>'Dar puntos desde compras de S/','soles_por_punto'=>'Por cada S/ de compra','puntos_por_tramo'=>'Se dan estos puntos (1, 2 o más)','bono_desde'=>'Dar bono desde compras de S/','bono_puntos'=>'Puntos extra del bono','vis_ocasional'=>'Ocasional desde la visita N.°','vis_regular'=>'Regular desde la visita N.°','vis_permanente'=>'Permanente desde la visita N.°','dias'=>'Días sin venir para bajar un nivel'] as $n=>$l)
  echo campo($n,$l,$g[$n],'number','placeholder="Ej. 10" step="'.(in_array($n,['monto_minimo','soles_por_punto','bono_desde'])?'0.01':'1').'" min="0" required');
echo '</div><button class="btn btn-primary mt-3" name="accion" value="regla">Guardar reglas</button></form>';
echo '<form method="post" class="card p-3 mb-3"><div class="row g-2">'.csrf().campo('nombre','Nombre completo','','text','required placeholder="Ej. Ana Ruiz"').campo('usuario','Usuario','','text','required placeholder="Ej. aruiz"').campo('clave','Contraseña','','password','required placeholder="Ej. 8 letras y números"').lista('rol','Rol',['operador'=>'Operador','admin'=>'Administrador']).'</div><button class="btn btn-primary mt-2" name="accion" value="crear">Crear usuario</button></form>';
$f=[];foreach(q('SELECT * FROM usuarios') as $x)$f[]=[h($x['nombre']),h($x['usuario']),$x['rol'],boton('estado',$x['id'],$x['activo']?'Desactivar':'Activar').' '.eliminar($x['id'],'¿Eliminar este usuario?')];
tabla(['Nombre','Usuario','Rol','Estado'],$f);foot();
