<?php require 'config.php';$u=auth();$adm=$u['rol']==='admin';
if($_POST){auth(true);$id=(int)($_POST['id']??0);
  if($_POST['accion']==='estado'){q('UPDATE clientes SET activo=1-activo WHERE id=?',[$id]);ir('clientes.php','Estado actualizado');}
  if($_POST['accion']==='eliminar'){$db->beginTransaction();foreach(['canjes','acumulaciones'] as $t)q("DELETE FROM $t WHERE cliente_id=?",[$id]);q('DELETE FROM clientes WHERE id=?',[$id]);$db->commit();ir('clientes.php','Cliente eliminado');}
  $d=[trim($_POST['nombre']),trim($_POST['documento']),trim($_POST['telefono']),strtoupper(trim($_POST['placa']))];
  if(!preg_match('/^(\d{8}|\d{11})$/',$d[1]))ir('clientes.php','El DNI tiene 8 dígitos y el RUC 11','error');
  try{ $id?q('UPDATE clientes SET nombre=?,documento=?,telefono=?,placa=? WHERE id=?',[...$d,$id]):q('INSERT INTO clientes(nombre,documento,telefono,placa) VALUES(?,?,?,?)',$d);}
  catch(PDOException $e){ir('clientes.php','No se guardó: revise si el documento ya existe','error');}
  ir('clientes.php','Cliente guardado');}
head('Clientes',$u);
if($adm){$c=q('SELECT * FROM clientes WHERE id=?',[$_GET['editar']??0])->fetch()?:[];
  echo '<form method="post" class="card p-3 mb-3"><div class="row g-2">'.csrf().'<input type="hidden" name="id" value="'.($c['id']??0).'">'.campo('nombre','Nombre completo o razón social',$c['nombre']??'','text','required placeholder="Ej. María Torres"').campo('documento','DNI o RUC',$c['documento']??'','text','required inputmode="numeric"','DNI: 8 dígitos. RUC: 11 dígitos.').campo('telefono','Celular (opcional)',$c['telefono']??'','tel','placeholder="987654321"').campo('placa','Placa del vehículo (opcional)',$c['placa']??'','text','placeholder="ABC-123"').'</div><button class="btn btn-primary mt-3" name="accion" value="guardar">Guardar cliente</button></form>';}
echo '<p class="text-muted">La categoría (Ocasional, Regular o Permanente) sube con las visitas y baja si el cliente deja de venir.</p><input id="buscar" class="form-control mb-3" placeholder="Buscar por nombre, DNI/RUC, teléfono o placa">';
$f=[];foreach(q('SELECT * FROM clientes ORDER BY nombre') as $c)$f[]=[h($c['nombre']),h($c['documento']),h($c['telefono']),h($c['placa']),$c['categoria'],count($visitas[$c['id']]??[]),$c['activo']?'Activo':'Inactivo',"<a class='btn btn-sm btn-primary' href='puntos.php?cliente={$c['id']}'>Perfil</a> ".($adm?"<a class='btn btn-sm btn-outline-secondary' href='?editar={$c['id']}'>Editar</a> ".boton('estado',$c['id'],$c['activo']?'Desactivar':'Activar').' '.eliminar($c['id'],'¿Eliminar a '.$c['nombre'].'? Se borrarán también sus puntos e historial. No se puede deshacer.'):'')];
tabla(['Nombre','Documento','Teléfono','Placa','Categoría','Visitas','Estado','Acciones'],$f);foot();
