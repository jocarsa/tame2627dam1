<?php
session_start();
$db=new SQLite3(__DIR__.'/conversaciones.db');
$db->enableExceptions(true); $db->busyTimeout(5000);
$db->exec('CREATE TABLE IF NOT EXISTS usuarios(id INTEGER PRIMARY KEY AUTOINCREMENT,nombre TEXT NOT NULL,usuario TEXT NOT NULL UNIQUE,contrasena TEXT NOT NULL)');
$db->exec('CREATE TABLE IF NOT EXISTS conversaciones(id INTEGER PRIMARY KEY AUTOINCREMENT,titulo TEXT NOT NULL,actualizada TEXT DEFAULT CURRENT_TIMESTAMP,id_usuario INTEGER REFERENCES usuarios(id))');
$db->exec('CREATE TABLE IF NOT EXISTS mensajes(id INTEGER PRIMARY KEY AUTOINCREMENT,emisor TEXT,fecha TEXT,mensaje TEXT,id_conversacion INTEGER REFERENCES conversaciones(id))');
$db->exec('BEGIN IMMEDIATE');
try {
 $cols=[]; $r=$db->query('PRAGMA table_info(conversaciones)'); while($f=$r->fetchArray(SQLITE3_ASSOC)) $cols[]=$f['name'];
 if(!in_array('id_usuario',$cols)) $db->exec('ALTER TABLE conversaciones ADD COLUMN id_usuario INTEGER REFERENCES usuarios(id)');
 $db->exec('COMMIT');
} catch(Throwable $e){$db->exec('ROLLBACK');throw $e;}
$columnas=[]; $r=$db->query('PRAGMA table_info(mensajes)'); while($f=$r->fetchArray(SQLITE3_ASSOC)) $columnas[]=$f['name'];
// Compatibilidad con los dos esquemas originales.
$columnas=in_array('emisor',$columnas)?['id','emisor','fecha','mensaje','id_conversacion']:['id','autor','fecha','contenido','conversacion'];
function identificador($s){ return '"'.str_replace('"','""',$s).'"'; }
[$mid,$autor,$fecha,$contenido,$cid] = array_map('identificador',$columnas);
function consulta($sql,$valores=[]){
  global $db;
  $stmt=$db->prepare($sql);
  foreach($valores as $i=>$v) $stmt->bindValue($i+1,$v,is_null($v)?SQLITE3_NULL:(is_int($v)?SQLITE3_INTEGER:SQLITE3_TEXT));
  return $stmt->execute();
}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
function csrf(){echo '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">';}
function comprobar(){if(!hash_equals($_SESSION['csrf'],$_POST['csrf']??'')){http_response_code(403);exit('Petición no válida');}}
function transaccion($fn){global $db;$db->exec('BEGIN IMMEDIATE');try{$fn();$db->exec('COMMIT');}catch(Throwable $e){$db->exec('ROLLBACK');throw $e;}}
function borrarConversacion($id){global $cid;consulta("DELETE FROM mensajes WHERE $cid=?",[$id]);consulta('DELETE FROM conversaciones WHERE id=?',[$id]);}
function ir($url){header('Location: '.$url);exit;}
function loginVista($admin,$error='') { ?>
<!doctype html><html lang="es"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>Acceso</title><style>body{font:15px Ubuntu,Arial,sans-serif;background:#edf0f5;display:grid;place-items:center;min-height:95vh;color:#334155}main{background:white;padding:32px;border-radius:18px;width:min(350px,85vw);box-shadow:0 10px 40px #0001}input,button{box-sizing:border-box;width:100%;padding:12px;margin:6px 0;border:1px solid #cbd5e1;border-radius:8px;font:inherit}button{background:#4338ca;color:white;cursor:pointer}a{color:#4338ca}</style><main><h1><?=$admin?'Administración':'Asistente inteligente'?></h1><p style="color:#b91c1c"><?=h($error)?></p><form method="post"><?php csrf(); $registro=!$admin&&isset($_GET['registro']); if($registro):?><input name="nombre" placeholder="Nombre" required><?php endif;?><input name="usuario" placeholder="Usuario" required autocomplete="username"><input type="password" name="contrasena" placeholder="Contraseña" required autocomplete="<?=$registro?'new-password':'current-password'?>"><button name="accion" value="<?=$registro?'registro':'login'?>"><?=$registro?'Registrarme':'Iniciar sesión'?></button></form><?php if(!$admin):?><a href="<?=$registro?'index.php':'?registro=1'?>"><?=$registro?'Ya tengo cuenta':'Crear una cuenta'?></a><?php endif;?></main></html><?php }
