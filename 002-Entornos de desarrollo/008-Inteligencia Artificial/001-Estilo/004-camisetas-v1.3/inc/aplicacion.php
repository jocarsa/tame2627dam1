<?php
//////////////////// INICIALIZAMOS LA SESIÓN Y EL CARRITO ////////////////////
$_SESSION['csrf']??=bin2hex(random_bytes(24));
$_SESSION['cart']??=[];
//////////////////// CARGAMOS LOS PRODUCTOS DE DEMOSTRACIÓN ////////////////////
if(!q('SELECT 1 FROM settings WHERE key=?',['seeded'])->fetchColumn()) {
  $db->beginTransaction();
  foreach([['Essential','Básicas',1990,'#e5e0d8'],['Midnight','Básicas',2290,'#25272c'],['Studio','Estampadas',2490,'#a8b7a3'],['Weekend','Oversize',2990,'#b9a6a0']] as $p) {
    q('INSERT INTO products(name,category,price,image,description) VALUES(?,?,?,?,?)',[$p[0],$p[1],$p[2],$p[3],'Camiseta de algodón de corte cómodo.']);
    $id=$db->lastInsertId();
    foreach(['S','M','L','XL'] as $s){
      foreach(['Blanco','Negro'] as $c){
        q('INSERT INTO variants(product,size,color,stock) VALUES(?,?,?,?)',[$id,$s,$c,10]);
      }
    }
  }
  q('INSERT INTO settings VALUES(?,?)',['seeded','1']);
  $db->commit();
}
//////////////////// CREAMOS EL ADMINISTRADOR INICIAL ////////////////////
$adminEmail=getenv('SHOP_ADMIN_EMAIL');
$adminPass=getenv('SHOP_ADMIN_PASSWORD');
if($adminEmail && $adminPass && !q('SELECT 1 FROM users WHERE admin=1')->fetchColumn()){
  q('INSERT INTO users(email,password,name,admin) VALUES(?,?,?,1)',[$adminEmail,password_hash($adminPass,PASSWORD_DEFAULT),'Administrador']);
}
//////////////////// RECUPERAMOS EL USUARIO ACTUAL ////////////////////
$me=isset($_SESSION['uid'])?q('SELECT * FROM users WHERE id=?',[$_SESSION['uid']])->fetch(PDO::FETCH_ASSOC):null;
$admin=!empty($me['admin']);
$error='';
//////////////////// PROCESAMOS LOS FORMULARIOS ////////////////////
if($_SERVER['REQUEST_METHOD']==='POST') {
  try {
    if(!hash_equals($_SESSION['csrf'],$_POST['csrf']??'')){
      throw new RuntimeException('Sesión inválida');
    }
    $a=$_POST['action']??'';
    //////////////////// REGISTRO E INICIO DE SESIÓN ////////////////////
    if($a==='register'||$a==='login') {
      $email=strtolower(trim($_POST['email']??''));
      $pass=$_POST['password']??'';
      if($a==='register') {
        if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<8||!trim($_POST['name']??'')){
          throw new RuntimeException('Datos inválidos. Contraseña de al menos 8 caracteres.');
        }
        q('INSERT INTO users(email,password,name) VALUES(?,?,?)',[$email,password_hash($pass,PASSWORD_DEFAULT),trim($_POST['name'])]);
      }
      $u=q('SELECT * FROM users WHERE email=?',[$email])->fetch(PDO::FETCH_ASSOC);
      if(!$u||!password_verify($pass,$u['password'])){
        throw new RuntimeException('Credenciales incorrectas');
      }
      session_regenerate_id(true);
      $_SESSION['uid']=$u['id'];
      go();
    }
    //////////////////// CERRAMOS LA SESIÓN ////////////////////
    if($a==='logout') {
      unset($_SESSION['uid']);
      session_regenerate_id(true);
      go();
    }
    //////////////////// ACTUALIZAMOS EL CARRITO ////////////////////
    if($a==='add'||$a==='quantity') {
      $id=(int)$_POST['variant'];
      $qty=max(0,(int)$_POST['qty']);
      if($a==='add'){
        $qty+=($_SESSION['cart'][$id]??0);
      }
      $v=q('SELECT v.stock,p.active FROM variants v JOIN products p ON p.id=v.product WHERE v.id=?',[$id])->fetch();
      if($qty && (!$v||!$v['active']||$qty>$v['stock'])){
        throw new RuntimeException('No hay suficientes existencias');
      }
      if($qty){
        $_SESSION['cart'][$id]=$qty;
      }
      else{
        unset($_SESSION['cart'][$id]);
      }
      go('?page=cart');
    }
    //////////////////// CONFIRMAMOS EL PEDIDO ////////////////////
    if($a==='checkout') {
      if(!$me){
        throw new RuntimeException('Inicia sesión');
      }
      $address=trim($_POST['address']??'');
      if(!$address||!$_SESSION['cart']){
        throw new RuntimeException('Introduce dirección y productos');
      }
      $db->exec('BEGIN IMMEDIATE');
      try {
        $rows=cartRows();
        if(count($rows)!==count($_SESSION['cart'])){
          throw new RuntimeException('Carrito inválido');
        }
        $total=0;
        foreach($rows as $r) {
          if(!$r['active']||$r['qty']>$r['stock']){
            throw new RuntimeException('Stock insuficiente');
          }
          $total+=$r['price']*$r['qty'];
        }
        q('INSERT INTO orders(user,address,total) VALUES(?,?,?)',[$me['id'],$address,$total]);
        $oid=$db->lastInsertId();
        foreach($rows as $r) {
          q('UPDATE variants SET stock=stock-? WHERE id=?',[$r['qty'],$r['id']]);
          q('INSERT INTO items(order_id,name,size,color,price,qty) VALUES(?,?,?,?,?,?)',[$oid,$r['name'],$r['size'],$r['color'],$r['price'],$r['qty']]);
        }
        $db->exec('COMMIT');
      }
      catch(Throwable $e) {
        $db->exec('ROLLBACK');
        throw $e;
      }
      $_SESSION['cart']=[];
      go('?page=orders');
    }
    //////////////////// COMPROBAMOS LOS PERMISOS DE ADMINISTRACIÓN ////////////////////
    if(!$admin){
      throw new RuntimeException('Acceso denegado');
    }
    //////////////////// GUARDAMOS LOS PRODUCTOS ////////////////////
    if($a==='product') {
      $id=(int)($_POST['id']??0);
      $price=(int)round((float)$_POST['price']*100);
      if($price<0||!trim($_POST['name'])){
        throw new RuntimeException('Producto inválido');
      }
      $args=[trim($_POST['name']),trim($_POST['category']),trim($_POST['description']),$price,$_POST['image'],isset($_POST['active'])?1:0];
      if($id){
        q('UPDATE products SET name=?,category=?,description=?,price=?,image=?,active=? WHERE id=?',[...$args,$id]);
      }
      else{
        q('INSERT INTO products(name,category,description,price,image,active) VALUES(?,?,?,?,?,?)',$args);
      }
    }
    //////////////////// ACTUALIZAMOS LAS EXISTENCIAS ////////////////////
    if($a==='variant') {
      q('INSERT INTO variants(product,size,color,stock) VALUES(?,?,?,?) ON CONFLICT(product,size,color) DO UPDATE SET stock=excluded.stock',[(int)$_POST['product'],trim($_POST['size']),trim($_POST['color']),max(0,(int)$_POST['stock'])]);
    }
    //////////////////// ACTUALIZAMOS EL ESTADO DEL PEDIDO ////////////////////
    if($a==='status'&&in_array($_POST['status'],['Pendiente','Preparando','Enviado','Entregado'],true)){
      q('UPDATE orders SET status=? WHERE id=?',[$_POST['status'],(int)$_POST['id']]);
    }
    //////////////////// GUARDAMOS LA CONFIGURACIÓN ////////////////////
    if($a==='settings'){
      q('UPDATE settings SET value=? WHERE key=?',[trim($_POST['name']),'name']);
    }
    go('?page=admin');
  }
  catch(Throwable $e) {
    $error=$e instanceof PDOException?'No se pudo guardar la operación. Comprueba los datos.':$e->getMessage();
  }
}
//////////////////// PREPARAMOS LA PÁGINA ////////////////////
$page=$_GET['page']??'home';
$name=q('SELECT value FROM settings WHERE key=?',['name'])->fetchColumn();
