<?php
	session_start();										// Primero arranca la sesion
  if(!isset($_SESSION['anio'])){			// Si nadie antes te habia declarado la variable anio
  	$_SESSION['anio'] = date('Y');		// Te la declaro yo ahora (actual)
    $_SESSION['mes'] = date('m');			// Y tambien te declaro el mes (actual)
  }
?>
<?php
	// Atrapo el formulario y lo meto en la base de datos
  if(isset($_POST['anio'])){
  	$basededatos = new SQLite3('calendario.db');
    $basededatos->exec("
    	INSERT INTO eventos VALUES(
      	NULL,
        '".$_POST['nombre']."',
        '".$_POST['anio']."',
        '".str_pad($_POST['mes'], 2, "0", STR_PAD_LEFT)."',
        '".str_pad($_POST['dia'], 2, "0", STR_PAD_LEFT)."',
        '',
        '',
        '".$_POST['color']."'
      );
    ");
    $basededatos->close();
  }
?>
<!doctype html>
<html lang="es">
  <head>
    <title>Calendario DAM</title>
    <meta charset="UTF-8">
    <style>
      html,body{width:100%;height:100%;padding:0px;margin:0px;font-family:ubuntu,sans-serif;}
      body{display:flex;align-items:center;justify-content:center;flex-direction:column;}
      #calendario{width:600px;height:500px;border:4px solid brown;border-top:20px solid brown;
      display:grid;grid-template-columns:repeat(7,1fr);}
      #calendario .dia{border:1px solid brown;padding:10px;}
      #calendario .actual{border:5px solid brown;}
      #fecha{width:580px;height:20px;background:brown;color:white;border:4px solid brown;padding:10px;display:flex;justify-content:space-between;}
      #fecha button{border:none;background:white;width:35px;height:35px;outline:none;}
      #diasdelasemana{width:600px;background:brown;display:grid;grid-template-columns:repeat(7,1fr);color:white;border:4px solid brown;text-align:center;}
      .dia .evento{background:blue;padding:2px;margin:1px;color:white;border-radius:4px;font-size:10px;}
      .dia .azul{background:blue;}
      .dia .verde{background:green;}
      .dia .rojo{background:red;}
      #formulario{width:608px;background:brown;}
      #formulario form{display:flex;align-items:space-between;padding:10px;gap:10px;}
      #formulario form input{width:50%;border:none;outline:none;padding:5px;}
    </style>
  </head>
  <body>
  	<?php 
    	if(isset($_GET['mes'])){								// Si está puesto el mes en la url
      	if($_GET['mes'] == "anterior"){				// Si el mes es anterior
        	if($_SESSION['mes'] <= 1){					// Si el mes es superior a doce (no puede ser)
          	$_SESSION['mes'] = 12;							// En ese caso el mes es uno
            $_SESSION['anio']--;							// Y suma un año
          }else{															// en caso contrario
          	$_SESSION['mes']--;								// Sumale un mes
          }
        }
        if($_GET['mes'] == "siguiente"){			// Si el mes es siguiente
        	if($_SESSION['mes'] >= 12){					// Si el mes es superior a doce (no puede ser)
          	$_SESSION['mes'] = 1;							// En ese caso el mes es uno
            $_SESSION['anio']++;							// Y suma un año
          }else{															// en caso contrario
          	$_SESSION['mes']++;								// Sumale un mes
          } 
        }
      }
    	$fecha = new DateTime($_SESSION['anio']."-".$_SESSION['mes']."-01");
      $primerlunes = $fecha->format('w');
    ?>
  	<section id="fecha">
    <a href="?mes=anterior"><button><</button></a>
    	<?php
      	echo $_SESSION['anio']." - ".$_SESSION['mes']." - ".date('d')." - ".$fecha->format('F');;
      ?>
    <a href="?mes=siguiente"><button>></button></a>
    </section>
    <section id="diasdelasemana">
    	<div class="dia">L</div>
      <div class="dia">M</div>
      <div class="dia">X</div>
      <div class="dia">J</div>
      <div class="dia">V</div>
      <div class="dia">S</div>
      <div class="dia">D</div>
    </section>
    <section id="calendario">
    	<?php
      	// Abro la base de datos
        $basededatos = new SQLite3('calendario.db');
      	// Primero pinto los dias vacios
        for($dia = 1;$dia<=$primerlunes-1;$dia++){
        	echo '<div class="dia"></div>';		// Pinto un dia vacío
        }
        // Y luego pinto los dias de verdad
        for($dia = 1;$dia<=$fecha->format('t');$dia++){
        	if($dia == date('d')){
          	echo '<div class="dia actual">'.$dia.'</div>';
          }else{
          	echo '<div class="dia">
            	'.$dia.'
            ';
            // Ahora que estoy dentro del dia le pregunto a la base de datos si tiene eventos
            $peticion = "
              	SELECT * FROM eventos
              	WHERE 
                anio = '".$_SESSION['anio']."'
                AND 
                mes = '".str_pad($_SESSION['mes'], 2, "0", STR_PAD_LEFT)."' 
                AND 
                dia = '".str_pad($dia, 2, "0", STR_PAD_LEFT)."'
              ";
              //echo $peticion;
            	$resultado = $basededatos->query($peticion);
              while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
                  echo '<div class="evento" style="background:'.$fila['color'].'">'.$fila['nombre'].'</div>';
              }
            // Hasta aqui
            echo '</div>';
          }   
        }
        // Y cerramos la conexión
				$basededatos->close();
      ?>
    </section>
    <section id="formulario">
    	<form action="?" method="POST">
      	<input type="number" name="anio" value="<?php echo date('Y')?>">
        <input type="number" name="mes" value="<?php echo date('m')?>">
        <input type="number" name="dia" value="<?php echo date('d')?>">
        <input type="text" name="nombre">
        <input type="color" name="color">
        <input type="submit">
      </form>
    </section>
  </body>
</html>





