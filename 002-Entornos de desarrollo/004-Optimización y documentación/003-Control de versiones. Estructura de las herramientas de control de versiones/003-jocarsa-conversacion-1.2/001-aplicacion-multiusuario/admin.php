<?php
require __DIR__.'/comun.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 comprobar();$a=$_POST['accion']??'';
 if($a==='salir'){unset($_SESSION['admin']);session_regenerate_id(true);ir('admin.php');}
 if($a==='login'){if(($_POST['usuario']??'')==='jocarsa'&&($_POST['contrasena']??'')==='jocarsa'){session_regenerate_id(true);$_SESSION['admin']=true;ir('admin.php');}$error='Credenciales incorrectas';}
}
if(empty($_SESSION['admin'])){loginVista(true,$error);exit;}
$tipo=$_GET['tipo']??'usuarios';if(!in_array($tipo,['usuarios','conversaciones','mensajes']))$tipo='usuarios';
$u=(int)($_GET['u']??0);$c=(int)($_GET['c']??0);
$url='admin.php?tipo='.$tipo.'&u='.$u.'&c='.$c;
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{
 $id=(int)($_POST['id']??0);
 if($a==='borrar'){
 transaccion(function()use($tipo,$id,$cid){
 if($tipo==='usuarios'){$r=consulta('SELECT id FROM conversaciones WHERE id_usuario=?',[$id]);$ids=[];while($f=$r->fetchArray())$ids[]=$f[0];foreach($ids as $i)borrarConversacion($i);consulta('DELETE FROM usuarios WHERE id=?',[$id]);}
 elseif($tipo==='conversaciones')borrarConversacion($id);else consulta('DELETE FROM mensajes WHERE id=?',[$id]);});
 }elseif($a==='guardar'){
 if($tipo==='usuarios'){
 $n=trim($_POST['nombre']??'');$user=trim($_POST['usuario']??'');$pass=$_POST['contrasena']??'';
 if(!$n||!$user||((!$id||$pass!=='')&&(strlen($pass)<8||strlen($pass)>72)))throw new RuntimeException('Nombre, usuario y contraseña válida obligatorios.');
 if($id){consulta('UPDATE usuarios SET nombre=?,usuario=? WHERE id=?',[$n,$user,$id]);if($pass!=='')consulta('UPDATE usuarios SET contrasena=? WHERE id=?',[password_hash($pass,PASSWORD_DEFAULT),$id]);}
 else consulta('INSERT INTO usuarios(nombre,usuario,contrasena) VALUES(?,?,?)',[$n,$user,password_hash($pass,PASSWORD_DEFAULT)]);
 }elseif($tipo==='conversaciones'){
 $t=trim($_POST['titulo']??'');$owner=(int)($_POST['id_usuario']??0);if(!$t||!consulta('SELECT id FROM usuarios WHERE id=?',[$owner])->fetchArray())throw new RuntimeException('Selecciona un usuario y un título.');
 $modelo=$_POST['modelo']??'';$previo=$id?consulta('SELECT modelo FROM conversaciones WHERE id=?',[$id])->fetchArray(SQLITE3_ASSOC):null;
 if(!modeloValido($modelo)&&(!$previo||$previo['modelo']!==$modelo))throw new RuntimeException('Modelo no disponible.');
 if($id)consulta('UPDATE conversaciones SET titulo_manual=CASE WHEN titulo<>? THEN 1 ELSE titulo_manual END,titulo=?,id_usuario=?,modelo=?,actualizada=CURRENT_TIMESTAMP WHERE id=?',[$t,$t,$owner,$modelo,$id]);else consulta('INSERT INTO conversaciones(titulo,id_usuario,modelo,titulo_manual) VALUES(?,?,?,1)',[$t,$owner,$modelo]);
 }else{
 $conv=(int)($_POST['id_conversacion']??0);$em=$_POST['emisor']??'';$msg=trim($_POST['mensaje']??'');$f=$_POST['fecha']??date('Y-m-d H:i:s');
 if(!in_array($em,['humano','ia'])||!$msg||!consulta('SELECT id FROM conversaciones WHERE id=?',[$conv])->fetchArray())throw new RuntimeException('Mensaje o conversación no válidos.');
 if($id)consulta("UPDATE mensajes SET $autor=?,$contenido=?,$fecha=?,$cid=? WHERE id=?",[$em,$msg,$f,$conv,$id]);else consulta("INSERT INTO mensajes($autor,$contenido,$fecha,$cid) VALUES(?,?,?,?)",[$em,$msg,$f,$conv]);
 consulta('UPDATE conversaciones SET actualizada=CURRENT_TIMESTAMP WHERE id=?',[$conv]);
 }}ir($url);
 }catch(Throwable $e){$error='No se pudo completar la operación. Comprueba los campos y que el usuario no esté duplicado.';}
}
function filas($r){$a=[];while($f=$r->fetchArray(SQLITE3_ASSOC))$a[]=$f;return $a;}
$users=filas($db->query('SELECT id,nombre,usuario FROM usuarios ORDER BY nombre'));
$convs=filas($db->query('SELECT id,titulo,id_usuario FROM conversaciones ORDER BY titulo'));
if($tipo==='usuarios')$rows=$users;
elseif($tipo==='conversaciones')$rows=filas(consulta('SELECT c.*,COALESCE(u.usuario,\'Sin asignar\') AS propietario FROM conversaciones c LEFT JOIN usuarios u ON u.id=c.id_usuario WHERE (?=0 OR c.id_usuario=?) ORDER BY c.actualizada DESC',[$u,$u]));
else $rows=filas(consulta("SELECT m.id,m.$autor AS emisor,m.$contenido AS mensaje,m.$fecha AS fecha,m.$cid AS id_conversacion FROM mensajes m LEFT JOIN conversaciones c ON c.id=m.$cid WHERE (?=0 OR m.$cid=?) AND (?=0 OR c.id_usuario=?) ORDER BY m.id DESC",[$c,$c,$u,$u]));
$modelos=$tipo==='conversaciones'?modelosOllama():[];
$edit=(int)($_GET['editar']??0);$f=[];foreach($rows as $r)if($r['id']===$edit)$f=$r;
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Administración</title><style>
*{box-sizing:border-box}body{margin:0;font:14px Ubuntu,Arial,sans-serif;color:#334155;background:#f1f5f9;display:flex;min-height:100vh}nav{width:230px;background:linear-gradient(#4338ca,#312e81);color:white;padding:22px;flex-shrink:0}nav a,nav button{display:block;color:white;background:#ffffff18;padding:13px;border-radius:8px;margin:10px 0;text-decoration:none;width:100%;text-align:left}main{padding:30px;flex:1;min-width:0}a{color:#4338ca}button,.btn{border:0;background:#4338ca;color:white;border-radius:7px;padding:9px 13px;cursor:pointer;text-decoration:none;font:inherit}input,select,textarea{padding:10px;border:1px solid #cbd5e1;border-radius:7px;font:inherit;width:100%}label{display:block;margin:10px 0}textarea{min-height:100px}.panel{background:white;padding:20px;border-radius:12px;margin:18px 0;box-shadow:0 3px 15px #0001}.tabla{overflow:auto}table{width:100%;border-collapse:collapse}th{background:#4338ca;color:white;text-align:left}td,th{padding:12px;border-bottom:1px solid #e2e8f0;vertical-align:top}td{white-space:pre-wrap;overflow-wrap:anywhere}tr:hover{background:#eef2ff}.acciones{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.borrar{background:#fee2e2;color:#991b1b}.error{color:#b91c1c}.filtros{display:flex;gap:12px;align-items:end}.filtros label{flex:1}@media(max-width:700px){body{display:block}nav{width:100%}main{padding:14px}}
</style></head><body><nav><h2>Administración</h2><a href="?tipo=usuarios">Usuarios</a><a href="?tipo=conversaciones">Conversaciones</a><a href="?tipo=mensajes">Mensajes</a><a href="index.php">Abrir chat</a><form method="post"><?php csrf();?><button name="accion" value="salir">Cerrar sesión</button></form></nav><main><h1><?=h(ucfirst($tipo))?></h1><p><?=count($rows)?> registros</p><p class="error"><?=h($error)?></p>
<?php if($tipo!=='usuarios'):?><form class="filtros" method="get"><input type="hidden" name="tipo" value="<?=h($tipo)?>"><label>Usuario<select name="u"><option value="0">Todos</option><?php foreach($users as $x):?><option value="<?=$x['id']?>" <?=$u==$x['id']?'selected':''?>><?=h($x['usuario'])?></option><?php endforeach;?></select></label><?php if($tipo==='mensajes'):?><label>Conversación<select name="c"><option value="0">Todas</option><?php foreach($convs as $x):?><option value="<?=$x['id']?>" <?=$c==$x['id']?'selected':''?>><?=h($x['titulo'])?> (#<?=$x['id']?>)</option><?php endforeach;?></select></label><?php endif;?><button>Filtrar</button></form><?php endif;?>
<div class="panel"><h2><?=$f?'Editar':'Crear'?> registro</h2><form method="post" action="<?=h($url)?>"><?php csrf();?><input type="hidden" name="id" value="<?=$f['id']??0?>">
<?php if($tipo==='usuarios'):?><label>Nombre<input name="nombre" required value="<?=h($f['nombre']??'')?>"></label><label>Usuario<input name="usuario" required value="<?=h($f['usuario']??'')?>"></label><label>Contraseña <?=$f?'(vacía para conservarla)':''?><input type="password" name="contrasena" <?=$f?'':'required'?>></label>
<?php elseif($tipo==='conversaciones'):?><label>Título<input name="titulo" required value="<?=h($f['titulo']??'')?>"></label><label>Propietario<select name="id_usuario" required><option value="">Seleccionar</option><?php foreach($users as $x):?><option value="<?=$x['id']?>" <?=($f['id_usuario']??$u)==$x['id']?'selected':''?>><?=h($x['usuario'])?></option><?php endforeach;?></select></label>
<label>Modelo<select name="modelo" required><?php opcionesModelos($modelos,$f['modelo']??'');?></select></label><?php if(empty($modelos)):?><p class="error">No hay modelos disponibles en Ollama. Puedes conservar el modelo de un registro existente.</p><?php endif;?>
<?php else:?><label>Conversación<select name="id_conversacion" required><option value="">Seleccionar</option><?php foreach($convs as $x):?><option value="<?=$x['id']?>" <?=($f['id_conversacion']??$c)==$x['id']?'selected':''?>><?=h($x['titulo'])?> (#<?=$x['id']?>)</option><?php endforeach;?></select></label><label>Emisor<select name="emisor"><option value="humano">Humano</option><option value="ia" <?=($f['emisor']??'')==='ia'?'selected':''?>>IA</option></select></label><label>Fecha<input name="fecha" value="<?=h($f['fecha']??date('Y-m-d H:i:s'))?>"></label><label>Mensaje<textarea name="mensaje" required><?=h($f['mensaje']??'')?></textarea></label><?php endif;?><button name="accion" value="guardar">Guardar</button> <a href="<?=h($url)?>">Cancelar</a></form></div>
<div class="panel tabla"><table><thead><tr><?php foreach(array_keys($rows[0]??[]) as $k):?><th><?=h($k)?></th><?php endforeach;?><th>Acciones</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><?php foreach($r as $v):?><td><?=h($v)?></td><?php endforeach;?><td><div class="acciones"><a href="<?=h($url.'&editar='.$r['id'])?>">Editar</a><?php if($tipo==='usuarios'):?><a href="?tipo=conversaciones&u=<?=$r['id']?>">Conversaciones</a><?php elseif($tipo==='conversaciones'):?><a href="?tipo=mensajes&c=<?=$r['id']?>">Mensajes</a><?php endif;?><form method="post" onsubmit="return confirm('¿Eliminar este registro y sus registros dependientes?')"><?php csrf();?><input type="hidden" name="id" value="<?=$r['id']?>"><button class="borrar" name="accion" value="borrar">Eliminar</button></form></div></td></tr><?php endforeach;?></tbody></table></div></main></body></html>
