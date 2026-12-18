<?php require 'config.php';
if(isset($_GET['salir'])){$_SESSION=[];session_destroy();ir('login.php');}
if($_POST){$u=q('SELECT * FROM usuarios WHERE usuario=? AND activo=1',[$_POST['usuario']])->fetch();
  if($u && password_verify($_POST['clave'],$u['clave'])){session_regenerate_id(true);$_SESSION['uid']=$u['id'];ir('index.php');}
  ir('login.php','Usuario o contraseña incorrectos','error');} ?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Ingresar | GrifoControl</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
body{min-height:100vh;display:grid;place-items:center;background:linear-gradient(135deg,#052a55,#0b69b3,#2fb4ea,#073b72);background-size:300% 300%;animation:fondo 12s ease infinite;overflow-x:hidden}
.caja{width:min(92vw,400px);border:0;border-radius:24px;box-shadow:0 20px 60px #0006;position:relative}
.logo{width:96px;height:96px;margin:-70px auto 12px;border-radius:50%;background:#ffc928;color:#073b72;font-size:3rem;display:grid;place-items:center;animation:salto 2.5s ease infinite}
.flota{position:fixed;color:#fff5;font-size:3rem;animation:salto 4s ease infinite}
.btn-entrar{background:#073b72;color:#fff;transition:transform .15s}.btn-entrar:hover{background:#0b69b3;color:#fff;transform:scale(1.04)}
@keyframes fondo{50%{background-position:100% 100%}}@keyframes salto{50%{transform:translateY(-14px)}}
@media(prefers-reduced-motion:reduce){*{animation:none!important}}
</style></head><body><main>
<i class="bi bi-gift flota" style="top:12%;left:10%"></i><i class="bi bi-star-fill flota" style="top:20%;right:12%;animation-delay:1s"></i><i class="bi bi-car-front flota" style="bottom:12%;left:15%;animation-delay:2s"></i><i class="bi bi-droplet-fill flota" style="bottom:18%;right:10%;animation-delay:.5s"></i>
<form method="post" class="card caja p-4 text-center"><?=csrf()?>
<div class="logo"><i class="bi bi-fuel-pump-fill"></i></div>
<h1 class="h3 fw-bold">GrifoControl</h1><p id="saludo">Suma puntos, gana premios</p>
<div class="btn-group mb-3"><button type="button" class="btn btn-outline-primary rol" data-u="admin">Administrador</button><button type="button" class="btn btn-outline-primary rol" data-u="operador">Operador</button></div>
<input class="form-control form-control-lg mb-3" name="usuario" id="usuario" placeholder="Usuario, ej. admin" required>
<div class="input-group mb-2"><input class="form-control form-control-lg" type="password" name="clave" id="clave" placeholder="Escriba su contraseña" required><button type="button" class="btn btn-outline-secondary" id="ver" aria-label="Mostrar contraseña"><i class="bi bi-eye"></i></button></div>
<small class="text-danger" id="mayus" hidden>Bloq Mayús está activado</small>
<button class="btn btn-entrar btn-lg mt-2">Ingresar</button></form>
<script>
const $=i=>document.getElementById(i);
document.querySelectorAll('.rol').forEach(b=>b.onclick=()=>{document.querySelectorAll('.rol').forEach(x=>x.classList.toggle('active',x===b));$('usuario').value=b.dataset.u;$('saludo').textContent='Hola, '+b.textContent.toLowerCase()+'. Escriba su contraseña';$('clave').focus()});
$('ver').onclick=()=>{const o=$('clave').type==='password';$('clave').type=o?'text':'password';$('ver').innerHTML='<i class="bi bi-eye'+(o?'-slash':'')+'"></i>'};
$('clave').onkeyup=e=>$('mayus').hidden=!e.getModifierState('CapsLock');
</script>
<?php foot();
