<?php
if (session_status() === PHP_SESSION_NONE) { session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax']); session_start(); }
date_default_timezone_set('America/Lima');
$db = new PDO('mysql:host=localhost;dbname=grifocontrol;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'],$_POST['csrf']??'')) exit('Sesión vencida. Recargue la página.');
function q($sql,$p=[]){global $db;$s=$db->prepare($sql);$s->execute($p);return $s;}
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function csrf(){return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';}
function ir($url,$msg='',$tipo='success'){if($msg)$_SESSION['flash']=[$tipo,$msg];header("Location: $url");exit;}
function categorizar(){
  $g=q('SELECT * FROM config WHERE id=1')->fetch();$vis=[];
  foreach(q('SELECT cliente_id,fecha FROM acumulaciones ORDER BY cliente_id,fecha') as $r){
    $t=new DateTime($r['fecha']);$id=$r['cliente_id'];$ult=isset($vis[$id])?end($vis[$id]):null;
    if(!$ult||$t->getTimestamp()-$ult->getTimestamp()>=3*3600)$vis[$id][]=$t;
  }
  $GLOBALS['visitas']=$vis;
  $bajar=function($n,$veces)use($g){for(;$veces>0;$veces--){if($n>=$g['vis_permanente'])$n=$g['vis_regular'];elseif($n>=$g['vis_regular'])$n=$g['vis_ocasional'];}return $n;};
  foreach(q('SELECT id,categoria FROM clientes')->fetchAll() as $c){$n=0;$ant=null;
    foreach($vis[$c['id']]??[] as $d){if($ant)$n=$bajar($n,intdiv($ant->diff($d)->days,(int)$g['dias']));$n++;$ant=$d;}
    if($ant)$n=$bajar($n,intdiv($ant->diff(new DateTime())->days,(int)$g['dias']));
    $cat=$n>=$g['vis_permanente']?'Permanente':($n>=$g['vis_regular']?'Regular':($n>=$g['vis_ocasional']?'Ocasional':'Nuevo'));
    if($cat!==$c['categoria'])q('UPDATE clientes SET categoria=? WHERE id=?',[$cat,$c['id']]);
  }
}
function auth($admin=false){
  $u=q('SELECT * FROM usuarios WHERE id=? AND activo=1',[$_SESSION['uid']??0])->fetch();
  if(!$u) ir('login.php');
  if($admin && $u['rol']!=='admin') ir('index.php','Acceso solo para el administrador','error');
  global $db;if(!q("SHOW COLUMNS FROM config LIKE 'puntos_por_tramo'")->fetch())$db->exec('ALTER TABLE config ADD puntos_por_tramo INT NOT NULL DEFAULT 1');
  categorizar();
  return $u;
}
function campo($n,$l,$v='',$t='text',$x='required',$ayuda=''){return "<label class='col-md-4 fw-semibold'>$l<input class='form-control' type='$t' name='$n' value='".h($v)."' $x><small class='text-muted fw-normal'>$ayuda</small></label>";}
function lista($n,$l,$ops,$v=''){$o='';foreach($ops as $k=>$t)$o.="<option value='".h($k)."'".($k==$v?' selected':'').">".h($t)."</option>";return "<label class='col-md-4'>$l<select class='form-select' name='$n'>$o</select></label>";}
function tabla($cab,$filas){echo '<div class="card table-responsive mb-4"><table class="table table-hover align-middle mb-0"><thead><tr>';foreach($cab as $c)echo "<th>$c</th>";echo '</tr></thead><tbody>';foreach($filas as $f){echo '<tr>';foreach($f as $c)echo "<td>$c</td>";echo '</tr>';}if(!$filas)echo '<tr><td colspan="'.count($cab).'">Sin registros.</td></tr>';echo '</tbody></table></div>';}
function boton($accion,$id,$texto,$clase='outline-primary',$confirmar='',$extra=''){return "<form method='post' class='d-inline'".($confirmar?" data-confirmar='".h($confirmar)."'":'').">".csrf()."<input type='hidden' name='id' value='$id'><input type='hidden' name='accion' value='$accion'>$extra<button class='btn btn-sm btn-$clase'>$texto</button></form>";}
function eliminar($id,$msg,$accion='eliminar',$extra=''){return boton($accion,$id,'<i class="bi bi-trash"></i> Eliminar','outline-danger',$msg,$extra);}
function head($titulo,$u=null){
  $aqui=basename($_SERVER['PHP_SELF']);
  $menu=[['index','house','Inicio'],['clientes','people','Clientes'],['puntos','star','Puntos'],['cuenta','key','Mi clave']];
  if($u && $u['rol']==='admin')array_splice($menu,3,0,[['promociones','gift','Premios'],['reportes','bar-chart','Reportes'],['usuarios','gear','Ajustes']]); ?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=h($titulo)?> | GrifoControl</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;600&family=Barlow+Semi+Condensed:wght@700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{--azul:#073b72;--celeste:#2fb4ea;--fondo:#f0f6fa}
body{background:var(--fondo);font-family:Barlow,sans-serif;font-size:1.05rem}
h1,h2,.saldo,.marca{font-family:'Barlow Semi Condensed',sans-serif;color:var(--azul)}
.menu{background:var(--azul);display:flex;gap:4px;padding:10px;overflow-x:auto;white-space:nowrap}
.menu a{color:#cfe8f7;text-decoration:none;padding:9px 14px;border-radius:8px}
.menu a.activo,.menu a:hover{background:var(--celeste);color:#04233f}
.menu .marca{color:#fff;font-size:1.4rem}
@media(min-width:992px){.con-menu .menu{position:fixed;inset:0 auto 0 0;width:220px;flex-direction:column;padding:18px 12px}.con-menu main{margin-left:220px;max-width:calc(100% - 220px);padding-inline:32px!important}.menu .salir{margin-top:auto}}
.card{border:0;border-radius:12px;box-shadow:0 2px 10px #073b7214}
.saldo{display:block;font-size:2.8rem;line-height:1.1;font-variant-numeric:tabular-nums}
.panel{background:var(--azul);color:#cfe8f7}.panel h2,.panel .saldo{color:#fff}
thead th{background:#dff1fb!important;color:var(--azul)}
.btn-primary{background:var(--azul);border-color:var(--azul)}
@media print{.menu,.no-print{display:none!important}body{background:#fff}main{margin:0!important;max-width:100%!important}}
</style></head><body class="<?=$u?'con-menu':''?>">
<?php if($u): ?><nav class="menu"><a class="marca" href="index.php"><i class="bi bi-fuel-pump-fill"></i> GrifoControl</a>
<?php foreach($menu as [$p,$i,$n]) echo "<a class='".($aqui==="$p.php"?'activo':'')."' href='$p.php'><i class='bi bi-$i me-2'></i>$n</a>"; ?>
<a class="salir" href="login.php?salir=1"><i class="bi bi-box-arrow-right me-2"></i>Salir (<?=h($u['nombre'])?>)</a></nav><?php endif ?>
<main class="container py-4"><h1 class="mb-3"><?=h($titulo)?></h1>
<?php }

function foot(){$f=$_SESSION['flash']??null;unset($_SESSION['flash']); ?>
</main><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
<script>
<?php if($f): ?>Swal.fire({icon:<?=json_encode($f[0])?>,text:<?=json_encode($f[1],JSON_HEX_TAG)?>});<?php endif ?>
document.addEventListener('submit',e=>{if(!e.defaultPrevented)setTimeout(()=>e.target.querySelectorAll('button').forEach(x=>x.disabled=true))});
const b=document.getElementById('buscar');
if(b)b.oninput=()=>document.querySelectorAll('tbody tr').forEach(r=>r.hidden=!r.textContent.toLowerCase().includes(b.value.toLowerCase()));
document.querySelectorAll('form[data-confirmar]').forEach(f=>f.onsubmit=e=>{e.preventDefault();Swal.fire({icon:'question',text:f.dataset.confirmar,showCancelButton:true,confirmButtonText:'Confirmar',cancelButtonText:'Cancelar'}).then(r=>r.isConfirmed&&f.submit())});
</script></body></html>
<?php }
