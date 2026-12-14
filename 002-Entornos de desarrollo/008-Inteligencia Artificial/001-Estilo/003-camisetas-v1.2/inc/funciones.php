<?php
// Funciones auxiliares de consultas, seguridad, carrito e imágenes
//////////////////// EJECUTAMOS CONSULTAS PREPARADAS ////////////////////
function q($sql,$args=[]) {
  global $db;
  $s=$db->prepare($sql);
  $s->execute($args);
  return $s;
}
//////////////////// ESCAPAMOS EL TEXTO HTML ////////////////////
function h($v) {
  return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
}
//////////////////// FORMATEAMOS LOS PRECIOS ////////////////////
function money($v) {
  return number_format($v/100,2,',','.').' €';
}
//////////////////// REDIRIGIMOS AL NAVEGADOR ////////////////////
function go($p='') {
  header('Location: index.php'.$p);
  exit;
}
//////////////////// GENERAMOS EL CAMPO DE SEGURIDAD ////////////////////
function token() {
  return '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">';
}
//////////////////// RECUPERAMOS LOS PRODUCTOS DEL CARRITO ////////////////////
function cartRows() {
  $rows=[];
  foreach($_SESSION['cart'] as $id=>$qty) {
    $r=q('SELECT v.*,p.name,p.price,p.active FROM variants v JOIN products p ON p.id=v.product WHERE v.id=?',[$id])->fetch(PDO::FETCH_ASSOC);
    if($r) {
      $r['qty']=$qty;
      $rows[]=$r;
    }
  }
  return $rows;
}
//////////////////// MOSTRAMOS LA IMAGEN DE LA CAMISETA ////////////////////
function shirt($p) {
  $color=preg_match('/^#[0-9a-f]{6}$/i',$p['image'])?$p['image']:'#d9d9d9';
  if(filter_var($p['image'],FILTER_VALIDATE_URL)&&str_starts_with($p['image'],'https://')) {
    echo '<img class="shirt" src="'.h($p['image']).'" alt="'.h($p['name']).'">';
    return;
  }
  echo '<svg class="shirt" viewBox="0 0 300 260"><path d="M105 42 L65 58 22 112 66 145 87 120 87 235 213 235 213 120 234 145 278 112 235 58 195 42 Q150 90 105 42Z" fill="'.h($color).'" stroke="#999" stroke-width="1.5"/><path d="M105 42 Q150 90 195 42" fill="none" stroke="#888" stroke-width="2"/></svg>';
}
