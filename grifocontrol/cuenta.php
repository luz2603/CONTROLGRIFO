<?php require 'config.php';$u=auth();
if($_POST){
  if(!password_verify($_POST['actual'],$u['clave']))ir('cuenta.php','La contraseña actual no coincide','error');
  if(strlen($_POST['nueva'])<8||$_POST['nueva']!==$_POST['repetir'])ir('cuenta.php','La nueva debe tener 8 caracteres y coincidir','error');
  q('UPDATE usuarios SET clave=? WHERE id=?',[password_hash($_POST['nueva'],PASSWORD_DEFAULT),$u['id']]);
  session_regenerate_id(true);ir('cuenta.php','Contraseña actualizada');}
head('Cambiar mi contraseña',$u);
echo '<form method="post" class="card p-3"><div class="row g-2">'.csrf().campo('actual','Contraseña actual','','password','required placeholder="La que usa hoy"').campo('nueva','Nueva contraseña','','password','required placeholder="Ej. MiClave2026"').campo('repetir','Repetir nueva','','password','required placeholder="Vuelva a escribir la nueva"').'</div><button class="btn btn-primary mt-3">Cambiar contraseña</button></form>';foot();
