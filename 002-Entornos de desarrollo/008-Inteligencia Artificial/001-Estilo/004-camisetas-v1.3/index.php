<?php
  //////////////////// CARGAMOS LA CONEXIÓN Y PROCESAMOS LAS ACCIONES ////////////////////
  require __DIR__.'/inc/conexion.php';
  require __DIR__.'/inc/funciones.php';
  require __DIR__.'/inc/aplicacion.php';
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?=h($name)?></title>
    <link rel="stylesheet" href="estilo/estilo.css">
    <script src="javascript/codigo.js" defer>
    </script>
  </head>
  <body>
    <header>
      <a class="brand" href="index.php"><?=h($name)?></a>
      <nav>
        <a href="index.php">Tienda</a>
        <a href="?page=cart">
          Cesta (
          <?=array_sum($_SESSION['cart'])?>
          )
        </a>
        <?php if($me):?>
          <a href="?page=orders">Pedidos</a>
          <?php if($admin):?>
            <a href="?page=admin">Admin</a>
          <?php endif;?>
          <form method="post">
            <?=token()?>
            <button name="action" value="logout">Salir</button>
          </form>
        <?php else:?>
          <a href="?page=login">Entrar</a>
        <?php endif;?>
      </nav>
    </header>
    <!-- Contenido principal de la tienda -->
    <main>
      <?php if($error):?>
        <p class="error"><?=h($error)?></p>
      <?php endif;?>
      <?php if($page==='home'):?>
        <section class="hero">
          <small>COLECCIÓN / 01</small>
          <h1>
            Tu estilo.
            <br>
            Tu camiseta.
          </h1>
          <p>Prendas esenciales para todos los días.</p>
          <a class="button" href="#catalogo">Explorar colección</a>
        </section>
        <h2 id="catalogo">La colección</h2>
        <form class="filters">
          <input name="search" placeholder="Buscar camisetas" value="<?=h($_GET['search']??'')?>">
          <select name="category">
            <option value="">Todas las categorías</option>
            <?php foreach(q('SELECT DISTINCT category FROM products WHERE active=1') as $c):?>
              <option <?=($c['category']===($_GET['category']??''))?'selected':''?>><?=h($c['category'])?></option>
            <?php endforeach;?>
          </select>
          <button>Filtrar</button>
        </form>
        <div class="grid">
          <?php foreach(q('SELECT * FROM products WHERE active=1 AND name LIKE ? AND (?="" OR category=?)',['%'.($_GET['search']??'').'%',$_GET['category']??'',$_GET['category']??'']) as $p):?>
            <a class="product" href="?page=product&id=<?=$p['id']?>">
              <?php shirt($p);?>
              <small><?=h($p['category'])?></small>
              <h3><?=h($p['name'])?></h3>
              <?=money($p['price'])?>
            </a>
          <?php endforeach;?>
        </div>
      <?php elseif($page==='product'):?>
        <?php
          //////////////////// RECUPERAMOS LA CAMISETA SELECCIONADA ////////////////////
          $p=q('SELECT * FROM products WHERE id=? AND active=1',[(int)($_GET['id']??0)])->fetch();
          if($p):
        ?>
          <div class="detail">
            <?php shirt($p);?>
            <section>
              <h1><?=h($p['name'])?></h1>
              <h2><?=money($p['price'])?></h2>
              <p><?=h($p['description'])?></p>
              <form method="post">
                <?=token()?>
                <label>
                  Talla y color
                  <select name="variant" required>
                    <?php foreach(q('SELECT * FROM variants WHERE product=? AND stock>0',[$p['id']]) as $v):?>
                      <option value="<?=$v['id']?>">
                        <?=h($v['size'].' / '.$v['color'])?>
                        (
                        <?=$v['stock']?>
                        disponibles)
                      </option>
                    <?php endforeach;?>
                  </select>
                </label>
                <label>
                  Cantidad
                  <input type="number" name="qty" min="1" value="1" required>
                </label>
                <button name="action" value="add">Añadir a la cesta</button>
              </form>
            </section>
          </div>
        <?php else:?>
          Producto no disponible.
        <?php endif;?>
      <?php elseif($page==='cart'):?>
        <h1>Tu cesta</h1>
        <?php
          //////////////////// CALCULAMOS EL TOTAL DEL CARRITO ////////////////////
          $total=0;
          foreach(cartRows() as $r):
          $total+=$r['price']*$r['qty'];
        ?>
          <article class="line">
            <div>
              <b><?=h($r['name'])?></b>
              <p>
                <?=h($r['size'].' / '.$r['color'])?>
                ·
                <?=money($r['price'])?>
              </p>
            </div>
            <form method="post" class="filters">
              <?=token()?>
              <input type="hidden" name="variant" value="<?=$r['id']?>">
              <input type="number" name="qty" min="0" value="<?=$r['qty']?>">
              <button name="action" value="quantity">Actualizar (0 elimina)</button>
            </form>
          </article>
        <?php endforeach;?>
        <h2>
          Total:
          <?=money($total)?>
        </h2>
        <?php if($_SESSION['cart']):?>
          <?php if($me):?>
            <form method="post">
              <?=token()?>
              <label>
                Dirección de envío
                <textarea name="address" required>
                </textarea>
              </label>
              <button name="action" value="checkout">Confirmar pedido sin pago online</button>
            </form>
          <?php else:?>
            <a class="button" href="?page=login">Inicia sesión para comprar</a>
          <?php endif;?>
        <?php endif;?>
      <?php elseif($page==='login'||$page==='register'):?>
        <section class="auth">
          <h1><?=$page==='login'?'Iniciar sesión':'Crear cuenta'?></h1>
          <form method="post">
            <?=token()?>
            <?php if($page==='register'):?>
              <label>
                Nombre
                <input name="name" required>
              </label>
            <?php endif;?>
            <label>
              Correo
              <input type="email" name="email" required>
            </label>
            <label>
              Contraseña
              <input type="password" name="password" required>
            </label>
            <button name="action" value="<?=$page?>">Continuar</button>
          </form>
          <p>
            <a href="?page=<?=$page==='login'?'register':'login'?>"><?=$page==='login'?'Crear cuenta':'Ya tengo cuenta'?></a>
          </p>
        </section>
      <?php elseif($page==='orders'&&$me):?>
        <h1>Mis pedidos</h1>
        <?php foreach(q('SELECT * FROM orders WHERE user=? ORDER BY id DESC',[$me['id']]) as $o):?>
          <article class="line">
            <div>
              <b>
                Pedido #
                <?=$o['id']?>
                ·
                <?=h($o['status'])?>
              </b>
              <p>
                <?=h($o['created'])?>
                ·
                <?=money($o['total'])?>
              </p>
              <?php foreach(q('SELECT * FROM items WHERE order_id=?',[$o['id']]) as $i):?>
                <p>
                  <?=h($i['name'].' / '.$i['size'].' / '.$i['color'])?>
                  ×
                  <?=$i['qty']?>
                </p>
              <?php endforeach;?>
            </div>
          </article>
        <?php endforeach;?>
      <?php elseif($page==='admin'&&$admin):?>
        <h1>Administración</h1>
        <div class="grid">
          <article class="line">
            Productos:
            <?=q('SELECT COUNT(*) FROM products')->fetchColumn()?>
          </article>
          <article class="line">
            Pedidos:
            <?=q('SELECT COUNT(*) FROM orders')->fetchColumn()?>
          </article>
          <article class="line">
            Importe de pedidos:
            <?=money(q('SELECT COALESCE(SUM(total),0) FROM orders')->fetchColumn())?>
          </article>
        </div>
        <h2>Configuración</h2>
        <form method="post" class="filters">
          <?=token()?>
          <input name="name" value="<?=h($name)?>" required>
          <button name="action" value="settings">Guardar nombre</button>
        </form>
        <h2>Productos</h2>
        <?php
          //////////////////// RECUPERAMOS LOS PRODUCTOS PARA EDITAR ////////////////////
          $products=q('SELECT * FROM products')->fetchAll(PDO::FETCH_ASSOC);
          foreach([...$products,['id'=>0,'name'=>'','category'=>'','description'=>'','price'=>0,'image'=>'#dddddd','active'=>1]] as $p):?>
          <details>
          <summary><?=h($p['name']?:'Añadir producto')?></summary>
          <form method="post">
          <?=token()?>
          <input type="hidden" name="id" value="<?=$p['id']?>">
          <label>
          Nombre
          <input name="name" value="<?=h($p['name'])?>" required>
          </label>
          <label>
          Categoría
          <input name="category" value="<?=h($p['category'])?>">
          </label>
          <label>
          Descripción
          <textarea name="description">
          <?=h($p['description'])?>
          </textarea>
          </label>
          <label>
          Precio (€)
          <input type="number" step="0.01" min="0" name="price" value="<?=$p['price']/100?>" required>
          </label>
          <label>
          Imagen HTTPS o color hexadecimal
          <input name="image" value="<?=h($p['image'])?>">
          </label>
          <label>
          <input type="checkbox" name="active" <?=$p['active']?'checked':''?>>
          Visible
          </label>
          <button name="action" value="product">Guardar producto</button>
          </form>
          <?php if($p['id']):?>
          <h3>Inventario</h3>
          <?php foreach(q('SELECT * FROM variants WHERE product=?',[$p['id']]) as $v):?>
          <p>
          <?=h($v['size'].' / '.$v['color'])?>
          :
          <?=$v['stock']?>
          </p>
          <?php endforeach;?>
          <form method="post" class="filters">
          <?=token()?>
          <input type="hidden" name="product" value="<?=$p['id']?>">
          <input name="size" placeholder="Talla" required>
          <input name="color" placeholder="Color" required>
          <input name="stock" type="number" min="0" placeholder="Stock" required>
          <button name="action" value="variant">Guardar variante</button>
          </form>
          <?php endif;?>
          </details>
          <?php endforeach;?>
          <h2>Pedidos</h2>
          <?php foreach(q('SELECT o.*,u.email FROM orders o JOIN users u ON u.id=o.user ORDER BY o.id DESC') as $o):?>
          <details>
          <summary>
          #
          <?=$o['id']?>
          ·
          <?=h($o['email'])?>
          ·
          <?=money($o['total'])?>
          ·
          <?=h($o['status'])?>
          </summary>
          <p><?=h($o['address'])?></p>
          <?php foreach(q('SELECT * FROM items WHERE order_id=?',[$o['id']]) as $i):?>
          <p>
          <?=h($i['name'].' / '.$i['size'].' / '.$i['color'])?>
          ×
          <?=$i['qty']?>
          </p>
          <?php endforeach;?>
          <form method="post" class="filters">
          <?=token()?>
          <input type="hidden" name="id" value="<?=$o['id']?>">
          <select name="status">
          <?php foreach(['Pendiente','Preparando','Enviado','Entregado'] as $s):?>
          <option <?=$s===$o['status']?'selected':''?>><?=$s?></option>
          <?php endforeach;?>
          </select>
          <button name="action" value="status">Actualizar</button>
          </form>
          </details>
          <?php endforeach;?>
          <h2>Clientes</h2>
          <?php foreach(q('SELECT name,email FROM users WHERE admin=0') as $u):?>
          <p><?=h($u['name'].' · '.$u['email'])?></p>
          <?php endforeach;?>
          <?php else:?>
          <h1>Acceso no disponible</h1>
          <?php endif;?>
          </main>
          <footer>
          <?=h($name)?>
          · Tienda de camisetas
          </footer>
          </body>
          </html>
